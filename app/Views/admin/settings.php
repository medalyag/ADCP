<div class="page-head"><h1>Paramètres du site</h1></div>
<form method="post" action="<?= e(url('/admin/parametres')) ?>" class="card form">
    <?= csrf_field() ?>
    <?php foreach ($schema as $key => [$label, $type, $max, $help]):
        $val = \App\Core\Session::peekOld($key, $values[$key] ?? ($schema[$key][4] ?? '')); ?>
    <div class="field <?= isset($errors[$key]) ? 'has-err' : '' ?>">
        <label for="s_<?= e($key) ?>"><?= e($label) ?></label>
        <?php if ($type === 'textarea'): ?>
            <textarea id="s_<?= e($key) ?>" name="<?= e($key) ?>" rows="4" maxlength="<?= (int) $max ?>"><?= e($val) ?></textarea>
        <?php else: ?>
            <input id="s_<?= e($key) ?>" name="<?= e($key) ?>" type="text" value="<?= e($val) ?>" maxlength="<?= (int) $max ?>"<?= $type !== 'text' ? ' inputmode="numeric"' : '' ?>>
        <?php endif; ?>
        <?php if ($help !== ''): ?><small class="muted"><?= e($help) ?></small><?php endif; ?>
        <?php if (isset($errors[$key])): ?><p class="field-err"><?= e($errors[$key]) ?></p><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <div class="form-actions"><button class="btn" type="submit"><i class="fas fa-floppy-disk"></i> Enregistrer</button></div>
</form>
