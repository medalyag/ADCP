<h1>Tableau de bord</h1>
<div class="stats">
    <a class="stat" href="<?= e(url('/admin/projets')) ?>"><strong><?= (int) $stats['projects'] ?></strong> projets</a>
    <a class="stat" href="<?= e(url('/admin/evenements')) ?>"><strong><?= (int) $stats['events'] ?></strong> événements</a>
    <a class="stat" href="<?= e(url('/admin/actualites')) ?>"><strong><?= (int) $stats['articles'] ?></strong> actualités</a>
    <?php if ($isAdmin): ?>
    <a class="stat <?= $stats['unread'] ? 'hot' : '' ?>" href="<?= e(url('/admin/messages')) ?>"><strong><?= (int) $stats['unread'] ?></strong> messages non lus</a>
    <a class="stat <?= $stats['offers'] ? 'hot' : '' ?>" href="<?= e(url('/admin/partenariats')) ?>"><strong><?= (int) $stats['offers'] ?></strong> nouvelles offres</a>
    <?php endif; ?>
    <a class="stat" href="<?= e(url('/admin/statistiques')) ?>"><strong><?= (int) $traffic['today']['visits'] ?></strong> visites aujourd'hui <small><?= (int) $traffic['week']['visits'] ?> sur 7 jours</small></a>
</div>
<?php if ($isAdmin): ?>
<div class="two-col">
    <section class="card">
        <h2>Derniers messages</h2>
        <?php if ($messages === []): ?><p class="muted">Aucun message.</p><?php endif; ?>
        <ul class="plain">
            <?php foreach ($messages as $m): ?>
            <li><a href="<?= e(url('/admin/messages/' . (int) $m['id'])) ?>"><?= $m['is_read'] ? '' : '● ' ?><?= e($m['name']) ?></a>
                <span class="muted"><?= e(fr_date($m['created_at'])) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="card">
        <h2>Nouvelles offres de partenariat</h2>
        <?php if ($offers === []): ?><p class="muted">Aucune nouvelle offre.</p><?php endif; ?>
        <ul class="plain">
            <?php foreach ($offers as $o): ?>
            <li><a href="<?= e(url('/admin/partenariats/' . (int) $o['id'])) ?>"><?= e($o['organization']) ?></a>
                <span class="muted"><?= e(fr_date($o['created_at'])) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
<?php endif; ?>
