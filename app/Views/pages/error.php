<section class="section">
    <div class="container text-center" style="padding: 4rem 0;">
        <h1 style="font-size: 4rem; margin-bottom: .5rem;"><?= (int) $code ?></h1>
        <h2><?= e(t($title)) ?></h2>
        <p style="max-width: 560px; margin: 1rem auto 2rem;"><?= e(t($message)) ?></p>
        <a href="<?= e(url('/')) ?>" class="btn btn-primary"><i class="fas fa-home"></i> <?= e(t('Retour à l\'accueil')) ?></a>
    </div>
</section>
