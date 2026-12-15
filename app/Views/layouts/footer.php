<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Colonne 1 : À propos -->
            <div class="footer-col">
                <h3 class="footer-title">
                    <img src="<?= e(url('photo.jpg')) ?>" alt="<?= e(t('Logo ADCP')) ?>" class="footer-logo">
                    A.D.C.P
                </h3>
                <p class="footer-description">
                    <?= e(t('Association pour le Développement et la Consolidation de la Paix')) ?>.
                    <?= e(t("ONG malienne signataire de l'Accord-cadre N°0.0.2.1.8.5 avec l'État du Mali.")) ?>
                </p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="<?= e(t('Facebook')) ?>">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="<?= e(t('Twitter')) ?>">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="<?= e(t('YouTube')) ?>">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="<?= e(t('Instagram')) ?>">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Colonne 2 : Liens rapides -->
            <div class="footer-col">
                <h4 class="footer-title"><?= e(t('Liens rapides')) ?></h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/')) ?>"><?= e(t('Accueil')) ?></a></li>
                    <li><a href="<?= e(url('/a-propos')) ?>"><?= e(t('À propos')) ?></a></li>
                    <li><a href="<?= e(url('/actions')) ?>"><?= e(t('Nos projets')) ?></a></li>
                    <li><a href="<?= e(url('/partenariat')) ?>"><?= e(t('Devenir partenaire')) ?></a></li>
                    <li><a href="<?= e(url('/a-propos')) ?>#documents"><?= e(t('Documents')) ?></a></li>
                    <li><a href="<?= e(url('/soutenir')) ?>"><?= e(t("Soutenir l'ADCP")) ?></a></li>
                    <li><a href="<?= e(url('/contact')) ?>"><?= e(t('Contact')) ?></a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Domaines d'action -->
            <div class="footer-col">
                <h4 class="footer-title"><?= e(t("Domaines d'action")) ?></h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/actions')) ?>#securite"><?= e(t('Sécurité & Paix')) ?></a></li>
                    <li><a href="<?= e(url('/actions')) ?>#developpement"><?= e(t('Développement Local')) ?></a></li>
                    <li><a href="<?= e(url('/actions')) ?>#femmes"><?= e(t('Autonomisation des Femmes')) ?></a></li>
                    <li><a href="<?= e(url('/actions')) ?>#hydraulique"><?= e(t('Hydraulique & Eau')) ?></a></li>
                    <li><a href="<?= e(url('/actions')) ?>#education"><?= e(t('Éducation & Formation')) ?></a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Contact & Adresse -->
            <div class="footer-col">
                <h4 class="footer-title"><?= e(t('Contactez-nous')) ?></h4>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong><?= e(t('Siège social :')) ?></strong><br>
                            <?= e(t('Sébougou, Commune Rurale de Sébougou')) ?><br>
                            <?= e(t('Région de Ségou, Mali')) ?>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong><?= e(t('Téléphone :')) ?></strong><br>
                            (+223) 76 02 33 50<br>
                            (+223) 66 02 33 50
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong><?= e(t('Email :')) ?></strong><br>
                            <?= e(t('adcp@ong-adcp.org')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-copyright">
                <p>&copy; <?= date('Y') ?> <?= e(t('Association pour le Développement et la Consolidation de la Paix')) ?> (A.D.C.P). <?= e(t('Tous droits réservés.')) ?></p>
                <p class="legal-links"> 
                    <a href="<?= e(url('/partenariat')) ?>"><?= e(t('Devenir partenaire')) ?></a>
                </p>
            </div>
            <div class="footer-badges">
                <div class="badge">
                    <i class="fas fa-handshake"></i>
                    <span><?= e(t('Accord-cadre N°0.0.2.1.8.5')) ?></span>
                </div>
                <div class="badge">
                    <i class="fas fa-award"></i>
                    <span><?= e(t('ONG à but non lucratif')) ?></span>
                </div>
            </div>
        </div>
    </div>
</footer>
