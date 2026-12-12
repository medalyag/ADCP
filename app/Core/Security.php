<?php
declare(strict_types=1);

namespace App\Core;

final class Security
{
    public static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
    }

    public static function enforceHttps(): void
    {
        if (PHP_SAPI === 'cli' || !Config::get('force_https', false) || self::isHttps()) {
            return;
        }
        $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        // Valide le Host pour empecher une redirection vers un domaine pirate
        if (!preg_match('/^[a-z0-9.-]+(:\d+)?$/i', $host)) {
            http_response_code(400);
            exit('Requete invalide.');
        }
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $uri = preg_replace('/[\r\n]/', '', $uri) ?? '/';
        header('Location: https://' . $host . $uri, true, 301);
        exit;
    }

    public static function sendHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        header_remove('X-Powered-By');
        $csp = [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com",
            "font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com",
            "img-src 'self' data: https://images.unsplash.com",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];
        if (self::isHttps()) {
            $csp[] = 'upgrade-insecure-requests';
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        header('Content-Security-Policy: ' . implode('; ', $csp));
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        header('Cross-Origin-Resource-Policy: same-origin');
    }

    /** Empreinte HMAC d'une valeur (IP, email) : permet de limiter les abus sans stocker la donnee en clair. */
    public static function fingerprint(string $value): string
    {
        return hash_hmac('sha256', strtolower($value), (string) Config::get('app_key', 'insecure'));
    }
}
