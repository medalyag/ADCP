<?php
use App\Models\Taxonomy;
$c = Taxonomy::ARTICLE_CATEGORIES[$article['category']] ?? null;
?>
<section class="news-hero">
    <div class="container">
        <?php if ($c): ?><span class="featured-badge"><?= e(t($c['label'])) ?></span><?php endif; ?>
        <h1><?= e(tr($article, 'title')) ?></h1>
        <p class="detail-meta">
            <span><i class="far fa-calendar"></i> <?= e(fr_date($article['published_at'])) ?></span>
            <?php if ($article['location']): ?><span><i class="fas fa-map-marker-alt"></i> <?= e(tr($article, 'location')) ?></span><?php endif; ?>
            <?php if ($article['author']): ?><span><i class="fas fa-user"></i> <?= e($article['author']) ?></span><?php endif; ?>
            <span><i class="far fa-clock"></i> <?= (int) $article['read_minutes'] ?> min de lecture</span>
        </p>
    </div>
</section>
<section class="section">
    <div class="container detail-container">
        <?php if ($article['image']): ?>
            <img class="detail-image" src="<?= e(upload_url($article['image'])) ?>" alt="<?= e(tr($article, 'title')) ?>">
        <?php endif; ?>
        <p class="detail-lead"><?= e(tr($article, 'excerpt')) ?></p>
        <div class="detail-body"><?= content_html(tr($article, 'body')) ?></div>
        <p><a href="<?= e(url('/actualites')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Toutes les actualités</a></p>
    </div>
</section>
