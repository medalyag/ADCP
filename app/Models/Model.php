<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Base des modeles. Seules les colonnes de $fillable (definies dans le code, jamais
 * issues de l'utilisateur) peuvent etre ecrites : pas de "mass assignment".
 */
abstract class Model
{
    protected static string $table;
    /** @var string[] */
    protected static array $fillable = [];

    public static function fillable(): array
    {
        return static::$fillable;
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    public static function insert(array $data): int
    {
        $data = self::only($data);
        $cols = array_keys($data);
        $sql = sprintf(
            'INSERT INTO `%s` (%s, created_at, updated_at) VALUES (%s, NOW(), NOW())',
            static::$table,
            implode(', ', array_map(static fn($c) => "`$c`", $cols)),
            implode(', ', array_fill(0, count($cols), '?'))
        );
        Database::run($sql, array_values($data));
        return Database::insertId();
    }

    public static function update(int $id, array $data): void
    {
        $data = self::only($data);
        $set = implode(', ', array_map(static fn($c) => "`$c` = ?", array_keys($data)));
        Database::run(
            'UPDATE `' . static::$table . "` SET $set, updated_at = NOW() WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    private static function only(array $data): array
    {
        return array_intersect_key($data, array_flip(static::$fillable));
    }

    public static function slugify(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = strtr($text, ['é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','à'=>'a','â'=>'a','ä'=>'a','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','œ'=>'oe','æ'=>'ae']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim(substr($text, 0, 120), '-');
        return $text !== '' ? $text : 'contenu';
    }

    /** Slug unique : ajoute -2, -3... si deja pris. */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = self::slugify($title);
        $slug = $base;
        $i = 2;
        while (Database::value(
            'SELECT COUNT(*) FROM `' . static::$table . '` WHERE slug = ? AND id <> ?',
            [$slug, $ignoreId ?? 0]
        ) > 0) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
