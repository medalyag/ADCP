<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class TeamMember extends Model
{
    protected static string $table = 'team_members';
    protected static array $fillable = ['name', 'role', 'description', 'contact', 'image', 'sort_order', 'is_published', 'created_by', 'role_en', 'description_en'];

    public static function published(): array
    {
        return Database::all('SELECT * FROM team_members WHERE is_published = 1 ORDER BY sort_order, id');
    }

    public static function adminList(): array
    {
        return Database::all('SELECT * FROM team_members ORDER BY sort_order, id');
    }
}
