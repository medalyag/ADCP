<?php
declare(strict_types=1);

namespace App\Core;

/** Export SQL complet de la base, sans mysqldump (indisponible sur l'hebergement gratuit). Ecrit au fil de l'eau. */
final class SqlDump
{
    /** Tables volatiles : inutiles a restaurer. */
    private const SKIP_DATA = ['rate_limits', 'page_views'];

    public static function stream(): void
    {
        $pdo = Database::pdo();
        echo "-- Sauvegarde ADCP du " . date('Y-m-d H:i:s') . "\n-- Contient des donnees sensibles : conservez ce fichier en lieu sur.\n";
        echo "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        foreach ($tables as $t) {
            $t = (string) $t;
            if (!preg_match('/^[A-Za-z0-9_]+$/', $t)) {
                continue;
            }
            $create = $pdo->query("SHOW CREATE TABLE `$t`")->fetch(\PDO::FETCH_NUM);
            echo "DROP TABLE IF EXISTS `$t`;\n" . $create[1] . ";\n\n";
            if (in_array($t, self::SKIP_DATA, true)) {
                continue;
            }
            $stmt = $pdo->query("SELECT * FROM `$t`", \PDO::FETCH_ASSOC);
            $batch = [];
            $cols = null;
            while ($row = $stmt->fetch()) {
                $cols ??= '`' . implode('`, `', array_keys($row)) . '`';
                $batch[] = '(' . implode(', ', array_map(static fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row)) . ')';
                if (count($batch) >= 200) {
                    echo "INSERT INTO `$t` ($cols) VALUES\n" . implode(",\n", $batch) . ";\n";
                    $batch = [];
                }
            }
            if ($batch !== []) {
                echo "INSERT INTO `$t` ($cols) VALUES\n" . implode(",\n", $batch) . ";\n";
            }
            echo "\n";
        }
        echo "SET FOREIGN_KEY_CHECKS=1;\n-- Fin de la sauvegarde\n";
    }
}
