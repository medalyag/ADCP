<section class="news-hero">
    <div class="container">
        <h1><?= e(tr($event, 'title')) ?></h1>
        <p class="detail-meta">
            <span><i class="far fa-calendar"></i> <?= e(fr_date($event['starts_at'], true)) ?><?= $event['ends_at'] ? ' → ' . e(fr_date($event['ends_at'], true)) : '' ?></span>
            <?php if ($event['location']): ?><span><i class="fas fa-map-marker-alt"></i> <?= e(tr($event, 'location')) ?></span><?php endif; ?>
        </p>
    </div>
</section>
<section class="section">
    <div class="container detail-container">
        <?php if ($event['image']): ?>
            <img class="detail-image" src="<?= e(upload_url($event['image'])) ?>" alt="<?= e(tr($event, 'title')) ?>">
        <?php endif; ?>
        <p class="detail-lead"><?= e(tr($event, 'summary')) ?></p>
        <?php if (tr($event, 'description') !== ''): ?><div class="detail-body"><?= content_html(tr($event, 'description')) ?></div><?php endif; ?>
        <?php $gallery = \App\Models\Gallery::for('evenements', (int) $event['id']); require APP_PATH . '/Views/partials/gallery.php'; ?>
        <p><a href="<?= e(url('/evenements')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Tous les événements</a></p>
    </div>
</section>
