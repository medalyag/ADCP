<?php $action = $row ? '/admin/' . $c['key'] . '/' . (int) $row['id'] : '/admin/' . $c['key']; ?>
<div class="page-head">
    <h1><?= e($pageTitle) ?></h1>
    <a href="<?= e(url('/admin/' . $c['key'])) ?>">← Retour à la liste</a>
</div>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" class="card form">
    <?= csrf_field() ?>
    <?php foreach ($c['fields'] as $name => $f):
        $val = \App\Core\Session::peekOld($name, $values[$name] ?? '');
        $err = $errors[$name] ?? null;
        $type = $f['type']; ?>
    <?php if (!empty($f['section'])): ?><h2 class="form-section"><?= e($f['section']) ?></h2><?php endif; ?>
    <div class="field <?= $err ? 'has-err' : '' ?>">
        <?php if ($type === 'checkbox'): ?>
            <label class="check"><input type="checkbox" name="<?= e($name) ?>" value="1" <?= (string) $val === '1' ? 'checked' : '' ?>> <?= e($f['label']) ?></label>
        <?php else: ?>
            <label for="f_<?= e($name) ?>"><?= e($f['label']) ?></label>
            <?php if ($type === 'textarea'): ?>
                <textarea id="f_<?= e($name) ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 5) ?>"><?= e($val) ?></textarea>
            <?php elseif ($type === 'select'): ?>
                <select id="f_<?= e($name) ?>" name="<?= e($name) ?>">
                    <?php foreach ($f['options'] as $k => $label): ?>
                    <option value="<?= e($k) ?>" <?= (string) $val === (string) $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php elseif ($type === 'richtext'): ?>
                <textarea id="f_<?= e($name) ?>" name="<?= e($name) ?>" rows="12" data-richtext data-upload="<?= e(url('/admin/editeur/image')) ?>"><?= e(editor_html((string) \App\Core\Session::peekOld($name, $values[$name] ?? ''))) ?></textarea>
            <?php elseif ($type === 'datetime'): ?>
                <input type="datetime-local" id="f_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>">
            <?php elseif ($type === 'number'): ?>
                <input type="number" id="f_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" min="<?= (int) ($f['min'] ?? 1) ?>" max="<?= (int) ($f['max'] ?? 120) ?>">
            <?php elseif ($type === 'image'): ?>
                <?php if ($row && $row['image']): ?>
                    <img class="thumb" src="<?= e(upload_url($row['image'])) ?>" alt="Image actuelle">
                    <label class="check"><input type="checkbox" name="remove_image" value="1"> Supprimer l'image actuelle</label>
                <?php endif; ?>
                <input type="file" id="f_<?= e($name) ?>" name="image" accept="image/jpeg,image/png,image/webp">
            <?php else: ?>
                <input type="text" id="f_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>">
            <?php endif; ?>
        <?php endif; ?>
        <?php if (!empty($f['help'])): ?><small class="muted"><?= e($f['help']) ?></small><?php endif; ?>
        <?php if ($err): ?><p class="field-err"><?= e($err) ?></p><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <div class="form-actions">
        <button type="submit" class="btn"><i class="fas fa-floppy-disk"></i> Enregistrer</button>
        <?php if (in_array($c['key'], ['projets', 'evenements', 'actualites'], true)): ?>
        <label class="preview-lang">Aperçu en
            <select name="preview_lang"><option value="fr">Français</option><option value="en">English</option></select>
        </label>
        <button type="submit" class="btn btn-outline" formaction="<?= e(url('/admin/apercu/' . $c['key'] . ($row ? '/' . (int) $row['id'] : ''))) ?>" formtarget="_blank"><i class="fas fa-eye"></i> Aperçu avant publication</button>
        <?php endif; ?>
    </div>
</form>
