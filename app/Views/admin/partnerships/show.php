<?php use App\Models\Taxonomy; ?>
<div class="page-head"><h1><?= e($o['organization']) ?></h1><a href="<?= e(url('/admin/partenariats')) ?>">← Retour</a></div>
<div class="card">
    <dl class="meta">
        <dt>Contact</dt><dd><?= e($o['contact_name']) ?></dd>
        <dt>Email</dt><dd><a href="mailto:<?= e($o['email']) ?>"><?= e($o['email']) ?></a></dd>
        <?php if ($o['phone']): ?><dt>Téléphone</dt><dd><?= e($o['phone']) ?></dd><?php endif; ?>
        <?php if ($o['website']): ?><dt>Site web</dt><dd><?= e($o['website']) ?> <small class="muted">(copiez l'adresse, lien non cliquable par sécurité)</small></dd><?php endif; ?>
        <dt>Type</dt><dd><?= e(Taxonomy::PARTNER_TYPES[$o['type']] ?? $o['type']) ?></dd>
        <dt>Reçue le</dt><dd><?= e(fr_date($o['created_at'], true)) ?></dd>
    </dl>
    <h2>Proposition</h2>
    <div class="body-text"><?= text_to_html($o['proposal']) ?></div>
</div>
<form method="post" action="<?= e(url('/admin/partenariats/' . (int) $o['id'])) ?>" class="card form">
    <?= csrf_field() ?>
    <h2>Suivi</h2>
    <div class="field">
        <label for="status">Statut</label>
        <select id="status" name="status">
            <?php foreach (Taxonomy::PARTNER_STATUS as $k => $l): ?>
            <option value="<?= e($k) ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="admin_note">Note interne (jamais visible du public)</label>
        <textarea id="admin_note" name="admin_note" rows="4"><?= e($o['admin_note']) ?></textarea>
        <?php if (isset($errors['admin_note'])): ?><p class="field-err"><?= e($errors['admin_note']) ?></p><?php endif; ?>
    </div>
    <div class="form-actions"><button class="btn" type="submit">Enregistrer</button></div>
</form>
<form method="post" action="<?= e(url('/admin/partenariats/' . (int) $o['id'] . '/supprimer')) ?>" data-confirm="Supprimer définitivement cette offre ?">
    <?= csrf_field() ?><button class="link-btn danger">Supprimer cette offre</button>
</form>
