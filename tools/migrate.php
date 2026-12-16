<?php
/**
 * Applique les migrations de database/migrations/ avec les identifiants de config/config.php.
 * Chaque migration n'est executee qu'une seule fois (suivi dans la table schema_migrations).
 *
 *   php tools/migrate.php
 *
 * Ligne de commande uniquement.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

$root = dirname(__DIR__);
$cfg = require $root . '/config/config.php';
$db = $cfg['db'] ?? null;
if (!is_array($db)) {
    fwrite(STDERR, "Section 'db' introuvable dans config/config.php\n");
    exit(1);
}

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=%s', $db['host'], $db['name'], $db['charset'] ?? 'utf8mb4'),
        $db['user'],
        $db['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    fwrite(STDERR, "Connexion impossible : " . $e->getMessage() . "\n");
    fwrite(STDERR, "Verifiez host, name, user et password dans config/config.php.\n");
    exit(1);
}

$pdo->exec('CREATE TABLE IF NOT EXISTS schema_migrations (name VARCHAR(190) PRIMARY KEY, applied_at DATETIME NOT NULL) ENGINE=InnoDB');

$has = static function (string $table, ?string $column = null) use ($pdo): bool {
    if ($column === null) {
        $q = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
        $q->execute([$table]);
    } else {
        $q = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
        $q->execute([$table, $column]);
    }
    return (int) $q->fetchColumn() > 0;
};

$files = glob($root . '/database/migrations/*.sql') ?: [];
sort($files);
foreach ($files as $file) {
    $name = basename($file);
    $done = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE name = ?');
    $done->execute([$name]);
    if ($done->fetchColumn()) {
        echo "deja appliquee : $name\n";
        continue;
    }
    // Base deja a jour (installee avec le nouveau schema.sql) : on marque sans rejouer
    $already = match (true) {
        str_starts_with($name, '001_') => $has('users', 'totp_enabled'),
        str_starts_with($name, '002_') => $has('page_views'),
        str_starts_with($name, '003_') => $has('team_members'),
        str_starts_with($name, '004_') => $has('messages', 'admin_note'),
        str_starts_with($name, '005_') => $has('projects', 'title_en'),
        str_starts_with($name, '006_') => $has('users', 'session_epoch'),
        default => false,
    };
    if (!$already) {
        $pdo->exec((string) file_get_contents($file));
        echo "appliquee      : $name\n";
    } else {
        echo "deja en place  : $name\n";
    }
    $pdo->prepare('INSERT INTO schema_migrations (name, applied_at) VALUES (?, NOW())')->execute([$name]);
}
echo "Termine.\n";
