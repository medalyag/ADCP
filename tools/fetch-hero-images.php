<?php
/**
 * Telecharge UNE fois les photos de bandeau (celles de l'ancien site, Unsplash, usage libre)
 * dans assets/img/hero/, pour que le site n'en depende plus. A lancer sur VOTRE ordinateur :
 *
 *   php tools/fetch-hero-images.php
 *
 * Puis envoyez le dossier assets/img/hero/ sur le serveur. Ligne de commande uniquement.
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Forbidden'); }

$photos = [
    'home'    => ['photo-1488521787991-ed7bbaae773c', 2070],
    'about'   => ['photo-1529156069898-49953e39b3ac', 1932],
    'actions' => ['photo-1544367567-0f2fcb009e0b', 1920],
    'news'    => ['photo-1450101499163-c8848c66ca85', 1920],
    'contact' => ['photo-1551836026-d5c2c5af78e4', 2070],
];
$dir = dirname(__DIR__) . '/assets/img/hero';
if (!is_dir($dir) && !mkdir($dir, 0755, true)) { fwrite(STDERR, "Impossible de creer $dir\n"); exit(1); }

$ctx = stream_context_create(['http' => ['timeout' => 30, 'user_agent' => 'ADCP-site/1.0']]);
$fail = 0;
foreach ($photos as $name => [$id, $w]) {
    $data = @file_get_contents("https://images.unsplash.com/$id?auto=format&fit=crop&q=75&w=$w", false, $ctx);
    // Verification : c'est bien une image JPEG (signature FF D8 FF) et pas une page d'erreur
    if ($data === false || strlen($data) < 10000 || substr($data, 0, 3) !== "\xFF\xD8\xFF") {
        fwrite(STDERR, "ECHEC  $name\n");
        $fail++;
        continue;
    }
    file_put_contents("$dir/$name.jpg", $data);
    printf("OK     %s (%d Ko)\n", $name, intdiv(strlen($data), 1024));
}
exit($fail === 0 ? 0 : 1);
