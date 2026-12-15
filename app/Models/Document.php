<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Document extends Model
{
    protected static string $table = 'documents';
    protected static array $fillable = ['title', 'description', 'category', 'year', 'file', 'original_name', 'mime', 'size', 'is_published', 'created_by', 'title_en', 'description_en'];

    public const CATEGORIES = [
        'rapport' => 'Rapports', 'juridique' => 'Documents juridiques', 'projet' => 'Documents de projet',
        'financier' => 'Transparence financière', 'autre' => 'Autres documents',
    ];

    public static function published(): array
    {
        return Database::all('SELECT id, title, description, category, year, mime, size FROM documents WHERE is_published = 1 ORDER BY category, year DESC, title');
    }

    public static function findPublished(int $id): ?array
    {
        return Database::one('SELECT * FROM documents WHERE id = ? AND is_published = 1', [$id]);
    }

    public static function adminList(): array
    {
        return Database::all('SELECT * FROM documents ORDER BY created_at DESC');
    }
}
