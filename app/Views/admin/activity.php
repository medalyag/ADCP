<div class="page-head">
    <h1>Journal d'activité</h1>
    <form method="get" action="<?= e(url('/admin/activite')) ?>" class="filters-form">
        <label class="sr-only" for="f-action">Filtrer</label>
        <select id="f-action" name="action" onchange="this.form.submit()">
            <option value="">Toutes les actions</option>
            <?php foreach ($actions as $a): ?><option value="<?= e($a) ?>" <?= $a === $filter ? 'selected' : '' ?>><?= e($labels[$a] ?? $a) ?></option><?php endforeach; ?>
        </select>
        <noscript><button class="btn" type="submit">Filtrer</button></noscript>
    </form>
</div>
<p class="muted">Les adresses IP ne sont jamais affichées ni conservées en clair. Surveillez surtout les « Code 2FA refusé » et les connexions à des heures inhabituelles.</p>
<div class="table-wrap"><table>
<thead><tr><th>Date</th><th>Personne</th><th>Action</th><th>Élément</th></tr></thead>
<tbody>
<?php foreach ($rows as $row): $warn = str_contains($row['action'], 'failed'); ?>
<tr><td><?= e(fr_date($row['created_at'], true)) ?></td>
    <td><?= $row['name'] !== null ? e($row['name']) : '<span class="muted">—</span>' ?></td>
    <td><span class="tag <?= $warn ? 'warn' : '' ?>"><?= e($labels[$row['action']] ?? $row['action']) ?></span></td>
    <td><?= e($row['entity']) ?><?= $row['entity_id'] ? ' #' . (int) $row['entity_id'] : '' ?></td></tr>
<?php endforeach; ?>
<?php if ($rows === []): ?><tr><td colspan="4" class="muted">Aucune activité enregistrée.</td></tr><?php endif; ?>
</tbody></table></div>
<?php if ($pages > 1): ?>
<nav class="pager" aria-label="Pages">
    <?php if ($page > 1): ?><a class="btn" href="<?= e(url('/admin/activite?page=' . ($page - 1) . ($filter !== '' ? '&action=' . urlencode($filter) : ''))) ?>">Précédent</a><?php endif; ?>
    <span class="muted">Page <?= (int) $page ?> / <?= (int) $pages ?></span>
    <?php if ($page < $pages): ?><a class="btn" href="<?= e(url('/admin/activite?page=' . ($page + 1) . ($filter !== '' ? '&action=' . urlencode($filter) : ''))) ?>">Suivant</a><?php endif; ?>
</nav>
<?php endif; ?>
