<div class="page-head"><h1>Message de <?= e($m['name']) ?></h1><a href="<?= e(url('/admin/messages')) ?>">← Retour</a></div>
<div class="card">
    <dl class="meta">
        <dt>Email</dt><dd><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></dd>
        <?php if ($m['phone']): ?><dt>Téléphone</dt><dd><?= e($m['phone']) ?></dd><?php endif; ?>
        <dt>Sujet</dt><dd><?= e(App\Models\Taxonomy::CONTACT_SUBJECTS[$m['subject']] ?? $m['subject']) ?></dd>
        <?php if ($m['region']): ?><dt>Région</dt><dd><?= e(App\Models\Taxonomy::REGIONS[$m['region']] ?? $m['region']) ?></dd><?php endif; ?>
        <dt>Reçu le</dt><dd><?= e(fr_date($m['created_at'], true)) ?></dd>
    </dl>
    <div class="body-text"><?= text_to_html($m['message']) ?></div>
</div>
<form method="post" action="<?= e(url('/admin/messages/' . (int) $m['id'] . '/suivi')) ?>" class="card form">
    <?= csrf_field() ?>
    <h2>Suivi interne</h2>
    <div class="field"><label for="status">Statut</label>
        <select id="status" name="status"><?php foreach (App\Models\Taxonomy::MESSAGE_STATUS as $k => $l): ?>
            <option value="<?= e($k) ?>" <?= $m['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="admin_note">Note (visible seulement par l'équipe)</label>
        <textarea id="admin_note" name="admin_note" rows="3" maxlength="2000"><?= e($m['admin_note'] ?? '') ?></textarea></div>
    <div class="form-actions"><button class="btn" type="submit">Enregistrer</button></div>
</form>
