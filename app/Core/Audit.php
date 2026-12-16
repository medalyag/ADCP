<?php
declare(strict_types=1);

namespace App\Core;

/** Journal des actions sensibles (qui a fait quoi, quand). */
final class Audit
{
    public static function log(string $action, string $entity, ?int $entityId = null, ?int $userId = null, ?string $ip = null, ?string $target = null): void
    {
        try {
            Database::run(
                'INSERT INTO audit_log (user_id, action, entity, entity_id, ip_hash, target_hash, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
                [$userId ?? Auth::id(), $action, $entity, $entityId, Security::fingerprint($ip ?? (string) ($_SERVER['REMOTE_ADDR'] ?? '')), $target]
            );
        } catch (\Throwable $e) {
            error_log('Audit impossible : ' . $e->getMessage());
        }
    }
}
