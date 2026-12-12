<?php
/**
 * Routeur pour le serveur PHP integre (TEST EN LOCAL UNIQUEMENT, jamais en production).
 * Il reproduit ce que fait le .htaccess sur Apache.
 *
 * Depuis le dossier du projet :
 *   php -S 127.0.0.1:8000 tools/dev-router.php
 */
$root = dirname(__DIR__);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Dossiers internes et fichiers caches : interdits
if (preg_match('#^/(app|config|database|storage|tests|tools|docs)(/|$)#', $path) || preg_match('#/\.#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// Extensions sensibles (meme liste que le .htaccess)
if (preg_match('/\.(sql|md|log|ini|dist|sh|bak|old|lock|json|yml|yaml|env|inc|example)$/i', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// Fichiers statiques reels (css, js, images) servis tels quels, sauf scripts PHP
$file = realpath($root . $path);
if ($path !== '/' && $file !== false && str_starts_with($file, $root) && is_file($file) && !preg_match('/\.(php|phtml|phar)$/i', $file)) {
    return false;
}

require $root . '/index.php';
