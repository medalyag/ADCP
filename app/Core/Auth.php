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

        Session::regenerate(); // anti fixation de session
        Session::set('user_id', (int) $user['id']);
        Session::set('ua', hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? '')));
        Database::run('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
        Audit::log('login', 'user', (int) $user['id'], (int) $user['id'], $ip);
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
        $user = Database::one('SELECT id, name, email, role, active FROM users WHERE id = ?', [$id]);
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
        if (self::user() === null) {
            Response::redirect('/admin/login');
            return false;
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
