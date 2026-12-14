<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Export CSV sur : protege contre l'injection de formules Excel/LibreOffice
 * (une cellule commencant par = + - @ ou tabulation est neutralisee par une apostrophe).
 */
final class Csv
{
    public static function cell(mixed $v): string
    {
        $s = str_replace(["\0"], '', (string) ($v ?? ''));
        if ($s !== '' && preg_match('/^[=+\-@\t\r]/', $s)) {
            $s = "'" . $s;
        }
        return $s;
    }

    public static function send(string $filename, array $header, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) . '"');
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM : accents corrects dans Excel
        fputcsv($out, array_map([self::class, 'cell'], $header), ';', '"', '\\');
        foreach ($rows as $row) {
            fputcsv($out, array_map([self::class, 'cell'], $row), ';', '"', '\\');
        }
        fclose($out);
        exit;
    }
}
