<h1>Administration ADCP</h1>
<?php if ($error): ?><div class="alert err" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= e(url('/admin/login')) ?>" autocomplete="on">
    <?= csrf_field() ?>
    <label>Email <input type="email" name="email" required maxlength="190" autocomplete="username" autofocus></label>
    <label>Mot de passe <input type="password" name="password" required maxlength="1024" autocomplete="current-password"></label>
    <button type="submit" class="btn">Se connecter</button>
</form>
