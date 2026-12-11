<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    /** @var string[] scripts specifiques a la page (fichiers externes : la CSP interdit le JS integre) */
    private static array $scripts = [];

    public static function addScript(string $path): void
    {
        self::$scripts[$path] = $path;
    }

    public static function scripts(): array
    {
        return array_values(self::$scripts);
    }

    public static function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        $content = self::capture($view, $data);
        echo self::capture($layout, $data + ['content' => $content]);
    }

    public static function renderError(int $code): void
    {
        $titles = [
            403 => ['Accès refusé', "Vous n'avez pas l'autorisation d'accéder à cette page."],
            404 => ['Page introuvable', "La page demandée n'existe pas ou a été déplacée."],
            405 => ['Méthode non autorisée', "Cette action n'est pas autorisée sur cette page."],
            419 => ['Session expirée', 'Le formulaire a expiré ou est invalide. Retournez en arrière, rechargez la page et réessayez.'],
            429 => ['Trop de tentatives', 'Veuillez patienter quelques minutes avant de réessayer.'],
            500 => ['Erreur du serveur', "Une erreur est survenue. L'équipe technique a été prévenue. Réessayez plus tard."],
        ];
        [$title, $message] = $titles[$code] ?? $titles[500];
        if (!headers_sent()) {
            http_response_code($code);
        }
        try {
            self::render('pages/error', ['code' => $code, 'title' => $title, 'message' => $message, 'pageTitle' => $title, 'current' => '']);
        } catch (\Throwable) {
            echo '<h1>' . e($title) . '</h1><p>' . e($message) . '</p>';
        }
    }

    private static function capture(string $view, array $data): string
    {
        if (!preg_match('#^[a-z0-9_/-]+$#', $view)) {
            throw new \InvalidArgumentException('Nom de vue invalide.');
        }
        $file = APP_PATH . '/Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Vue introuvable : $view");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
