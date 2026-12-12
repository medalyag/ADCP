<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Mesure de frequentation respectueuse de la vie privee.
 *
 *  - aucun cookie, aucun script cote visiteur ;
 *  - l'adresse IP n'est JAMAIS enregistree : seule une empreinte HMAC(IP + navigateur + date + cle)
 *    est gardee. Elle change chaque jour : on compte les visiteurs du jour, sans pouvoir
 *    reconnaitre quelqu'un d'un jour a l'autre ni remonter a une personne ;
 *  - robots, administrateurs connectes, prechargements et visiteurs avec "Do Not Track" ignores ;
 *  - une erreur d'enregistrement ne doit JAMAIS affecter le site : tout est silencieux ;
 *  - les donnees de plus de 13 mois sont supprimees automatiquement.
 */
final class Analytics
{
    private const RETENTION_DAYS = 400;
    private const BOT = '/bot|crawl|spider|slurp|bing|yandex|baidu|duckduck|facebookexternalhit|whatsapp|telegram|preview|monitor|uptime|pingdom|lighthouse|headless|curl|wget|python|java\/|go-http|libwww|scrapy|httpclient|okhttp|axios|node-fetch|postman|gtmetrix|semrush|ahrefs|mj12|dotbot|petalbot|bytespider|gptbot|claude|ccbot|^$/i';

    /** A appeler avant le routage : l'enregistrement se fait a la toute fin de la requete. */
    public static function register(Request $request): void
    {
        if ($request->method !== 'GET' || PHP_SAPI === 'cli') {
            return;
        }
        register_shutdown_function(static function () use ($request): void {
            try {
                self::record($request);
            } catch (\Throwable $e) {
                error_log('Statistiques : ' . $e->getMessage());
            }
        });
    }

    private static function record(Request $request): void
    {
        // Seulement les vraies pages publiques reussies
        if (http_response_code() !== 200 || str_starts_with($request->path, '/admin')) {
            return;
        }
        $isHtml = false;
        foreach (headers_list() as $h) {
            if (stripos($h, 'content-type:') === 0 && stripos($h, 'text/html') !== false) {
                $isHtml = true;
            }
        }
        if (!$isHtml) {
            return;
        }
        $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300);
        if (preg_match(self::BOT, $ua)) {
            return;
        }
        if (($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1') {
            return;
        }
        $purpose = strtolower((string) ($_SERVER['HTTP_SEC_PURPOSE'] ?? $_SERVER['HTTP_PURPOSE'] ?? ''));
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'prerender')) {
            return;
        }
        if (Session::get('user_id') !== null) { // l'equipe n'est pas comptee
            return;
        }

        $day = date('Y-m-d');
        $visitor = substr(hash_hmac('sha256', $request->ip() . '|' . $ua . '|' . $day, (string) Config::get('app_key', '')), 0, 32);

        Database::run(
            'INSERT INTO page_views (day, path, referrer, device, browser, visitor_hash, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [$day, substr($request->path, 0, 190), self::referrerHost(), self::device($ua), self::browser($ua), $visitor]
        );

        if (random_int(1, 200) === 1) {
            Database::run('DELETE FROM page_views WHERE day < ?', [date('Y-m-d', time() - self::RETENTION_DAYS * 86400)]);
        }
    }

    /** Domaine d'origine uniquement (jamais l'adresse complete) ; null si acces direct ou provenance interne. */
    private static function referrerHost(): ?string
    {
        $ref = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        if ($ref === '' || strlen($ref) > 2000) {
            return null;
        }
        $host = strtolower((string) parse_url($ref, PHP_URL_HOST));
        $host = preg_replace('/^www\./', '', $host) ?? '';
        if ($host === '' || !preg_match('/^[a-z0-9.-]{3,120}$/', $host)) {
            return null;
        }
        $own = strtolower(preg_replace('/^www\./', '', (string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? ''))) ?? '');
        return $host === $own ? null : $host;
    }

    public static function device(string $ua): string
    {
        if (preg_match('/ipad|tablet|kindle|silk|(android(?!.*mobile))/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobi|iphone|ipod|android|blackberry|opera mini|windows phone/i', $ua)) {
            return 'mobile';
        }
        return 'desktop';
    }

    public static function browser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/edg(e|a|ios)?\//i', $ua) => 'Edge',
            (bool) preg_match('/opr\/|opera/i', $ua) => 'Opera',
            (bool) preg_match('/samsungbrowser/i', $ua) => 'Samsung',
            (bool) preg_match('/firefox|fxios/i', $ua) => 'Firefox',
            (bool) preg_match('/chrome|crios|chromium/i', $ua) => 'Chrome',
            (bool) preg_match('/safari/i', $ua) => 'Safari',
            default => 'Autre',
        };
    }
}
