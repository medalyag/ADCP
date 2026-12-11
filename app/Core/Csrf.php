<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    /** Verifie le jeton ET l'origine de la requete (double protection). */
    public static function verify(Request $request): bool
    {
        $sent = $request->post('_csrf');
        if (!is_string($sent) || $sent === '' || !hash_equals(self::token(), $sent)) {
            return false;
        }
        foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $h) {
            $val = $_SERVER[$h] ?? '';
            if ($val !== '') {
                $host = parse_url($val, PHP_URL_HOST);
                $port = parse_url($val, PHP_URL_PORT);
                $reqHost = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
                if (!is_string($host) || strtolower($host) !== $reqHost) {
                    return false;
                }
                break;
            }
        }
        return true;
    }
}
