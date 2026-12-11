<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        Response::redirect($path);
    }

    /** Erreurs + anciennes saisies pour reafficher un formulaire. */
    protected function formState(): array
    {
        $state = ['errors' => Session::pullErrors()];
        return $state;
    }
}
