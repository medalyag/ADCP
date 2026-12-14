<section class="news-hero"><div class="container"><h1><?= e(t('Documents')) ?></h1><p><?= e(t('Rapports, documents juridiques et transparence : téléchargez nos documents officiels.')) ?></p></div></section>
<section class="section"><div class="container detail-container">
<?php if ($grouped === []): ?>
    <p class="muted"><?= e(t("Aucun document n'est publié pour le moment.")) ?></p>
<?php endif; ?>
<?php foreach ($categories as $key => $label): if (empty($grouped[$key])) { continue; } ?>
    <h2><?= e($label) ?></h2>
    <ul class="doc-list">
    <?php foreach ($grouped[$key] as $d): ?>
        <li>
            <i class="fas fa-file-lines" aria-hidden="true"></i>
            <div><strong><?= e($d['title']) ?></strong><?= $d['year'] ? ' <span class="muted">(' . (int) $d['year'] . ')</span>' : '' ?>
            <?php if ($d['description']): ?><br><small><?= e($d['description']) ?></small><?php endif; ?></div>
            <a class="btn btn-outline" href="<?= e(url('/documents/' . (int) $d['id'] . '/telecharger')) ?>" rel="nofollow"><i class="fas fa-download"></i> <?= e(t('Télécharger')) ?> <small>(<?= e(strtoupper(\App\Core\DocumentUploader::TYPES[$d['mime']] ?? '')) ?>, <?= e(number_format((int) $d['size'] / 1024, 0, ',', ' ')) ?> Ko)</small></a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endforeach; ?>
</div></section>
