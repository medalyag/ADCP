<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Indicateur de suivi-evaluation d'un projet : valeur de depart, cible, valeur actuelle. */
final class Indicator extends Model
{
    protected static string $table = 'project_indicators';
    protected static array $fillable = ['project_id', 'label', 'unit', 'baseline', 'target', 'current', 'source', 'sort_order'];

    public static function forProject(int $projectId): array
    {
        return Database::all('SELECT * FROM project_indicators WHERE project_id = ? ORDER BY sort_order, id', [$projectId]);
    }

    /** Progression en % entre la valeur de depart et la cible, bornee a 0-100. */
    public static function progress(array $i): int
    {
        $range = (float) $i['target'] - (float) $i['baseline'];
        if ($range == 0.0) {
            return (float) $i['current'] >= (float) $i['target'] ? 100 : 0;
        }
        return (int) max(0, min(100, round(((float) $i['current'] - (float) $i['baseline']) / $range * 100)));
    }
}
