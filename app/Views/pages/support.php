<?php use App\Models\Setting;
$orange = Setting::get('support_orange'); $moov = Setting::get('support_moov'); $bank = Setting::get('support_bank');
$intro = Setting::get('support_intro'); $note = Setting::get('support_note'); $any = $orange !== '' || $moov !== '' || $bank !== ''; ?>
<section class="news-hero"><div class="container"><h1><?= e(t("Soutenir l'ADCP")) ?></h1><p><?= e(t('Votre soutien finance nos actions de paix et de développement au Mali.')) ?></p></div></section>
<section class="section"><div class="container detail-container">
<?php if ($intro !== ''): ?><div class="detail-body"><?= rich_text($intro) ?></div><?php endif; ?>
<?php if (!$any): ?>
    <p><?= e(t('Pour nous soutenir,')) ?> <a href="<?= e(url('/contact')) ?>"><?= e(t('contactez-nous')) ?></a> <?= e(t(': nous vous indiquerons comment faire.')) ?></p>
<?php else: ?>
    <div class="support-grid">
        <?php if ($orange !== ''): ?><div class="card"><h2><i class="fas fa-mobile-screen" aria-hidden="true"></i> <?= e(t('Orange Money')) ?></h2><p><?= e($orange) ?></p></div><?php endif; ?>
        <?php if ($moov !== ''): ?><div class="card"><h2><i class="fas fa-mobile-screen" aria-hidden="true"></i> <?= e(t('Moov Money')) ?></h2><p><?= e($moov) ?></p></div><?php endif; ?>
        <?php if ($bank !== ''): ?><div class="card"><h2><i class="fas fa-building-columns" aria-hidden="true"></i> <?= e(t('Virement bancaire')) ?></h2><?= text_to_html($bank) ?></div><?php endif; ?>
    </div>
<?php endif; ?>
<?php if ($note !== ''): ?><p><strong><?= e($note) ?></strong></p><?php endif; ?>
<p class="muted"><?= e(t('Aucun paiement n\'est effectué sur ce site. Avant tout don important, vérifiez ces coordonnées par téléphone ou via la page')) ?> <a href="<?= e(url('/contact')) ?>"><?= e(t('Contact')) ?></a>.</p>
</div></section>
