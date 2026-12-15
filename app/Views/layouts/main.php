<?php
/** @var string $content */
$pageTitle ??= 'ADCP';
$current = current_path();
?><!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::code()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(t($pageTitle)) ?> | ADCP ONG</title>
    <meta name="description" content="<?= e($metaDescription ?? t("ADCP - Association pour le Développement et la Consolidation de la Paix, ONG malienne basée à Sébougou (région de Ségou).")) ?>">
<?php
    $site = rtrim((string) \App\Core\Config::get('site_url', ''), '/');
    $ogDesc = $metaDescription ?? t("ADCP - Association pour le Développement et la Consolidation de la Paix, ONG malienne basée à Sébougou (région de Ségou).");
    $ogImage = $ogImage ?? $site . url('photo.jpg');
    $pathNow = \App\Core\Request::currentPath();
    $isAdminish = str_starts_with($pathNow, '/__');
?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ADCP ONG">
    <meta property="og:locale" content="<?= \App\Core\Lang::isEn() ? 'en_US' : 'fr_FR' ?>">
    <meta property="og:title" content="<?= e(t($pageTitle)) ?> | ADCP ONG">
    <meta property="og:description" content="<?= e($ogDesc) ?>">
<?php if ($site !== '' && !$isAdminish): ?>
    <meta property="og:url" content="<?= e($site . url($pathNow)) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="alternate" hreflang="fr" href="<?= e($site . \App\Core\Lang::frUrl($pathNow)) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($site . \App\Core\Lang::enUrl($pathNow)) ?>">
<?php endif; ?>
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
    <a class="skip-link" href="#contenu"><?= e(t('Aller au contenu')) ?></a>
    <nav class="navbar" aria-label="<?= e(t('Navigation principale')) ?>">
        <div class="container nav-container">
            <a href="<?= e(url('/')) ?>" class="logo">
                <img src="<?= e(url('photo.jpg')) ?>" alt="" width="46" height="46">
                <strong class="logo-short">ADCP</strong>
                <span class="logo-highlight"><?= e(t('Association pour le Développement et la Consolidation de la Paix')) ?></span>
            </a>

            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Ouvrir le menu" aria-controls="navMenu">
                <span class="burger" aria-hidden="true"></span>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= e(url('/')) ?>" class="nav-link <?= is_active('/', $current) ?>"><?= e(t('Accueil')) ?></a></li>
                <li><a href="<?= e(url('/a-propos')) ?>" class="nav-link <?= is_active('/a-propos', $current) ?>"><?= e(t('Qui sommes-nous ?')) ?></a></li>
                <li><a href="<?= e(url('/actions')) ?>" class="nav-link <?= is_active('/actions', $current) ?>"><?= e(t('Nos Actions')) ?></a></li>
                <li><a href="<?= e(url('/actualites')) ?>" class="nav-link <?= is_active('/actualites', $current) ?>"><?= e(t('Actualités')) ?></a></li>
                <li><a href="<?= e(url('/evenements')) ?>" class="nav-link <?= is_active('/evenements', $current) ?>"><?= e(t('Événements')) ?></a></li>
                <li><a href="<?= e(url('/contact')) ?>" class="nav-link <?= is_active('/contact', $current) ?>"><?= e(t('Contact')) ?></a></li>
                <li class="nav-cta"><a class="btn btn-primary" href="<?= e(url('/soutenir')) ?>"><?= e(t('Soutenir')) ?></a></li>
                <li class="lang-switch" aria-label="<?= e(t('Langue')) ?>"><?php $en = \App\Core\Lang::isEn(); $pn = \App\Core\Request::currentPath(); ?>
                    <a href="<?= e(\App\Core\Lang::frUrl($pn)) ?>" lang="fr" hreflang="fr" <?= !$en ? 'aria-current="true"' : '' ?>>FR</a>
                    <a href="<?= e(\App\Core\Lang::enUrl($pn)) ?>" lang="en" hreflang="en" <?= $en ? 'aria-current="true"' : '' ?>>EN</a></li>
            </ul>
        </div>
    </nav>

    <?php if (!empty($preview)): ?><div class="preview-banner" role="status">Aperçu réservé à l'équipe : ce contenu n'est peut-être pas encore publié.</div><?php endif; ?>
    <?php if (\App\Core\Lang::isEn() && \App\Core\Lang::hasFallback()): ?><p class="lang-note" lang="en"><?= e(t('Cette page est disponible en français.')) ?></p><?php endif; ?>
    <main id="contenu">
<?= $content ?>
    </main>

<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
<?php $wa = preg_replace('/\D/', '', \App\Models\Setting::get('whatsapp_number')); if (preg_match('/^\d{8,15}$/', $wa)): ?>
    <a class="whatsapp-float" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(t('Nous écrire sur WhatsApp')) ?>"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
<?php endif; ?>
    <script src="<?= e(asset('js/main.js')) ?>"></script>
<?php foreach (App\Core\View::scripts() as $script): ?>
    <script src="<?= e(asset($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
