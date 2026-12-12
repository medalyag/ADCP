<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Lecture des statistiques de frequentation (voir App\Core\Analytics pour la collecte). */
final class Stats
{
    public const PERIODS = [7, 30, 90];

    private static function since(int $days): string
    {
        return date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
    }

    /** Pages vues et visites (visiteurs uniques par jour) sur les N derniers jours, aujourd'hui inclus. */
    public static function totals(int $days): array
    {
        $row = Database::one(
            'SELECT COUNT(*) AS views, COUNT(DISTINCT day, visitor_hash) AS visits FROM page_views WHERE day >= ?',
            [self::since($days)]
        );
        return ['views' => (int) ($row['views'] ?? 0), 'visits' => (int) ($row['visits'] ?? 0)];
    }

    /** Totaux de la periode precedente de meme longueur (pour la tendance). */
    public static function previousTotals(int $days): array
    {
        $row = Database::one(
            'SELECT COUNT(*) AS views, COUNT(DISTINCT day, visitor_hash) AS visits FROM page_views WHERE day >= ? AND day < ?',
            [self::since($days * 2), self::since($days)]
        );
        return ['views' => (int) ($row['views'] ?? 0), 'visits' => (int) ($row['visits'] ?? 0)];
    }

    /** Serie jour par jour, avec les jours sans visite a zero. @return list<array{day:string,views:int,visits:int}> */
    public static function daily(int $days): array
    {
        $rows = Database::all(
            'SELECT day, COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visits FROM page_views WHERE day >= ? GROUP BY day',
            [self::since($days)]
        );
        $byDay = [];
        foreach ($rows as $r) {
            $byDay[(string) $r['day']] = $r;
        }
        $out = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $out[] = ['day' => $d, 'views' => (int) ($byDay[$d]['views'] ?? 0), 'visits' => (int) ($byDay[$d]['visits'] ?? 0)];
        }
        return $out;
    }

    public static function topPages(int $days, int $limit = 10): array
    {
        return Database::all(
            'SELECT path, COUNT(*) AS views FROM page_views WHERE day >= ? GROUP BY path ORDER BY views DESC, path ASC LIMIT ' . (int) $limit,
            [self::since($days)]
        );
    }

    public static function referrers(int $days, int $limit = 8): array
    {
        return Database::all(
            'SELECT referrer, COUNT(*) AS views FROM page_views WHERE day >= ? AND referrer IS NOT NULL GROUP BY referrer ORDER BY views DESC LIMIT ' . (int) $limit,
            [self::since($days)]
        );
    }

    /** @param 'device'|'browser' $column (valeur fixe, jamais issue de l'utilisateur) */
    public static function breakdown(string $column, int $days): array
    {
        if (!in_array($column, ['device', 'browser'], true)) {
            throw new \InvalidArgumentException('Colonne invalide.');
        }
        return Database::all(
            "SELECT $column AS label, COUNT(*) AS views FROM page_views WHERE day >= ? GROUP BY $column ORDER BY views DESC",
            [self::since($days)]
        );
    }

    /** Libelle lisible d'une adresse de page. */
    public static function pageLabel(string $path): string
    {
        $fixed = [
            '/' => 'Accueil', '/a-propos' => 'Qui sommes-nous ?', '/actions' => 'Nos actions',
            '/actualites' => 'Actualités', '/evenements' => 'Événements', '/contact' => 'Contact', '/partenariat' => 'Partenariat',
        ];
        return $fixed[$path] ?? $path;
    }
}
