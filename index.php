<?php
declare(strict_types=1);

/**
 * Point d'entree unique du site ADCP.
 * Toutes les URLs passent par ici (voir .htaccess).
 */
require __DIR__ . '/app/bootstrap.php';

$router = new App\Core\Router();
require APP_PATH . '/routes.php';

$router->dispatch(App\Core\Request::capture());
