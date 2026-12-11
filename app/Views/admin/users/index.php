<div class="page-head"><h1>Utilisateurs</h1><a class="btn" href="<?= e(url('/admin/utilisateurs/nouveau')) ?>"><i class="fas fa-plus"></i> Ajouter</a></div>
<div class="table-wrap"><table>
<thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>État</th><th>Dernière connexion</th><th></th></tr></thead>
<tbody>
<?php foreach ($rows as $u): ?>
<tr>
    <td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
    <td><?= $u['role'] === 'admin' ? 'Administrateur' : 'Éditeur' ?></td>
    <td><?= $u['active'] ? '<span class="tag ok">Actif</span>' : '<span class="tag">Désactivé</span>' ?></td>
    <td><?= $u['last_login'] ? e(fr_date($u['last_login'], true)) : '—' ?></td>
    <td class="actions"><a href="<?= e(url('/admin/utilisateurs/' . (int) $u['id'] . '/modifier')) ?>">Modifier</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
