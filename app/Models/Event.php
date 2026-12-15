<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Event extends Model
{
    protected static string $table = 'events';
    protected static array $fillable = [
        'title_en', 'summary_en', 'description_en', 'location_en',
        'slug', 'title', 'summary', 'description', 'location', 'starts_at', 'ends_at',
        'image', 'is_published', 'created_by',
    ];

    public static function upcoming(int $limit = 20): array
    {
        return Database::all(
            'SELECT * FROM events WHERE is_published = 1 AND COALESCE(ends_at, starts_at) >= NOW() ORDER BY starts_at ASC LIMIT ?',
            [$limit]
        );
    }

    public static function past(int $limit = 20): array
    {
        return Database::all(
            'SELECT * FROM events WHERE is_published = 1 AND COALESCE(ends_at, starts_at) < NOW() ORDER BY starts_at DESC LIMIT ?',
            [$limit]
        );
    }

    public static function findPublished(string $slug): ?array
    {
        return Database::one('SELECT * FROM events WHERE slug = ? AND is_published = 1', [$slug]);
    }

    public static function adminList(): array
    {
        return Database::all('SELECT id, title, location, starts_at, is_published FROM events ORDER BY starts_at DESC');
    }
}
