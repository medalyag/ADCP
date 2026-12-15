<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Project extends Model
{
    protected static string $table = 'projects';
    protected static array $fillable = [
        'title_en', 'summary_en', 'description_en', 'location_en', 'period_label_en', 'extra_label_en',
        'slug', 'title', 'summary', 'description', 'domain', 'location', 'period_label',
        'extra_label', 'status', 'image', 'is_published', 'created_by',
    ];

    public static function publishedByDomain(): array
    {
        $out = [];
        foreach (Database::all('SELECT * FROM projects WHERE is_published = 1 ORDER BY created_at DESC') as $p) {
            $out[$p['domain']][] = $p;
        }
        return $out;
    }

    public static function latest(int $limit = 2): array
    {
        return Database::all('SELECT * FROM projects WHERE is_published = 1 ORDER BY created_at DESC LIMIT ?', [$limit]);
    }

    public static function findPublished(string $slug): ?array
    {
        return Database::one('SELECT * FROM projects WHERE slug = ? AND is_published = 1', [$slug]);
    }

    public static function adminList(): array
    {
        return Database::all('SELECT id, title, domain, status, is_published, created_at FROM projects ORDER BY created_at DESC');
    }
}
