<div class="page-head"><h1>Mon compte</h1></div>
<form method="post" action="<?= e(url('/admin/compte/mot-de-passe')) ?>" class="card form" autocomplete="off">
    <?= csrf_field() ?>
    <h2>Changer mon mot de passe</h2>
    <div class="field"><label for="cp">Mot de passe actuel</label><input id="cp" name="current_password" type="password" required autocomplete="current-password"></div>
    <div class="field"><label for="p1">Nouveau mot de passe (12 caractères minimum, lettres et chiffres)</label><input id="p1" name="password" type="password" minlength="12" required autocomplete="new-password"></div>
    <div class="field"><label for="p2">Confirmer</label><input id="p2" name="password_confirm" type="password" minlength="12" required autocomplete="new-password">
        <?php if (isset($errors['password'])): ?><p class="field-err"><?= e($errors['password']) ?></p><?php endif; ?></div>
    <div class="form-actions"><button class="btn" type="submit">Modifier</button></div>
</form>
