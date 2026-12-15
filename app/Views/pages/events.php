<?php
$card = static function (array $ev): void { ?>
    <article class="event-card">
        <div class="event-date">
            <span class="day"><?= e(date('d', strtotime($ev['starts_at']))) ?></span>
            <span class="month"><?= e(fr_month_short($ev['starts_at'])) ?></span>
        </div>
        <div class="event-body">
            <h3><a href="<?= e(url('/evenements/' . $ev['slug'])) ?>"><?= e(tr($ev, 'title')) ?></a></h3>
            <p><?= e(tr($ev, 'summary')) ?></p>
            <span class="event-place">
                <i class="far fa-clock"></i> <?= e(fr_date($ev['starts_at'], true)) ?>
                <?php if ($ev['location']): ?> &nbsp; <i class="fas fa-map-marker-alt"></i> <?= e(tr($ev, 'location')) ?><?php endif; ?>
            </span>
        </div>
    </article>
<?php };
?>
<section class="news-hero">
    <div class="container">
        <h1><?= e(t('Événements de l\'ADCP')) ?></h1>
        <p><?= e(t('Ateliers, forums, formations et rencontres : retrouvez les activités à venir et passées de l\'association.')) ?></p>
    </div>
</section>
<section class="section">
    <div class="container">
        <h2 class="section-title"><?= e(t('À venir')) ?></h2>
        <?php if ($upcoming === []): ?>
            <p class="empty-state"><?= e(t('Aucun événement programmé pour le moment.')) ?></p>
        <?php else: ?>
            <div class="events-grid"><?php foreach ($upcoming as $ev) { $card($ev); } ?></div>
        <?php endif; ?>

        <?php if ($past !== []): ?>
            <h2 class="section-title" style="margin-top: 3rem;"><?= e(t('Événements passés')) ?></h2>
            <div class="events-grid"><?php foreach ($past as $ev) { $card($ev); } ?></div>
        <?php endif; ?>
    </div>
</section>
