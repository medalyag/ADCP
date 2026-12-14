<?php use App\Models\Document; ?>
<div class="page-head"><h1>Documents</h1>
    <a class="btn" href="<?= e(url('/admin/documents/nouveau')) ?>"><i class="fas fa-plus"></i> Ajouter</a></div>
<?php if ($rows === []): ?>
    <p class="muted card">Aucun document. Ajoutez vos rapports annuels, statuts, reçus de transparence…</p>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr><th>Titre</th><th>Catégorie</th><th>Année</th><th>Taille</th><th>Publié</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= e($row['title']) ?></td>
        <td><?= e(Document::CATEGORIES[$row['category']] ?? $row['category']) ?></td>
        <td><?= e($row['year']) ?></td>
        <td><?= e(number_format((int) $row['size'] / 1024, 0, ',', ' ')) ?> Ko</td>
        <td><?= $row['is_published'] ? '<span class="tag ok">Oui</span>' : '<span class="tag">Masqué</span>' ?></td>
        <td class="actions">
            <a href="<?= e(url('/admin/documents/' . (int) $row['id'] . '/modifier')) ?>">Modifier</a>
            <form method="post" action="<?= e(url('/admin/documents/' . (int) $row['id'] . '/supprimer')) ?>" data-confirm="Supprimer définitivement « <?= e($row['title']) ?> » ?">
                <?= csrf_field() ?><button type="submit" class="link-btn danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
