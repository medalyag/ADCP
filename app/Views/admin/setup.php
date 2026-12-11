<h1>Création du premier administrateur</h1>
<p class="muted">Cette page disparaît dès qu'un compte existe. Le jeton se trouve dans <code>config/config.php</code>.</p>
<form method="post" action="<?= e(url('/admin/setup')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <label>Jeton d'installation <input type="password" name="setup_token" required autocomplete="off"></label>
    <?php if (isset($errors['setup_token'])): ?><p class="field-err"><?= e($errors['setup_token']) ?></p><?php endif; ?>
    <label>Nom complet <input type="text" name="name" required maxlength="120" value="<?= old('name') ?>"></label>
    <?php if (isset($errors['name'])): ?><p class="field-err"><?= e($errors['name']) ?></p><?php endif; ?>
    <label>Email <input type="email" name="email" required maxlength="190" value="<?= old('email') ?>"></label>
    <?php if (isset($errors['email'])): ?><p class="field-err"><?= e($errors['email']) ?></p><?php endif; ?>
    <label>Mot de passe (12 caractères minimum, lettres et chiffres) <input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
    <label>Confirmer le mot de passe <input type="password" name="password_confirm" required minlength="12" autocomplete="new-password"></label>
    <?php if (isset($errors['password'])): ?><p class="field-err"><?= e($errors['password']) ?></p><?php endif; ?>
    <button type="submit" class="btn">Créer le compte</button>
</form>
