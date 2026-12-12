<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Adresse secrete de l'administration.
 *
 * Le code utilise toujours le prefixe interne /admin. Si config.php definit
 * 'admin_path' => 'mon-secret', alors :
 *  - /mon-secret/... est traduit en /admin/... avant le routage ;
 *  - /admin/... repond 404 (l'adresse evidente n'existe plus) ;
 *  - tous les liens generes par url() utilisent /mon-secret.
 *
 * C'est de l'obscurite en COMPLEMENT de la securite reelle (mot de passe,
 * limitation des essais, double authentification), jamais a sa place.
 */
final class AdminPath
{
    public const INTERNAL = 'admin';
    private const RESERVED = [
        'a-propos', 'actions', 'actualites', 'evenements', 'contact', 'partenariat',
        'assets', 'uploads', 'sitemap', 'robots', 'config', 'app', 'database', 'storage',
        'tests', 'tools', 'docs', 'login', 'connexion', 'administrateur', 'administration',
        'wp-admin', 'wp-login', 'dashboard', 'backoffice', 'cpanel', 'phpmyadmin',
    ];

    /** Segment secret courant, ou null si la valeur configuree est invalide (administration desactivee). */
    public static function secret(): ?string
    {
        $v = Config::get('admin_path', self::INTERNAL);
        if (!is_string($v) || $v === '' || $v === self::INTERNAL) {
            return self::INTERNAL;
        }
        if (!preg_match('/^[a-z0-9][a-z0-9-]{9,60}$/', $v) || in_array($v, self::RESERVED, true)) {
            return null;
        }
        return $v;
    }

    public static function isDefault(): bool
    {
        return self::secret() === self::INTERNAL;
    }

    /** Chemin recu du navigateur -> chemin interne. Un acces direct a /admin devient une 404. */
    public static function toInternal(string $path): string
    {
        $secret = self::secret();
        $isUnder = static fn (string $p, string $seg): bool => $p === '/' . $seg || str_starts_with($p, '/' . $seg . '/');

        if ($secret === self::INTERNAL) {
            return $path;
        }
        if ($secret !== null && $isUnder($path, $secret)) {
            return '/' . self::INTERNAL . substr($path, strlen($secret) + 1);
        }
        if ($isUnder($path, self::INTERNAL)) {
            return '/__introuvable__';
        }
        return $path;
    }

    /** Chemin interne -> chemin public (pour les liens et redirections). */
    public static function toPublic(string $path): string
    {
        $secret = self::secret();
        if ($secret === null || $secret === self::INTERNAL) {
            return $path;
        }
        if ($path === '/' . self::INTERNAL || str_starts_with($path, '/' . self::INTERNAL . '/')) {
            return '/' . $secret . substr($path, strlen(self::INTERNAL) + 1);
        }
        return $path;
    }
}
