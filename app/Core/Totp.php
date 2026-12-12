<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Double authentification TOTP (RFC 6238 : 6 chiffres, 30 s, HMAC-SHA1),
 * compatible Google Authenticator, Microsoft Authenticator, Aegis, FreeOTP...
 * Aucune bibliotheque externe.
 */
final class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const PERIOD = 30;
    private const DIGITS = 6;

    public static function generateSecret(): string
    {
        return self::base32Encode(random_bytes(20)); // 160 bits
    }

    /** Retourne le numero de periode valide (pour bloquer le rejeu), ou null. */
    public static function verify(string $secret, string $code, int $lastStep = 0): ?int
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';
        if (!preg_match('/^\d{6}$/', $code)) {
            return null;
        }
        $key = self::base32Decode($secret);
        if ($key === '') {
            return null;
        }
        $now = intdiv(time(), self::PERIOD);
        for ($step = $now - 1; $step <= $now + 1; $step++) { // tolerance de +/- 30 s
            if ($step > $lastStep && hash_equals(self::code($key, $step), $code)) {
                return $step;
            }
        }
        return null;
    }

    public static function uri(string $secret, string $account, string $issuer = 'ADCP'): string
    {
        return 'otpauth://totp/' . rawurlencode($issuer . ':' . $account)
            . '?secret=' . $secret . '&issuer=' . rawurlencode($issuer) . '&algorithm=SHA1&digits=6&period=30';
    }

    /** Cle lisible par groupes de 4 : ABCD EFGH ... */
    public static function pretty(string $secret): string
    {
        return trim(chunk_split($secret, 4, ' '));
    }

    // --- Chiffrement de la cle en base (AES-256-GCM, cle derivee de app_key) --

    public static function encrypt(string $plain): string
    {
        if (!function_exists('openssl_encrypt')) {
            throw new \RuntimeException('Extension openssl indisponible.');
        }
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plain, 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false) {
            throw new \RuntimeException('Chiffrement impossible.');
        }
        return base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(?string $blob): ?string
    {
        if ($blob === null || $blob === '' || !function_exists('openssl_decrypt')) {
            return null;
        }
        $raw = base64_decode($blob, true);
        if ($raw === false || strlen($raw) < 29) {
            return null;
        }
        $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
        return $plain === false ? null : $plain;
    }

    private static function key(): string
    {
        $appKey = (string) Config::get('app_key', '');
        if (strlen($appKey) < 30 || str_starts_with($appKey, 'CHANGER')) {
            throw new \RuntimeException('app_key non configuree.');
        }
        return hash('sha256', 'adcp-totp|' . $appKey, true);
    }

    // --- Utilitaires -----------------------------------------------------

    private static function code(string $key, int $step): string
    {
        $hash = hash_hmac('sha1', pack('J', $step), $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $bin = ((ord($hash[$offset]) & 0x7F) << 24) | (ord($hash[$offset + 1]) << 16)
             | (ord($hash[$offset + 2]) << 8) | ord($hash[$offset + 3]);
        return str_pad((string) ($bin % (10 ** self::DIGITS)), self::DIGITS, '0', STR_PAD_LEFT);
    }

    public static function base32Encode(string $bin): string
    {
        $bits = '';
        foreach (str_split($bin) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            $out .= self::ALPHABET[bindec(str_pad($chunk, 5, '0'))];
        }
        return $out;
    }

    public static function base32Decode(string $b32): string
    {
        $b32 = strtoupper(preg_replace('/[\s=]+/', '', $b32) ?? '');
        $bits = '';
        foreach (str_split($b32) as $c) {
            $pos = strpos(self::ALPHABET, $c);
            if ($pos === false) {
                return '';
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $out .= chr(bindec($byte));
            }
        }
        return $out;
    }
}
