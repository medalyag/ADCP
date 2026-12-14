<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Gallery extends Model
{
    protected static string $table = 'gallery_images';
    protected static array $fillable = ['owner_type', 'owner_id', 'image', 'caption'];
    public const OWNERS = ['projets', 'evenements'];

    public static function for(string $type, int $id): array
    {
        return Database::all('SELECT * FROM gallery_images WHERE owner_type = ? AND owner_id = ? ORDER BY id', [$type, $id]);
    }

    public static function deleteAllFor(string $type, int $id): void
    {
        foreach (self::for($type, $id) as $img) {
            \App\Core\Uploader::delete($img['image']);
        }
        Database::run('DELETE FROM gallery_images WHERE owner_type = ? AND owner_id = ?', [$type, $id]);
    }
}
