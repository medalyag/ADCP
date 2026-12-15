<?php page_script('js/page-contact.js'); ?>
<section class="contact-hero">
    <div class="container">
        <h1><?= e(t('Devenir partenaire de l\'ADCP')) ?></h1>
        <p><?= e(t('Institutions, ONG, entreprises, collectivités : proposez-nous une collaboration pour le développement et la consolidation de la paix au Mali.')) ?></p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <?php if ($ok = flash('success')): ?>
        <div class="success-message" role="status" style="display: flex;">
            <i class="fas fa-check-circle"></i>
            <div><h3 style="margin-bottom: 5px; color: #2D3436;"><?= e($ok) ?></h3></div>
        </div>
        <?php endif; ?>

        <div class="contact-form-container" style="max-width: 820px; margin: 0 auto;">
            <div class="form-header">
                <h2><?= e(t('Votre proposition')) ?></h2>
                <p><?= e(t('Décrivez votre organisation et la collaboration envisagée. Notre équipe étudie chaque offre et vous répond.')) ?></p>
            </div>

            <form id="partnershipForm" action="<?= e(url('/partenariat')) ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="hp-field" aria-hidden="true">
                    <label><?= e(t('Ne pas remplir')) ?> <input type="text" name="company_site" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="organization" class="form-label"><?= e(t('Organisation')) ?> <span class="required">*</span></label>
                        <input type="text" id="organization" name="organization" class="form-control <?= isset($errors['organization']) ? 'error' : '' ?>" required maxlength="160" value="<?= old('organization') ?>" autocomplete="organization">
                        <div class="error-message"><?= e($errors['organization'] ?? '') ?></div>
                    </div>
                    <div class="form-group">
                        <label for="contact_name" class="form-label"><?= e(t('Personne à contacter')) ?> <span class="required">*</span></label>
                        <input type="text" id="contact_name" name="contact_name" class="form-control <?= isset($errors['contact_name']) ? 'error' : '' ?>" required maxlength="120" value="<?= old('contact_name') ?>" autocomplete="name">
                        <div class="error-message"><?= e($errors['contact_name'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label"><?= e(t('Email')) ?> <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" required maxlength="190" value="<?= old('email') ?>" autocomplete="email">
                        <div class="error-message"><?= e($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="form-group">
                        <label for="phone" class="form-label"><?= e(t('Téléphone (optionnel)')) ?></label>
                        <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'error' : '' ?>" maxlength="25" value="<?= old('phone') ?>" autocomplete="tel">
                        <div class="error-message"><?= e($errors['phone'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="type" class="form-label"><?= e(t('Type de partenariat')) ?> <span class="required">*</span></label>
                        <select id="type" name="type" class="form-control <?= isset($errors['type']) ? 'error' : '' ?>" required>
                            <option value="" disabled <?= old('type') === '' ? 'selected' : '' ?>><?= e(t('Sélectionnez')) ?></option>
                            <?php foreach (App\Models\Taxonomy::PARTNER_TYPES as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= old('type') === $k ? 'selected' : '' ?>><?= e(t($label)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="error-message"><?= e($errors['type'] ?? '') ?></div>
                    </div>
                    <div class="form-group">
                        <label for="website" class="form-label"><?= e(t('Site web (optionnel)')) ?></label>
                        <input type="url" id="website" name="website" class="form-control <?= isset($errors['website']) ? 'error' : '' ?>" maxlength="255" placeholder="https://" value="<?= old('website') ?>">
                        <div class="error-message"><?= e($errors['website'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="proposal" class="form-label"><?= e(t('Votre proposition')) ?> <span class="required">*</span></label>
                    <textarea id="proposal" name="proposal" class="form-control <?= isset($errors['proposal']) ? 'error' : '' ?>" required minlength="30" maxlength="5000" rows="7" placeholder="<?= e(t('Présentez votre organisation et ce que vous proposez (financement, expertise, terrain, logistique...)')) ?>"><?= old('proposal') ?></textarea>
                    <div class="error-message"><?= e($errors['proposal'] ?? '') ?></div>
                </div>

                <div class="form-group consent">
                    <label>
                        <input type="checkbox" name="consent" value="1" required <?= old('consent') === '1' ? 'checked' : '' ?>>
                        <?= e(t('J\'accepte que l\'ADCP conserve ces informations pour étudier ma proposition et me recontacter.')) ?>
                    </label>
                    <div class="error-message"><?= e($errors['consent'] ?? '') ?></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-handshake"></i> <?= e(t('Envoyer ma proposition')) ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
