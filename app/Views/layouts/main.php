<?php
/** @var string $content */
$pageTitle ??= 'ADCP';
$current = current_path();
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | ADCP ONG</title>
    <meta name="description" content="ADCP - Association pour le Développement et la Consolidation de la Paix, ONG malienne basée à Sébougou (région de Ségou).">
    <link rel="icon" href="<?= e(url('photo.jpg')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/theme.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/about.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/actions.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/news.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/contact.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <nav class="navbar" aria-label="Navigation principale">
        <div class="container nav-container">
            <a href="<?= e(url('/')) ?>" class="logo">
                <img src="<?= e(url('photo.jpg')) ?>" alt="" width="46" height="46">
                <strong class="logo-short">ADCP</strong>
                <span class="logo-highlight">Association pour le Développement et la Consolidation de la Paix</span>
            </a>

            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Ouvrir le menu" aria-controls="navMenu">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= e(url('/')) ?>" class="nav-link <?= is_active('/', $current) ?>">Accueil</a></li>
                <li><a href="<?= e(url('/a-propos')) ?>" class="nav-link <?= is_active('/a-propos', $current) ?>">Qui sommes-nous ?</a></li>
                <li><a href="<?= e(url('/actions')) ?>" class="nav-link <?= is_active('/actions', $current) ?>">Nos Actions</a></li>
                <li><a href="<?= e(url('/actualites')) ?>" class="nav-link <?= is_active('/actualites', $current) ?>">Actualités</a></li>
                <li><a href="<?= e(url('/evenements')) ?>" class="nav-link <?= is_active('/evenements', $current) ?>">Événements</a></li>
                <li><a href="<?= e(url('/documents')) ?>" class="nav-link <?= is_active('/documents', $current) ?>">Documents</a></li>
                <li><a href="<?= e(url('/contact')) ?>" class="nav-link <?= is_active('/contact', $current) ?>">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main id="contenu">
<?= $content ?>
    </main>

<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
<?php $wa = preg_replace('/\D/', '', \App\Models\Setting::get('whatsapp_number')); if (preg_match('/^\d{8,15}$/', $wa)): ?>
    <a class="whatsapp-float" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" aria-label="Nous écrire sur WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
<?php endif; ?>
    <script src="<?= e(asset('js/main.js')) ?>"></script>
<?php foreach (App\Core\View::scripts() as $script): ?>
    <script src="<?= e(asset($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
