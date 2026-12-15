<?php /** @var array $docGroups  documents publiés groupés par catégorie */
use App\Models\Document; ?>
<?php if ($docGroups === []): ?>
    <p class="muted"><?= e(t("Aucun document n'est publié pour le moment.")) ?></p>
<?php else: ?>
<div class="docs-grid">
<?php foreach (Document::CATEGORIES as $key => $label): if (empty($docGroups[$key])) { continue; } ?>
    <div class="docs-group">
        <h3><?= e(t($label)) ?></h3>
        <ul class="doc-list">
        <?php foreach ($docGroups[$key] as $d): $fmt = strtoupper(\App\Core\DocumentUploader::TYPES[$d['mime']] ?? ''); ?>
            <li>
                <i class="fas <?= $fmt === 'PDF' ? 'fa-file-pdf' : ($fmt === 'XLSX' ? 'fa-file-excel' : 'fa-file-word') ?>" aria-hidden="true"></i>
                <div>
                    <strong><?= e(tr($d, 'title')) ?></strong><?= $d['year'] ? ' <span class="muted">(' . (int) $d['year'] . ')</span>' : '' ?>
                    <?php if (tr($d, 'description') !== ''): ?><br><small><?= e(tr($d, 'description')) ?></small><?php endif; ?>
                    <br><small class="muted"><?= e($fmt) ?> · <?= e(number_format((int) $d['size'] / 1024, 0, ',', ' ')) ?> Ko</small>
                </div>
                <a class="btn btn-outline" href="<?= e(url('/documents/' . (int) $d['id'] . '/telecharger')) ?>" rel="nofollow"><i class="fas fa-download" aria-hidden="true"></i> <?= e(t('Télécharger')) ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
