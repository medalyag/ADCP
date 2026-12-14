<?php use App\Models\Indicator; use App\Core\Session;
$base = '/admin/projets/' . (int) $project['id'] . '/indicateurs';
$fields = [['label', 'Indicateur', 'text', 200], ['unit', 'Unité', 'text', 30], ['baseline', 'Départ', 'text', 14], ['target', 'Cible', 'text', 14], ['current', 'Actuel', 'text', 14], ['source', 'Source de vérification', 'text', 150], ['sort_order', 'Ordre', 'text', 5]]; ?>
<div class="page-head"><h1>Indicateurs : <?= e($project['title']) ?></h1><a href="<?= e(url('/admin/projets')) ?>">← Projets</a></div>
<?php if ($errors): ?><div class="alert error" role="alert"><?php foreach ($errors as $m): ?><div><?= e($m) ?></div><?php endforeach; ?></div><?php endif; ?>
<p class="muted">Suivez les résultats du projet : valeur de départ, cible à atteindre et valeur actuelle. La barre de progression est publique sur la page du projet.</p>
<?php foreach ($rows as $row): ?>
<form method="post" action="<?= e(url($base . '/' . (int) $row['id'])) ?>" class="card form indicator-form">
    <?= csrf_field() ?>
    <strong><?= e($row['label']) ?> <span class="tag ok"><?= (int) Indicator::progress($row) ?> %</span></strong>
    <div class="grid-fields">
    <?php foreach ($fields as [$k, $l, , $max]): ?>
        <div class="field"><label for="<?= $k . (int) $row['id'] ?>"><?= e($l) ?></label>
        <input id="<?= $k . (int) $row['id'] ?>" name="<?= $k ?>" type="text" maxlength="<?= (int) $max ?>" value="<?= e($row[$k]) ?>"></div>
    <?php endforeach; ?>
    </div>
    <div class="form-actions"><button class="btn" type="submit">Enregistrer</button></div>
</form>
<form method="post" action="<?= e(url($base . '/' . (int) $row['id'] . '/supprimer')) ?>" data-confirm="Supprimer cet indicateur ?">
    <?= csrf_field() ?><button type="submit" class="link-btn danger">Supprimer l'indicateur ci-dessus</button>
</form>
<?php endforeach; ?>
<h2>Ajouter un indicateur</h2>
<form method="post" action="<?= e(url($base)) ?>" class="card form">
    <?= csrf_field() ?>
    <div class="grid-fields">
    <?php foreach ($fields as [$k, $l, , $max]): ?>
        <div class="field"><label for="new_<?= $k ?>"><?= e($l) ?></label>
        <input id="new_<?= $k ?>" name="<?= $k ?>" type="text" maxlength="<?= (int) $max ?>" value="<?= e(Session::peekOld($k, '')) ?>"<?= in_array($k, ['label', 'target'], true) ? ' required' : '' ?>></div>
    <?php endforeach; ?>
    </div>
    <small class="muted">Exemple : « Jeunes formés », unité « personnes », départ 0, cible 120, actuel 45.</small>
    <div class="form-actions"><button class="btn" type="submit"><i class="fas fa-plus"></i> Ajouter</button></div>
</form>
