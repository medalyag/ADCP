<div class="page-head">
    <h1><?= e($c['title']) ?></h1>
    <a class="btn" href="<?= e(url('/admin/' . $c['key'] . '/nouveau')) ?>"><i class="fas fa-plus"></i> Ajouter</a>
</div>
<?php if ($rows === []): ?>
    <p class="muted card">Rien pour le moment. Cliquez sur « Ajouter ».</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr>
        <?php foreach ($c['columns'] as $label): ?><th><?= e(is_array($label) ? $label[0] : $label) ?></th><?php endforeach; ?>
        <th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
    <tr>
        <?php foreach ($c['columns'] as $field => $def): ?>
        <td><?php
            if ($field === 'is_published') {
                if (!$row[$field]) {
                    echo '<span class="tag">Brouillon</span>';
                } elseif (!empty($row['published_at']) && strtotime((string) $row['published_at']) > time()) {
                    echo '<span class="tag warn">Programmé</span>';
                } else {
                    echo '<span class="tag ok">Oui</span>';
                }
            } elseif (is_array($def) && $def[1] === 'datetime') {
                echo e(fr_date($row[$field], true));
            } elseif (is_array($def)) {
                $v = $def[1][$row[$field]] ?? $row[$field];
                echo e(is_array($v) ? $v[$def[2]] : $v);
            } else {
                echo e($row[$field]);
            }
        ?></td>
        <?php endforeach; ?>
        <td class="actions">
            <?php foreach ($c['extra_actions'] ?? [] as $suffix => $label): ?>
                <a href="<?= e(url('/admin/' . $c['key'] . '/' . (int) $row['id'] . '/' . $suffix)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a href="<?= e(url('/admin/' . $c['key'] . '/' . (int) $row['id'] . '/modifier')) ?>">Modifier</a>
            <form method="post" action="<?= e(url('/admin/' . $c['key'] . '/' . (int) $row['id'] . '/supprimer')) ?>" data-confirm="Supprimer définitivement « <?= e($row['title'] ?? $row['name'] ?? '') ?> » ?">
                <?= csrf_field() ?>
                <button type="submit" class="link-btn danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
