<?php
declare(strict_types=1);

namespace App\Core;

/** Limite le nombre de tentatives (connexion, formulaires) par IP / email. */
final class RateLimiter
{
    public static function tooMany(string $bucket, string $key, int $max, int $windowSeconds): bool
    {
        $count = (int) Database::value(
            'SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND key_hash = ? AND created_at > ?',
            [$bucket, Security::fingerprint($key), time() - $windowSeconds]
        );
        return $count >= $max;
    }

    public static function hit(string $bucket, string $key): void
    {
        Database::run(
            'INSERT INTO rate_limits (bucket, key_hash, created_at) VALUES (?, ?, ?)',
            [$bucket, Security::fingerprint($key), time()]
        );
        // Nettoyage occasionnel des anciennes entrees
        if (random_int(1, 50) === 1) {
            Database::run('DELETE FROM rate_limits WHERE created_at < ?', [time() - 86400]);
        }
    }

    public static function clear(string $bucket, string $key): void
    {
        Database::run('DELETE FROM rate_limits WHERE bucket = ? AND key_hash = ?', [$bucket, Security::fingerprint($key)]);
    }
}
