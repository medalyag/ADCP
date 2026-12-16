<?php
use App\Core\Auth;
use App\Models\Message;
use App\Models\Partnership;

$me = Auth::user();
$current = current_path();
$isAdmin = Auth::hasRole('admin'); // messages et offres = donnees personnelles : reservees aux administrateurs
$unread = $isAdmin ? Message::unreadCount() : 0;
$newOffers = $isAdmin ? Partnership::newCount() : 0;
$nav = [
    ['/admin', 'Tableau de bord', 'fa-gauge', null],
    ['/admin/projets', 'Projets', 'fa-diagram-project', null],
    ['/admin/evenements', 'Événements', 'fa-calendar-days', null],
    ['/admin/actualites', 'Actualités', 'fa-newspaper', null],
    ['/admin/documents', 'Documents', 'fa-file-lines', null],
    ['/admin/equipe', 'Équipe', 'fa-people-group', null],
    ['/admin/statistiques', 'Statistiques', 'fa-chart-line', null],
];
if ($isAdmin) {
    $nav[] = ['/admin/messages', 'Messages', 'fa-envelope', $unread];
    $nav[] = ['/admin/partenariats', 'Offres de partenariat', 'fa-handshake', $newOffers];
    $nav[] = ['/admin/utilisateurs', 'Utilisateurs', 'fa-users-gear', null];
    $nav[] = ['/admin/parametres', 'Paramètres', 'fa-sliders', null];
    $nav[] = ['/admin/activite', 'Activité', 'fa-clock-rotate-left', null];
    $nav[] = ['/admin/sauvegarde', 'Sauvegarde', 'fa-database', null];
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle ?? 'Administration') ?> | Admin ADCP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/theme.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin">
<aside class="sidebar-admin">
    <a class="brand" href="<?= e(url('/admin')) ?>"><img src="<?= e(url('photo.jpg')) ?>" alt="" width="40" height="40"> ADCP Admin</a>
    <nav>
        <?php foreach ($nav as [$path, $label, $icon, $badge]): ?>
        <a href="<?= e(url($path)) ?>" class="<?= ($path === '/admin' ? $current === '/admin' : str_starts_with($current, $path)) ? 'active' : '' ?>">
            <i class="fas <?= e($icon) ?>"></i> <?= e($label) ?>
            <?php if ($badge): ?><span class="badge"><?= (int) $badge ?></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
        <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><i class="fas fa-up-right-from-square"></i> Voir le site</a>
        <a href="<?= e(url('/admin/compte')) ?>"><i class="fas fa-user-gear"></i> <?= e($me['name']) ?></a>
        <form method="post" action="<?= e(url('/admin/logout')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="link-btn"><i class="fas fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</aside>
<main class="admin-main">
    <?php if ($m = flash('success')): ?><div class="alert ok" role="status"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash('error')): ?><div class="alert err" role="alert"><?= e($m) ?></div><?php endif; ?>
    <?= $content ?>
</main>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
<script src="<?= e(asset('js/editor.js')) ?>" defer></script>
</body>
</html>
