<?php use App\Core\Session; use App\Models\Document;
$action = $row ? '/admin/documents/' . (int) $row['id'] : '/admin/documents';
$v = fn(string $k) => Session::peekOld($k, $values[$k] ?? ''); ?>
<div class="page-head"><h1><?= e($pageTitle) ?></h1><a href="<?= e(url('/admin/documents')) ?>">← Retour</a></div>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" class="card form">
    <?= csrf_field() ?>
    <div class="field"><label for="title">Titre</label>
        <input id="title" name="title" type="text" maxlength="200" required value="<?= e($v('title')) ?>">
        <?php if (isset($errors['title'])): ?><p class="field-err"><?= e($errors['title']) ?></p><?php endif; ?></div>
    <div class="field"><label for="description">Description (facultatif)</label>
        <input id="description" name="description" type="text" maxlength="400" value="<?= e($v('description')) ?>">
        <?php if (isset($errors['description'])): ?><p class="field-err"><?= e($errors['description']) ?></p><?php endif; ?></div>
    <div class="field"><label for="category">Catégorie</label>
        <select id="category" name="category">
            <?php $cur = (string) $v('category'); foreach (Document::CATEGORIES as $k => $l): ?>
            <option value="<?= e($k) ?>" <?= $cur === $k ? 'selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category'])): ?><p class="field-err"><?= e($errors['category']) ?></p><?php endif; ?></div>
    <div class="field"><label for="year">Année</label>
        <input id="year" name="year" type="text" inputmode="numeric" maxlength="4" value="<?= e($v('year')) ?>">
        <?php if (isset($errors['year'])): ?><p class="field-err"><?= e($errors['year']) ?></p><?php endif; ?></div>
    <h2 class="form-section">Version anglaise (facultative)</h2>
    <div class="field"><label for="title_en">Title (English)</label>
        <input id="title_en" name="title_en" type="text" maxlength="200" value="<?= e($v('title_en')) ?>"></div>
    <div class="field"><label for="description_en">Description (English)</label>
        <input id="description_en" name="description_en" type="text" maxlength="400" value="<?= e($v('description_en')) ?>"></div>
    <div class="field <?= isset($errors['document']) ? 'has-err' : '' ?>"><label for="document">Fichier (PDF, Word .docx ou Excel .xlsx, 8 Mo max)</label>
        <?php if ($row): ?><small class="muted">Fichier actuel : <?= e($row['original_name']) ?>. Laissez vide pour le conserver.</small><?php endif; ?>
        <input id="document" name="document" type="file" accept=".pdf,.docx,.xlsx">
        <?php if (isset($errors['document'])): ?><p class="field-err"><?= e($errors['document']) ?></p><?php endif; ?></div>
    <div class="field"><label class="check"><input type="checkbox" name="is_published" value="1" <?= (string) $v('is_published') === '1' ? 'checked' : '' ?>> Publié sur le site</label>
        <small class="muted">Les documents publiés sont téléchargeables par tout le monde : n'y mettez rien de confidentiel.</small></div>
    <div class="form-actions"><button class="btn" type="submit"><i class="fas fa-floppy-disk"></i> Enregistrer</button></div>
</form>
