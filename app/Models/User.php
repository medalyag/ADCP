<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM users');
    }

    public static function all(): array
    {
        return Database::all('SELECT id, name, email, role, active, last_login, created_at, totp_enabled FROM users ORDER BY created_at ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT id, name, email, role, active, last_login, totp_enabled FROM users WHERE id = ?', [$id]);
    }

    public static function create(string $name, string $email, string $hash, string $role): int
    {
        Database::run(
            'INSERT INTO users (name, email, password_hash, role, active, created_at) VALUES (?, ?, ?, ?, 1, NOW())',
            [$name, $email, $hash, $role]
        );
        return Database::insertId();
    }

    public static function emailTaken(string $email, int $ignoreId = 0): bool
    {
        return (int) Database::value('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?', [$email, $ignoreId]) > 0;
    }

    public static function update(int $id, string $name, string $email, string $role, int $active): void
    {
        Database::run('UPDATE users SET name = ?, email = ?, role = ?, active = ? WHERE id = ?', [$name, $email, $role, $active, $id]);
    }

    public static function setPassword(int $id, string $hash): void
    {
        Database::run('UPDATE users SET password_hash = ?, session_epoch = session_epoch + 1 WHERE id = ?', [$hash, $id]);
    }

    public static function passwordHash(int $id): ?string
    {
        $v = Database::value('SELECT password_hash FROM users WHERE id = ?', [$id]);
        return $v === null ? null : (string) $v;
    }

    public static function activeAdminCount(): int
    {
        return (int) Database::value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1");
    }
}
