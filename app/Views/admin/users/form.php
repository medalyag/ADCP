<?php use App\Models\Taxonomy; $isNew = $u === null; ?>
<div class="page-head"><h1><?= e($pageTitle) ?></h1><a href="<?= e(url('/admin/utilisateurs')) ?>">← Retour</a></div>
<form method="post" action="<?= e(url($isNew ? '/admin/utilisateurs' : '/admin/utilisateurs/' . (int) $u['id'])) ?>" class="card form" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Nom complet</label>
        <input id="name" name="name" type="text" maxlength="120" required value="<?= e(\App\Core\Session::peekOld('name', $u['name'] ?? '')) ?>">
        <?php if (isset($errors['name'])): ?><p class="field-err"><?= e($errors['name']) ?></p><?php endif; ?></div>
    <div class="field"><label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="190" required value="<?= e(\App\Core\Session::peekOld('email', $u['email'] ?? '')) ?>">
        <?php if (isset($errors['email'])): ?><p class="field-err"><?= e($errors['email']) ?></p><?php endif; ?></div>
    <div class="field"><label for="role">Rôle</label>
        <select id="role" name="role">
            <?php $cur = \App\Core\Session::peekOld('role', $u['role'] ?? 'editor');
            foreach (Taxonomy::ROLES as $k => $l): ?>
            <option value="<?= e($k) ?>" <?= $cur === $k ? 'selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['role'])): ?><p class="field-err"><?= e($errors['role']) ?></p><?php endif; ?></div>
    <?php if ($isNew): ?>
    <div class="field"><label for="password">Mot de passe (12 caractères minimum, lettres et chiffres)</label>
        <input id="password" name="password" type="password" minlength="12" required autocomplete="new-password"></div>
    <div class="field"><label for="password_confirm">Confirmer</label>
        <input id="password_confirm" name="password_confirm" type="password" minlength="12" required autocomplete="new-password">
        <?php if (isset($errors['password'])): ?><p class="field-err"><?= e($errors['password']) ?></p><?php endif; ?></div>
    <?php else: ?>
    <div class="field"><label class="check"><input type="checkbox" name="active" value="1" <?= $u['active'] ? 'checked' : '' ?>> Compte actif</label></div>
    <?php endif; ?>
    <div class="form-actions"><button class="btn" type="submit">Enregistrer</button></div>
</form>
<?php if (!$isNew): ?>
<form method="post" action="<?= e(url('/admin/utilisateurs/' . (int) $u['id'] . '/mot-de-passe')) ?>" class="card form" autocomplete="off">
    <?= csrf_field() ?>
    <h2>Réinitialiser le mot de passe</h2>
    <div class="field"><label for="np">Nouveau mot de passe</label><input id="np" name="password" type="password" minlength="12" required autocomplete="new-password"></div>
    <div class="field"><label for="np2">Confirmer</label><input id="np2" name="password_confirm" type="password" minlength="12" required autocomplete="new-password">
        <?php if (isset($errors['password'])): ?><p class="field-err"><?= e($errors['password']) ?></p><?php endif; ?></div>
    <div class="form-actions"><button class="btn" type="submit">Changer le mot de passe</button></div>
</form>
<section class="card form">
    <h2>Double authentification</h2>
    <?php if (!empty($u['totp_enabled'])): ?>
    <p><span class="badge ok">Activée</span> À retirer seulement si la personne a perdu son téléphone et ses codes de secours.</p>
    <form method="post" action="<?= e(url('/admin/utilisateurs/' . (int) $u['id'] . '/2fa-reinitialiser')) ?>" data-confirm="Retirer la double authentification de ce compte ?">
        <?= csrf_field() ?>
        <div class="form-actions"><button class="btn btn-danger" type="submit">Retirer la double authentification</button></div>
    </form>
    <?php else: ?>
    <p><span class="badge off">Désactivée</span> Chaque utilisateur l'active depuis la page « Mon compte ».</p>
    <?php endif; ?>
</section>
<?php endif; ?>
