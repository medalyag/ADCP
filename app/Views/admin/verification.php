<h1>Vérification en deux étapes</h1>
<p class="auth-help">Saisissez le code à 6 chiffres affiché par votre application d'authentification, ou l'un de vos codes de secours.</p>
<?php if ($error): ?><div class="alert err" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= e(url('/admin/verification')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <label>Code
        <input type="text" name="code" required maxlength="20" inputmode="text" autocomplete="one-time-code" autofocus pattern="[0-9A-Fa-f \-]{6,20}">
    </label>
    <button type="submit" class="btn">Valider</button>
</form>
<p class="auth-foot"><a href="<?= e(url('/admin/login')) ?>">Retour à la connexion</a></p>
