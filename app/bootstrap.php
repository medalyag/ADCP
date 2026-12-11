<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Autoload PSR-4 minimal : App\Core\Router => app/Core/Router.php
spl_autoload_register(static function (string $class): void {
    if (strncmp($class, 'App\\', 4) !== 0) {
        return;
    }
    $file = APP_PATH . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/Core/helpers.php';

use App\Core\Config;
use App\Core\Security;
use App\Core\Session;

mb_internal_encoding('UTF-8');
date_default_timezone_set('Africa/Bamako');

// --- Configuration ---------------------------------------------------------
$configFile = ROOT_PATH . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Site non configure : copiez config/config.example.php vers config/config.php.');
}
Config::load(require $configFile);

// --- Gestion des erreurs : jamais d'details techniques au visiteur ----------
$isDev = Config::get('env') === 'development';
error_reporting(E_ALL);
ini_set('display_errors', $isDev ? '1' : '0');
ini_set('display_startup_errors', $isDev ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');

set_exception_handler(static function (Throwable $e) use ($isDev): void {
    error_log(sprintf('[%s] %s in %s:%d', get_class($e), $e->getMessage(), $e->getFile(), $e->getLine()));
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($isDev) {
        echo '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
        return;
    }
    App\Core\View::renderError(500);
});

set_error_handler(static function (int $no, string $str, string $file, int $line): bool {
    if (!(error_reporting() & $no)) {
        return false;
    }
    // Avertissements de compatibilite PHP : on journalise sans casser la page
    if (in_array($no, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_USER_NOTICE], true)) {
        error_log(sprintf('PHP[%d] %s in %s:%d', $no, $str, $file, $line));
        return true;
    }
    throw new ErrorException($str, 0, $no, $file, $line);
});

// --- HTTPS, en-tetes de securite, session ----------------------------------
Security::enforceHttps();
Security::sendHeaders();
Session::start();
