<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private const MAX_FAILS = 5;
    private const WINDOW = 900; // 15 minutes
    private static ?array $user = null;
    private static bool $loaded = false;

    /** Hash factice : garde un temps de reponse constant si l'email n'existe pas. */
    private const DUMMY_HASH = '$2y$12$rx3ek/8iOYJRZR2IgfeX8.B/Uptpwjjmg9mlF00JBKTT0lLfIEnw6';

    public static function attempt(string $email, string $password, string $ip): bool|string
    {
        if (RateLimiter::tooMany('login_ip', $ip, 10, self::WINDOW)
            || RateLimiter::tooMany('login_email', $email, self::MAX_FAILS, self::WINDOW)) {
            return 'locked';
        }

        $user = Database::one('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
        $hash = $user['password_hash'] ?? self::DUMMY_HASH;
        $ok = password_verify($password, $hash) && $user !== null && (int) $user['active'] === 1;

        if (!$ok) {
            RateLimiter::hit('login_ip', $ip);
            RateLimiter::hit('login_email', $email);
            Audit::log('login_failed', 'user', null, null, $ip);
            return false;
        }

        if (password_needs_rehash($hash, PASSWORD_DEFAULT, ['cost' => 12])) {
            Database::run('UPDATE users SET password_hash = ? WHERE id = ?', [self::hash($password), $user['id']]);
        }
        RateLimiter::clear('login_email', $email);

        // Double authentification : le mot de passe seul ne suffit pas, on attend le code
        if ((int) ($user['totp_enabled'] ?? 0) === 1) {
            Session::regenerate();
            Session::set('pending_2fa', ['id' => (int) $user['id'], 'at' => time(), 'fails' => 0]);
            Session::set('ua', hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? '')));
            return 'totp';
        }
        self::completeLogin((int) $user['id'], $ip);
        return true;
    }

    private static function completeLogin(int $userId, string $ip): void
    {
        Session::regenerate(); // anti fixation de session
        Session::forget('pending_2fa');
        Session::set('user_id', $userId);
        Session::set('ua', hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? '')));
        Database::run('UPDATE users SET last_login = NOW() WHERE id = ?', [$userId]);
        Audit::log('login', 'user', $userId, $userId, $ip);
    }

    /** Utilisateur en attente de son code 2FA (valable 5 min), ou null. */
    public static function pending2fa(): ?int
    {
        $p = Session::get('pending_2fa');
        if (!is_array($p) || time() - (int) ($p['at'] ?? 0) > 300) {
            Session::forget('pending_2fa');
            return null;
        }
        $ua = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (!hash_equals((string) Session::get('ua', ''), $ua)) {
            Session::forget('pending_2fa');
            return null;
        }
        return (int) $p['id'];
    }

    /** Valide un code TOTP ou un code de secours. Retourne true, false ou 'locked'. */
    public static function verifySecondFactor(string $code, string $ip): bool|string
    {
        $id = self::pending2fa();
        if ($id === null) {
            return false;
        }
        if (RateLimiter::tooMany('totp_user', (string) $id, 5, self::WINDOW) || RateLimiter::tooMany('totp_ip', $ip, 15, self::WINDOW)) {
            Session::forget('pending_2fa');
            return 'locked';
        }
        $row = Database::one('SELECT totp_secret, totp_last_step, totp_recovery, active FROM users WHERE id = ? AND totp_enabled = 1', [$id]);
        $ok = false;
        if ($row !== null && (int) $row['active'] === 1) {
            $secret = Totp::decrypt($row['totp_secret']);
            $step = $secret !== null ? Totp::verify($secret, $code, (int) $row['totp_last_step']) : null;
            if ($step !== null) {
                // UPDATE conditionnel : un meme code ne peut pas servir deux fois
                $ok = Database::run('UPDATE users SET totp_last_step = ? WHERE id = ? AND (totp_last_step IS NULL OR totp_last_step < ?)', [$step, $id, $step])->rowCount() === 1;
            } else {
                $ok = TwoFactor::consumeRecoveryCode($id, (string) $row['totp_recovery'], $code);
            }
        }
        if (!$ok) {
            RateLimiter::hit('totp_user', (string) $id);
            RateLimiter::hit('totp_ip', $ip);
            Audit::log('2fa_failed', 'user', $id, $id, $ip);
            return false;
        }
        RateLimiter::clear('totp_user', (string) $id);
        self::completeLogin($id, $ip);
        return true;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
        self::$loaded = false;
    }

    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    }

    /** Utilisateur courant, relu en base a chaque requete (un compte desactive est coupe immediatement). */
    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$user;
        }
        self::$loaded = true;
        $id = Session::get('user_id');
        if (!is_int($id)) {
            return null;
        }
        // Une session volee sur un autre navigateur est refusee
        $ua = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (!hash_equals((string) Session::get('ua', ''), $ua)) {
            self::logout();
            self::$loaded = true;
            return null;
        }
        $user = Database::one('SELECT id, name, email, role, active, totp_enabled FROM users WHERE id = ?', [$id]);
        if ($user === null || (int) $user['active'] !== 1) {
            self::logout();
            self::$loaded = true;
            return null;
        }
        return self::$user = $user;
    }

    public static function id(): ?int
    {
        $u = self::user();
        return $u ? (int) $u['id'] : null;
    }

    public static function hasRole(string $role): bool
    {
        $u = self::user();
        return $u !== null && $u['role'] === $role;
    }

    public static function requireLogin(): bool
    {
        // Les pages d'administration ne doivent jamais etre mises en cache
        header('Cache-Control: no-store, no-cache, must-revalidate, private');
        header('Pragma: no-cache');
        header('X-Robots-Tag: noindex, nofollow');
        $user = self::user();
        if ($user === null) {
            Response::redirect('/admin/login');
            return false;
        }
        // Les administrateurs doivent activer la double authentification (desactivable dans config.php)
        if (Config::get('require_2fa_admins', true) && $user['role'] === 'admin' && (int) ($user['totp_enabled'] ?? 0) !== 1) {
            $allowed = ['/admin/compte', '/admin/compte/2fa/preparer', '/admin/compte/2fa/activer', '/admin/logout'];
            if (!in_array(current_path(), $allowed, true)) {
                Session::flash('error', 'Pour protéger les données de l\'ONG, les administrateurs doivent activer la double authentification avant de continuer.');
                Response::redirect('/admin/compte');
                return false;
            }
        }
        return true;
    }

    public static function requireRole(string $role): bool
    {
        if (!self::requireLogin()) {
            return false;
        }
        if (!self::hasRole($role)) {
            View::renderError(403);
            return false;
        }
        return true;
    }
}
