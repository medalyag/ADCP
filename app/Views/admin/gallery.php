<?php $base = '/admin/' . $type . '/' . (int) $owner['id'] . '/galerie'; ?>
<div class="page-head"><h1>Galerie : <?= e($owner['title']) ?></h1><a href="<?= e(url('/admin/' . $type)) ?>">← Retour</a></div>
<?php if ($errors): ?><div class="alert error" role="alert"><?php foreach ($errors as $m): ?><div><?= e($m) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="<?= e(url($base)) ?>" enctype="multipart/form-data" class="card form">
    <?= csrf_field() ?>
    <div class="field"><label for="image">Photo (JPG, PNG ou WebP, 3 Mo max)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required></div>
    <div class="field"><label for="caption">Légende (facultatif)</label><input id="caption" name="caption" type="text" maxlength="200"></div>
    <div class="form-actions"><button class="btn" type="submit"><i class="fas fa-upload"></i> Ajouter la photo</button></div>
</form>
<?php if ($images === []): ?><p class="muted">Aucune photo pour le moment.</p><?php else: ?>
<div class="admin-gallery">
<?php foreach ($images as $img): ?>
    <figure class="card">
        <img src="<?= e(upload_thumb_url($img['image'])) ?>" alt="<?= e($img['caption'] ?? '') ?>" loading="lazy">
        <figcaption><?= e($img['caption'] ?? '') ?></figcaption>
        <form method="post" action="<?= e(url($base . '/' . (int) $img['id'] . '/supprimer')) ?>" data-confirm="Supprimer cette photo ?">
            <?= csrf_field() ?><button type="submit" class="link-btn danger">Supprimer</button>
        </form>
    </figure>
<?php endforeach; ?>
</div>
<?php endif; ?>
