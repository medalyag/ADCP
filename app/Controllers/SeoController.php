<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;

/** robots.txt et sitemap.xml. Necessitent 'site_url' dans config.php (ex: https://adcp-mali.org). */
final class SeoController extends Controller
{
    public function robots(Request $r): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nAllow: /\nDisallow: /uploads/\n";
        if ($base = $this->siteUrl()) {
            echo "\nSitemap: {$base}/sitemap.xml\n";
        }
    }

    public function sitemap(Request $r): void
    {
        $base = $this->siteUrl();
        if ($base === null) {
            \App\Core\View::renderError(404);
            return;
        }
        $urls = [['/', null]];
        foreach (['/a-propos', '/actions', '/actualites', '/evenements', '/contact', '/partenariat'] as $p) {
            $urls[] = [$p, null];
        }
        foreach (Database::all('SELECT slug, updated_at FROM projects WHERE is_published = 1') as $row) {
            $urls[] = ['/actions/' . $row['slug'], $row['updated_at']];
        }
        foreach (Database::all('SELECT slug, updated_at FROM articles WHERE is_published = 1') as $row) {
            $urls[] = ['/actualites/' . $row['slug'], $row['updated_at']];
        }
        foreach (Database::all('SELECT slug, updated_at FROM events WHERE is_published = 1') as $row) {
            $urls[] = ['/evenements/' . $row['slug'], $row['updated_at']];
        }
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$path, $date]) {
            echo '<url><loc>' . htmlspecialchars($base . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
            if ($date) {
                echo '<lastmod>' . date('Y-m-d', (int) strtotime((string) $date)) . '</lastmod>';
            }
            echo "</url>\n";
        }
        echo '</urlset>';
    }

    /** Adresse du site definie par l'administrateur (jamais deduite de l'en-tete Host, qui est falsifiable). */
    private function siteUrl(): ?string
    {
        $u = rtrim((string) Config::get('site_url', ''), '/');
        return preg_match('#^https?://[a-z0-9.-]+(:\d+)?(/[a-z0-9._~/-]*)?$#i', $u) ? $u : null;
    }
}
