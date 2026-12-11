<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Partnership
{
    public static function create(array $d): void
    {
        Database::run(
            'INSERT INTO partnership_offers (organization, contact_name, email, phone, website, type, proposal, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [$d['organization'], $d['contact_name'], $d['email'], $d['phone'], $d['website'], $d['type'], $d['proposal']]
        );
    }

    public static function all(?string $status = null): array
    {
        if ($status !== null) {
            return Database::all('SELECT * FROM partnership_offers WHERE status = ? ORDER BY created_at DESC LIMIT 500', [$status]);
        }
        return Database::all('SELECT * FROM partnership_offers ORDER BY created_at DESC LIMIT 500');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM partnership_offers WHERE id = ?', [$id]);
    }

    public static function updateStatus(int $id, string $status, ?string $note): void
    {
        Database::run('UPDATE partnership_offers SET status = ?, admin_note = ?, updated_at = NOW() WHERE id = ?', [$status, $note, $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM partnership_offers WHERE id = ?', [$id]);
    }

    public static function newCount(): int
    {
        return (int) Database::value("SELECT COUNT(*) FROM partnership_offers WHERE status = 'new'");
    }
}
