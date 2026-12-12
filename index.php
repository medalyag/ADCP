<?php
declare(strict_types=1);

/**
 * Point d'entree unique du site ADCP.
 * Toutes les URLs passent par ici (voir .htaccess).
 */
require __DIR__ . '/app/bootstrap.php';

$router = new App\Core\Router();
require APP_PATH . '/routes.php';

$request = App\Core\Request::capture();
App\Core\Analytics::register($request); // statistiques anonymes, voir app/Core/Analytics.php
$router->dispatch($request);
