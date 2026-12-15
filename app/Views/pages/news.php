<?php
use App\Models\Taxonomy;

/** @var array $result */
$items = $result['items'];
$featured = null;
if ($result['page'] === 1 && $category === null && $q === '' && $items !== [] && (int) $items[0]['is_featured'] === 1) {
    $featured = array_shift($items);
}
$query = static fn(array $extra): string => url('/actualites') . ($extra !== [] ? '?' . http_build_query($extra) : '');
?>
<!-- Hero Section -->
<section class="news-hero">
    <div class="container">
        <h1><?= e(t('Actualités de l\'ADCP')) ?></h1>
        <p><?= e(t('Suivez nos actions de développement et de consolidation de la paix au Mali. Retrouvez nos dernières activités, rapports et témoignages du terrain.')) ?></p>
    </div>
</section>

<!-- Navigation des catégories -->
<section class="news-categories">
    <div class="container categories-container">
        <h3><?= e(t('Filtrer par catégorie :')) ?></h3>
        <div class="categories-buttons">
            <a href="<?= e($query([])) ?>" class="category-filter <?= $category === null ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> <?= e(t('Toutes les actualités')) ?>
            </a>
            <?php foreach (Taxonomy::ARTICLE_CATEGORIES as $key => $c): ?>
            <a href="<?= e($query(['categorie' => $key])) ?>" class="category-filter <?= $category === $key ? 'active' : '' ?>">
                <i class="fas <?= e($c['icon']) ?>"></i> <?= e(t($c['label'])) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="news-section">
    <div class="container sidebar-container">
        <div class="main-content">
            <?php if ($q !== ''): ?>
                <p class="search-summary"><?= (int) $result['total'] ?> <?= e(t('résultat(s) pour «')) ?> <?= e($q) ?> »</p>
            <?php endif; ?>

            <?php if ($featured): $fc = Taxonomy::ARTICLE_CATEGORIES[$featured['category']] ?? null; ?>
            <div class="featured-article fade-in">
                <div class="featured-content">
                    <div class="featured-image">
                        <img src="<?= e(upload_url($featured['image'])) ?>" alt="<?= e(tr($featured, 'title')) ?>">
                    </div>
                    <div class="featured-text">
                        <span class="featured-badge"><?= e(t($fc['label'] ?? 'À la une')) ?></span>
                        <h2 class="featured-title"><a href="<?= e(url('/actualites/' . $featured['slug'])) ?>"><?= e(tr($featured, 'title')) ?></a></h2>
                        <p class="featured-excerpt"><?= e(tr($featured, 'excerpt')) ?></p>
                        <div class="featured-meta">
                            <div class="meta-item"><i class="far fa-calendar"></i><span><?= e(fr_date($featured['published_at'])) ?></span></div>
                            <div class="meta-item"><i class="far fa-clock"></i><span><?= (int) $featured['read_minutes'] ?> <?= e(t('min de lecture')) ?></span></div>
                            <?php if ($featured['location']): ?><div class="meta-item"><i class="fas fa-map-marker-alt"></i><span><?= e(tr($featured, 'location')) ?></span></div><?php endif; ?>
                        </div>
                        <a href="<?= e(url('/actualites/' . $featured['slug'])) ?>" class="btn btn-primary"><?= e(t('Lire l\'article')) ?> <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($items === [] && !$featured): ?>
                <p class="empty-state"><?= e(t('Aucune actualité ne correspond à votre recherche.')) ?></p>
            <?php endif; ?>

            <div class="articles-grid">
                <?php foreach ($items as $a): $c = Taxonomy::ARTICLE_CATEGORIES[$a['category']] ?? null; ?>
                <article class="article-card" data-category="<?= e($a['category']) ?>">
                    <div class="article-image-container">
                        <img src="<?= e(upload_url($a['image'])) ?>" alt="<?= e(tr($a, 'title')) ?>" class="article-image" loading="lazy">
                        <div class="article-date">
                            <span class="day"><?= e(date('d', strtotime($a['published_at']))) ?></span>
                            <span class="month"><?= e(fr_month_short($a['published_at'])) ?></span>
                        </div>
                        <?php if ($c): ?><span class="article-category <?= e($a['category']) ?>"><?= e(t($c['label'])) ?></span><?php endif; ?>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title"><a href="<?= e(url('/actualites/' . $a['slug'])) ?>"><?= e(tr($a, 'title')) ?></a></h3>
                        <p class="article-excerpt"><?= e(tr($a, 'excerpt')) ?></p>
                        <div class="article-meta">
                            <?php if ($a['location']): ?><div class="meta-item"><i class="fas fa-map-marker-alt"></i><span><?= e(tr($a, 'location')) ?></span></div><?php endif; ?>
                            <?php if ($a['author']): ?><div class="meta-item"><i class="fas fa-user"></i><span><?= e($a['author']) ?></span></div><?php endif; ?>
                        </div>
                        <div class="article-actions">
                            <span class="read-time"><i class="far fa-clock"></i> <?= (int) $a['read_minutes'] ?> <?= e(t('min')) ?></span>
                            <a href="<?= e(url('/actualites/' . $a['slug'])) ?>" class="btn-read-more"><?= e(t('Lire la suite')) ?> <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <?php if ($result['pages'] > 1):
                $base = array_filter(['categorie' => $category, 'q' => $q !== '' ? $q : null]); ?>
            <nav class="news-pagination" aria-label="<?= e(t('Pagination')) ?>">
                <?php if ($result['page'] > 1): ?>
                    <a class="page-btn" href="<?= e($query($base + ['page' => $result['page'] - 1])) ?>" aria-label="<?= e(t('Page précédente')) ?>"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                    <a class="page-btn <?= $i === $result['page'] ? 'active' : '' ?>" href="<?= e($query($base + ['page' => $i])) ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($result['page'] < $result['pages']): ?>
                    <a class="page-btn" href="<?= e($query($base + ['page' => $result['page'] + 1])) ?>" aria-label="<?= e(t('Page suivante')) ?>"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        </div>

        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3 class="widget-title"><?= e(t('Rechercher')) ?></h3>
                <form class="search-form" method="get" action="<?= e(url('/actualites')) ?>">
                    <input type="text" name="q" class="search-input" placeholder="<?= e(t('Mot-clé, sujet...')) ?>" value="<?= e($q) ?>" maxlength="80" aria-label="<?= e(t('Rechercher une actualité')) ?>">
                    <button type="submit" class="search-button" aria-label="<?= e(t('Rechercher')) ?>"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="sidebar-widget">
                <h3 class="widget-title"><?= e(t('Catégories')) ?></h3>
                <ul class="categories-list">
                    <?php foreach (Taxonomy::ARTICLE_CATEGORIES as $key => $c): ?>
                    <li>
                        <a href="<?= e($query(['categorie' => $key])) ?>">
                            <span><?= e(t($c['label'])) ?></span>
                            <span class="category-count"><?= (int) ($counts[$key] ?? 0) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="cta-section">
    <div class="container text-center">
        <h2><?= e(t('Une question sur nos actions ?')) ?></h2>
        <p><?= e(t('Contactez-nous pour en savoir plus sur nos projets de développement et de consolidation de la paix au Mali.')) ?></p>
        <a href="<?= e(url('/contact')) ?>" class="btn btn-primary btn-lg"><i class="fas fa-envelope"></i> <?= e(t('Nous contacter')) ?></a>
    </div>
</section>
