<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    /** Redirection interne uniquement : impossible de rediriger vers un autre site (open redirect). */
    public static function redirect(string $path, int $status = 303): never
    {
        $path = '/' . ltrim($path, '/');
        if (str_contains($path, '//') || preg_match('/[\r\n\\\\]/', $path)) {
            $path = '/';
        }
        header('Location: ' . url($path), true, $status);
        exit;
    }
}
