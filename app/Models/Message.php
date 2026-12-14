<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Message
{
    public static function create(array $d): void
    {
        Database::run(
            'INSERT INTO messages (name, email, phone, subject, region, message, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [$d['name'], $d['email'], $d['phone'], $d['subject'], $d['region'], $d['message']]
        );
    }

    public static function all(): array
    {
        return Database::all('SELECT * FROM messages ORDER BY created_at DESC LIMIT 500');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM messages WHERE id = ?', [$id]);
    }

    public static function markRead(int $id, bool $read = true): void
    {
        Database::run('UPDATE messages SET is_read = ? WHERE id = ?', [$read ? 1 : 0, $id]);
    }

    public static function setFollowUp(int $id, string $status, ?string $note): void
    {
        Database::run('UPDATE messages SET status = ?, admin_note = ? WHERE id = ?', [$status, $note, $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM messages WHERE id = ?', [$id]);
    }

    public static function unreadCount(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM messages WHERE is_read = 0');
    }
}
