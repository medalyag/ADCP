<?php use App\Models\Taxonomy; ?>
<div class="page-head"><h1>Offres de partenariat</h1></div>
<p class="filters">
    <a href="<?= e(url('/admin/partenariats')) ?>" class="<?= $status === null ? 'active' : '' ?>">Toutes</a>
    <?php foreach (Taxonomy::PARTNER_STATUS as $k => $l): ?>
    <a href="<?= e(url('/admin/partenariats?statut=' . $k)) ?>" class="<?= $status === $k ? 'active' : '' ?>"><?= e($l) ?></a>
    <?php endforeach; ?>
</p>
<?php if ($rows === []): ?><p class="muted card">Aucune offre.</p><?php else: ?>
<div class="table-wrap"><table>
<thead><tr><th>Organisation</th><th>Type</th><th>Statut</th><th>Reçue le</th></tr></thead>
<tbody>
<?php foreach ($rows as $o): ?>
<tr class="<?= $o['status'] === 'new' ? 'unread' : '' ?>">
    <td><a href="<?= e(url('/admin/partenariats/' . (int) $o['id'])) ?>"><?= e($o['organization']) ?></a><br><small class="muted"><?= e($o['contact_name']) ?></small></td>
    <td><?= e(Taxonomy::PARTNER_TYPES[$o['type']] ?? $o['type']) ?></td>
    <td><span class="tag <?= $o['status'] === 'accepted' ? 'ok' : '' ?>"><?= e(Taxonomy::PARTNER_STATUS[$o['status']] ?? $o['status']) ?></span></td>
    <td><?= e(fr_date($o['created_at'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
