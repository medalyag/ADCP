<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Interface bilingue FR (par defaut) / EN (prefixe /en).
 * Seuls les textes de l'interface sont traduits (app/lang/en.php) ; les contenus saisis
 * dans l'admin (projets, actualites...) restent dans la langue de leur redaction.
 * La langue est deduite UNIQUEMENT de l'URL : aucune valeur utilisateur n'est reflechie.
 */
final class Lang
{
    private static string $lang = 'fr';
    /** @var array<string,string>|null */
    private static ?array $dict = null;

    /** Retire le prefixe /en et memorise la langue. */
    private static bool $forced = false;

    public static function detect(string $path): string
    {
        if (self::$forced) {
            return ($path === '/en' || str_starts_with($path, '/en/')) ? '/' . ltrim(substr($path, 3), '/') : $path;
        }
        if ($path === '/en' || str_starts_with($path, '/en/')) {
            self::$lang = 'en';
            return '/' . ltrim(substr($path, 3), '/');
        }
        self::$lang = 'fr';
        return $path;
    }

    private static bool $fallback = false;

    /** Un contenu n'a pas de version anglaise : la page affichera un avis. */
    public static function markFallback(): void
    {
        self::$fallback = true;
    }

    public static function hasFallback(): bool
    {
        return self::$fallback;
    }

    /** Apercu admin : affiche une page dans la langue choisie, sans passer par l'URL. */
    public static function force(string $lang): void
    {
        self::$forced = true;
        self::$lang = $lang === 'en' ? 'en' : 'fr';
    }

    public static function isEn(): bool
    {
        return self::$lang === 'en';
    }

    public static function code(): string
    {
        return self::$lang;
    }

    public static function t(string $fr): string
    {
        if (self::$lang !== 'en') {
            return $fr;
        }
        self::$dict ??= (require APP_PATH . '/lang/en.php');
        return self::$dict[$fr] ?? $fr;
    }

    /** Ajoute /en aux liens publics (pas aux fichiers statiques ni a l'administration). */
    public static function prefix(string $internalPath): string
    {
        if (!self::isEn()) {
            return $internalPath;
        }
        $p = ltrim($internalPath, '/');
        if (preg_match('#^(assets/|uploads/|Photo/|photo\.jpg|robots\.txt|sitemap\.xml|admin(/|$))#', $p)) {
            return $internalPath;
        }
        return '/en' . ($p === '' ? '' : '/' . $p);
    }

    /** URL de la meme page en francais / en anglais (chemin INTERNE sans prefixe de langue). */
    public static function frUrl(string $internalPath): string
    {
        return self::build($internalPath, false);
    }

    public static function enUrl(string $internalPath): string
    {
        return self::build($internalPath, true);
    }

    private static function build(string $internalPath, bool $en): string
    {
        $p = '/' . ltrim($internalPath, '/');
        if (str_starts_with($p, '/__') || preg_match('#^/admin(/|$)#', $p)) {
            return rtrim((string) Config::get('base_path', ''), '/') . '/';
        }
        $prefixed = $en ? ($p === '/' ? '/en' : '/en' . $p) : $p;
        return rtrim((string) Config::get('base_path', ''), '/') . $prefixed;
    }
}
