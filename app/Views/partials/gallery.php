<?php if (!empty($gallery)): ?>
<h2>Galerie photo</h2>
<div class="gallery">
<?php foreach ($gallery as $g): ?>
    <figure>
        <a href="<?= e(upload_url($g['image'])) ?>" target="_blank" rel="noopener"><img src="<?= e(upload_thumb_url($g['image'])) ?>" alt="<?= e($g['caption'] ?: 'Photo') ?>" loading="lazy"></a>
        <?php if ($g['caption']): ?><figcaption><?= e($g['caption']) ?></figcaption><?php endif; ?>
    </figure>
<?php endforeach; ?>
</div>
<?php endif; ?>
