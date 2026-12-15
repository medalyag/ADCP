<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Article extends Model
{
    protected static string $table = 'articles';
    protected static array $fillable = [
        'title_en', 'excerpt_en', 'body_en', 'location_en',
        'slug', 'title', 'excerpt', 'body', 'category', 'author', 'location', 'read_minutes',
        'image', 'is_featured', 'is_published', 'published_at', 'created_by',
    ];

    public const PER_PAGE = 6;

    /** @return array{items: array, total: int, pages: int} */
    public static function paginate(?string $category, ?string $search, int $page): array
    {
        $where = ['is_published = 1', 'published_at <= NOW()'];
        $params = [];
        if ($category !== null) {
            $where[] = 'category = ?';
            $params[] = $category;
        }
        if ($search !== null && $search !== '') {
            // Echappe les jokers LIKE pour que la recherche reste litterale
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $where[] = '(title LIKE ? OR excerpt LIKE ?)';
            array_push($params, $like, $like);
        }
        $w = implode(' AND ', $where);
        $total = (int) Database::value("SELECT COUNT(*) FROM articles WHERE $w", $params);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        $items = Database::all(
            "SELECT * FROM articles WHERE $w ORDER BY is_featured DESC, published_at DESC LIMIT ? OFFSET ?",
            [...$params, self::PER_PAGE, ($page - 1) * self::PER_PAGE]
        );
        return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function latest(int $limit = 3): array
    {
        return Database::all(
            'SELECT * FROM articles WHERE is_published = 1 AND published_at <= NOW() ORDER BY published_at DESC LIMIT ?',
            [$limit]
        );
    }

    public static function countsByCategory(): array
    {
        $rows = Database::all('SELECT category, COUNT(*) AS n FROM articles WHERE is_published = 1 AND published_at <= NOW() GROUP BY category');
        return array_column($rows, 'n', 'category');
    }

    public static function findPublished(string $slug): ?array
    {
        return Database::one('SELECT * FROM articles WHERE slug = ? AND is_published = 1 AND published_at <= NOW()', [$slug]);
    }

    public static function clearFeatured(?int $exceptId = null): void
    {
        Database::run('UPDATE articles SET is_featured = 0 WHERE id <> ?', [$exceptId ?? 0]);
    }

    public static function adminList(): array
    {
        return Database::all('SELECT id, title, category, is_published, is_featured, published_at FROM articles ORDER BY published_at DESC');
    }
}
