<?php
use App\Models\Taxonomy;
$d = Taxonomy::DOMAINS[$project['domain']] ?? null;
?>
<section class="actions-hero">
    <div class="container">
        <?php if ($d): ?><span class="featured-badge"><?= e(t($d['label'])) ?></span><?php endif; ?>
        <h1><?= e(tr($project, 'title')) ?></h1>
        <p class="detail-meta">
            <span><i class="fas fa-flag"></i> <?= e(t(Taxonomy::PROJECT_STATUS[$project['status']] ?? '')) ?></span>
            <?php if ($project['period_label']): ?><span><i class="far fa-calendar"></i> <?= e(tr($project, 'period_label')) ?></span><?php endif; ?>
            <?php if ($project['location']): ?><span><i class="fas fa-map-marker-alt"></i> <?= e(tr($project, 'location')) ?></span><?php endif; ?>
            <?php if ($project['extra_label']): ?><span><i class="fas fa-users"></i> <?= e(tr($project, 'extra_label')) ?></span><?php endif; ?>
        </p>
    </div>
</section>
<section class="section">
    <div class="container detail-container">
        <?php if ($project['image']): ?>
            <img class="detail-image" src="<?= e(upload_url($project['image'])) ?>" alt="<?= e(tr($project, 'title')) ?>">
        <?php endif; ?>
        <p class="detail-lead"><?= e(tr($project, 'summary')) ?></p>
        <?php if (tr($project, 'description') !== ''): ?><div class="detail-body"><?= content_html(tr($project, 'description')) ?></div><?php endif; ?>
        <?php $indicators = \App\Models\Indicator::forProject((int) $project['id']); if ($indicators): ?>
        <h2>Résultats suivis</h2>
        <div class="indicators">
        <?php foreach ($indicators as $i): $pct = \App\Models\Indicator::progress($i); $u = $i['unit'] ? ' ' . $i['unit'] : ''; ?>
            <div class="indicator">
                <div class="indicator-head"><strong><?= e($i['label']) ?></strong><span><?= e(rtrim(rtrim((string) $i['current'], '0'), '.')) ?> / <?= e(rtrim(rtrim((string) $i['target'], '0'), '.')) ?><?= e($u) ?></span></div>
                <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $pct ?>" aria-label="<?= e($i['label']) ?>"><span style="width: <?= $pct ?>%"></span></div>
                <?php if ($i['source']): ?><small class="muted">Source : <?= e($i['source']) ?></small><?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php $gallery = \App\Models\Gallery::for('projets', (int) $project['id']); require APP_PATH . '/Views/partials/gallery.php'; ?>
        <p><a href="<?= e(url('/actions')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Tous nos projets</a></p>
    </div>
</section>
