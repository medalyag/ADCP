<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    private const IDLE_TIMEOUT = 1800;      // 30 min d'inactivite
    private const ABSOLUTE_TIMEOUT = 28800; // 8 h maximum

    public static function start(): void
    {
        if (PHP_SAPI === 'cli' || session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $path = STORAGE_PATH . '/sessions';
        if (is_dir($path) && is_writable($path)) {
            session_save_path($path);
        }
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        ini_set('session.gc_probability', '1');
        ini_set('session.gc_divisor', '50');
        ini_set('session.gc_maxlifetime', (string) self::ABSOLUTE_TIMEOUT);
        session_name('ADCPSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => rtrim((string) Config::get('base_path', ''), '/') . '/',
            'secure'   => Security::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        $now = time();
        if (isset($_SESSION['_started'])) {
            if ($now - (int) ($_SESSION['_last'] ?? 0) > self::IDLE_TIMEOUT
                || $now - (int) $_SESSION['_started'] > self::ABSOLUTE_TIMEOUT) {
                self::destroy();
                session_start();
            }
        }
        $_SESSION['_started'] ??= $now;
        $_SESSION['_last'] = $now;
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['_started'] = time();
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'] ?? '',
                'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax',
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function flash(string $key, string $message): void
    {
        $message = Lang::t($message);
        $_SESSION['_flash'][$key] = $message;
    }

    public static function pullFlash(string $key): ?string
    {
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }

    /** Conserve les saisies (sans mots de passe) pour reafficher le formulaire apres une erreur. */
    public static function flashOld(array $input): void
    {
        unset($input['password'], $input['password_confirm'], $input['current_password'], $input['code'], $input['setup_token'], $input['_csrf']);
        $_SESSION['_old'] = array_map(static fn($v) => is_scalar($v) ? (string) $v : '', $input);
    }

    public static function peekOld(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_old'][$key] ?? $default;
    }

    public static function clearOld(): void
    {
        unset($_SESSION['_old']);
    }

    public static function flashErrors(array $errors): void
    {
        $_SESSION['_errors'] = $errors;
    }

    public static function pullErrors(): array
    {
        $e = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $e;
    }
}
