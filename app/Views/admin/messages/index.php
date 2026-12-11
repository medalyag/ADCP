<div class="page-head"><h1>Messages de contact</h1></div>
<?php if ($rows === []): ?><p class="muted card">Aucun message reçu.</p><?php else: ?>
<div class="table-wrap"><table>
<thead><tr><th>De</th><th>Sujet</th><th>Reçu le</th><th></th></tr></thead>
<tbody>
<?php foreach ($rows as $m): ?>
<tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
    <td><a href="<?= e(url('/admin/messages/' . (int) $m['id'])) ?>"><?= e($m['name']) ?></a><br><small class="muted"><?= e($m['email']) ?></small></td>
    <td><?= e(App\Models\Taxonomy::CONTACT_SUBJECTS[$m['subject']] ?? $m['subject']) ?></td>
    <td><?= e(fr_date($m['created_at'], true)) ?></td>
    <td class="actions">
        <form method="post" action="<?= e(url('/admin/messages/' . (int) $m['id'] . '/lu')) ?>"><?= csrf_field() ?><button class="link-btn"><?= $m['is_read'] ? 'Marquer non lu' : 'Marquer lu' ?></button></form>
        <form method="post" action="<?= e(url('/admin/messages/' . (int) $m['id'] . '/supprimer')) ?>" data-confirm="Supprimer ce message ?"><?= csrf_field() ?><button class="link-btn danger">Supprimer</button></form>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
