<?php page_script("js/page-contact.js"); ?>
<!-- Hero Section Contact -->
    <section class="contact-hero">
        <div class="container">
            <h1>Contactez l'ADCP</h1>
            <p>Nous sommes à votre écoute pour répondre à vos questions sur nos projets de développement et de consolidation de la paix au Mali.</p>
        </div>
    </section>

    <!-- Section Contact Principale -->
    <section class="contact-section">
        <div class="container">
            <?php if ($ok = flash('success')): ?>
            <div class="success-message" id="successMessage" role="status" style="display: flex;">
                <i class="fas fa-check-circle"></i>
                <div>
                    <h3 style="margin-bottom: 5px; color: #2D3436;"><?= e($ok) ?></h3>
                </div>
            </div>
            <?php endif; ?>

            <div class="contact-grid">
                <!-- Informations de contact -->
                <div class="contact-info">
                    <!-- Adresse siège -->
                    <div class="contact-card">
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Siège social de l'ADCP</h3>
                                <p>Sébougou, Commune Rurale de Sébougou</p>
                                <p>Région de Ségou, Mali</p>
                                <p class="contact-note">📍 Siège principal de nos opérations</p>
                            </div>
                        </div>
                    </div>

                    <!-- Téléphones -->
                    <div class="contact-card">
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Téléphones</h3>
                                <p><strong>Président :</strong> (+223) 76 02 33 50</p>
                                <p><strong>Direction :</strong> (+223) 66 02 33 50</p>
                                <p>Lundi au vendredi, 8h-17h (GMT)</p>
                                <a href="tel:+22376023350" class="contact-link">
                                    <i class="fas fa-phone-alt"></i> Appeler maintenant
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Emails -->
                    <div class="contact-card">
                        <div class="contact-method">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Emails</h3>
                                <p><strong>Contact général :</strong><br>adcp@ong-adcp.org</p>
                                <p><strong>Direction :</strong> directionadcp@gmail.com</p>
                                <p>Réponse sous 48h</p>
                                <a href="mailto:directionadcp@gmail.com" class="contact-link">
                                    <i class="fas fa-paper-plane"></i> Envoyer un email
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Réseaux sociaux -->
                    <div class="contact-card">
                        <div class="social-contact">
                            <h4>Suivez nos actions</h4>
                            <p>Restez informés de nos activités de développement au Mali.</p>
                            <div class="social-contact-links">
                                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de contact -->
                <div class="contact-form-container">
                    <div class="form-header">
                        <h2>Envoyez-nous un message</h2>
                        <p>Pour toute question concernant nos projets, partenariats ou activités.</p>
                    </div>

                    <form id="contactForm" action="<?= e(url('/contact')) ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <!-- Champ piège anti-robot : invisible pour les humains -->
                        <div class="hp-field" aria-hidden="true">
                            <label>Ne pas remplir <input type="text" name="company_site" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Votre nom <span class="required">*</span></label>
                                <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'error' : '' ?>" required maxlength="120" placeholder="Votre nom complet" value="<?= old('name') ?>" autocomplete="name">
                                <div class="error-message" id="nameError"><?= e($errors['name'] ?? '') ?></div>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Votre email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" required maxlength="190" placeholder="votre@email.com" value="<?= old('email') ?>" autocomplete="email">
                                <div class="error-message" id="emailError"><?= e($errors['email'] ?? '') ?></div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone" class="form-label">Téléphone (optionnel)</label>
                                <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'error' : '' ?>" maxlength="25" placeholder="+223 ..." value="<?= old('phone') ?>" autocomplete="tel">
                                <div class="error-message" id="phoneError"><?= e($errors['phone'] ?? '') ?></div>
                            </div>
                            <div class="form-group">
                                <label for="subject" class="form-label">Sujet <span class="required">*</span></label>
                                <select id="subject" name="subject" class="form-control <?= isset($errors['subject']) ? 'error' : '' ?>" required>
                                    <option value="" disabled <?= old('subject') === '' ? 'selected' : '' ?>>Sélectionnez un sujet</option>
                                    <?php foreach (App\Models\Taxonomy::CONTACT_SUBJECTS as $k => $label): ?>
                                    <option value="<?= e($k) ?>" <?= old('subject') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="error-message" id="subjectError"><?= e($errors['subject'] ?? '') ?></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="region" class="form-label">Région concernée (optionnel)</label>
                            <select id="region" name="region" class="form-control">
                                <option value="" <?= old('region') === '' ? 'selected' : '' ?>>Sélectionnez une région</option>
                                <?php foreach (App\Models\Taxonomy::REGIONS as $k => $label): ?>
                                <option value="<?= e($k) ?>" <?= old('region') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message" class="form-label">Votre message <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-control <?= isset($errors['message']) ? 'error' : '' ?>" required minlength="10" maxlength="5000" placeholder="Décrivez votre demande, projet ou question..." rows="5"><?= old('message') ?></textarea>
                            <div class="error-message" id="messageError"><?= e($errors['message'] ?? '') ?></div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Envoyer le message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Partenariats -->
    <section class="partnership-section bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Devenir Partenaire de l'ADCP</h2>
                <p class="section-subtitle">Collaborons pour le développement du Mali</p>
            </div>
            
            <div class="partnership-grid">
                <div class="partnership-card">
                    <div class="partnership-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Partenariats Institutionnels</h3>
                    <p>Collectivités territoriales, établissements publics, services techniques de l'État.</p>
                </div>
                
                <div class="partnership-card">
                    <div class="partnership-icon">
                        <i class="fas fa-globe-africa"></i>
                    </div>
                    <h3>ONG Internationales</h3>
                    <p>Collaboration sur des projets de développement et de consolidation de la paix.</p>
                </div>
                
                <div class="partnership-card">
                    <div class="partnership-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Société Civile</h3>
                    <p>Associations locales, groupes communautaires, organisations de jeunesse.</p>
                </div>
            </div>
            
            <div class="text-center" style="margin-top: var(--space-xl);">
                <a href="<?= url('/partenariat') ?>" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Envoyer une proposition de partenariat
                </a>
            </div>
        </div>
    </section>

    <!-- Section FAQ -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Questions fréquentes</h2>
                <p class="section-subtitle">Informations sur notre fonctionnement et nos activités</p>
            </div>

            <div class="faq-container">
                <!-- FAQ Item 1 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Qu'est-ce que l'Accord-cadre N°0.0.2.1.8.5 ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>L'Accord-cadre est un document officiel signé avec le Gouvernement du Mali qui définit le cadre juridique de notre coopération. Il précise nos engagements réciproques et nos domaines d'intervention dans les 15 régions du Mali.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Comment soumettre un projet à l'ADCP ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Vous pouvez soumettre une proposition de projet via notre formulaire de contact en sélectionnant "Projet de développement" comme sujet. Notre équipe d'évaluation étudiera la faisabilité et l'adéquation avec nos domaines d'intervention définis dans l'Accord-cadre.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Comment fonctionne notre transparence financière ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Conformément à l'article 5 de notre Accord-cadre, nous transmettons annuellement un rapport d'activités et un rapport financier à la Direction Générale de l'Administration du Territoire (DGAT). Ces rapports sont adoptés statutairement et suivent un canevas type accepté par les parties.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Quels sont les domaines d'intervention de l'ADCP ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nos domaines d'intervention sont définis à l'article 3 de l'Accord-cadre et comprennent : gouvernance du secteur de la sécurité, formation professionnelle, environnement, décentralisation, paix et réconciliation, hydraulique, développement local des femmes, santé, éducation, cohésion sociale, promotion des droits de la personne, lutte contre les VBG et promotion d'activités génératrices de revenus.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Comment collaborer avec les collectivités territoriales ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nous travaillons en étroite collaboration avec les collectivités territoriales via des Protocoles d'Entente qui précisent nos engagements dans la mise en œuvre de programmes de développement régional, local ou communal. Ces protocoles sont cosignés avec les autorités locales concernées.</p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Quels sont nos engagements en matière de recrutement ?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Conformément à l'article 7 de notre Accord-cadre, nous nous engageons à recruter de manière préférentielle du personnel national dans le cadre de la mise en œuvre de nos programmes. Nous appliquons également strictement la législation du travail et des lois sociales en vigueur au Mali.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section CTA Contact Urgent -->
    <section class="urgent-contact">
        <div class="container">
            <div class="urgent-contact-content">
                <div class="urgent-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="urgent-text">
                    <h3>Contact urgent - Sécurité terrain</h3>
                    <p>Pour les questions urgentes concernant la sécurité de nos équipes sur le terrain ou les situations d'urgence dans nos zones d'intervention.</p>
                </div>
                <a href="tel:+22376023350" class="btn btn-primary btn-lg">
                    <i class="fas fa-phone"></i> Appeler le Président
                </a>
            </div>
        </div>
    </section>

