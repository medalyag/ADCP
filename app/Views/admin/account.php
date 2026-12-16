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

<section class="card form" aria-labelledby="tfa-title">
    <h2 id="tfa-title">Double authentification</h2>
    <?php if (isset($errors['twofactor'])): ?><div class="alert err" role="alert"><?= e($errors['twofactor']) ?></div><?php endif; ?>

    <?php if (!empty($newCodes)): ?>
    <div class="alert warn" role="status">
        <strong>Codes de secours — notez-les maintenant.</strong> Ils ne seront plus jamais affichés. Chaque code ne sert qu'une fois, si vous perdez votre téléphone.
    </div>
    <ul class="codes">
        <?php foreach (explode(' ', $newCodes) as $c): ?><li><code><?= e($c) ?></code></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <?php if ($twoFactorOn): ?>
        <p><span class="badge ok">Activée</span> Il vous reste <strong><?= (int) $recoveryLeft ?></strong> code(s) de secours.</p>
        <form method="post" action="<?= e(url('/admin/compte/2fa/desactiver')) ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="field"><label for="tfa-pw">Mot de passe actuel (nécessaire pour désactiver)</label>
                <input id="tfa-pw" name="current_password" type="password" required autocomplete="current-password"></div>
            <div class="field"><label for="tfa-off-code">Code à 6 chiffres (ou code de secours)</label>
                <input id="tfa-off-code" name="code" type="text" maxlength="14" required autocomplete="one-time-code"></div>
            <div class="form-actions"><button class="btn btn-danger" type="submit">Désactiver la double authentification</button></div>
        </form>
    <?php elseif ($setupSecret !== null): ?>
        <ol class="steps">
            <li>Ouvrez une application d'authentification (Google Authenticator, Microsoft Authenticator, Aegis, FreeOTP…).</li>
            <li>Ajoutez un compte, choisissez « saisir une clé », puis entrez cette clé (type : basé sur l'heure) :
                <p class="secret-key"><code><?= e(\App\Core\Totp::pretty($setupSecret)) ?></code></p></li>
            <li>Saisissez ci-dessous le code à 6 chiffres affiché pour terminer.</li>
        </ol>
        <form method="post" action="<?= e(url('/admin/compte/2fa/activer')) ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="field"><label for="tfa-on-pw">Mot de passe actuel</label>
                <input id="tfa-on-pw" name="current_password" type="password" required autocomplete="current-password"></div>
            <div class="field"><label for="tfa-code">Code à 6 chiffres</label>
                <input id="tfa-code" name="code" type="text" inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7" required autocomplete="one-time-code"></div>
            <div class="form-actions"><button class="btn" type="submit">Activer</button></div>
        </form>
    <?php else: ?>
        <p><span class="badge off">Désactivée</span> Ajoutez une seconde protection : même si votre mot de passe est volé, personne ne pourra entrer sans votre téléphone.</p>
        <form method="post" action="<?= e(url('/admin/compte/2fa/preparer')) ?>">
            <?= csrf_field() ?>
            <div class="form-actions"><button class="btn" type="submit">Configurer la double authentification</button></div>
        </form>
    <?php endif; ?>
</section>
