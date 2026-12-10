<?php
    $title = 'contact';
    require 'header.php'
?>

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
            <!-- Message de succès (caché par défaut) -->
            <div class="success-message" id="successMessage" style="display: none;">
                <i class="fas fa-check-circle"></i>
                <div>
                    <h3 style="margin-bottom: 5px; color: #2D3436;">Message envoyé avec succès !</h3>
                    <p>Nous vous répondrons dans les plus brefs délais.</p>
                </div>
            </div>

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

                    <!-- FORMSPREE FORM -->
                    <form id="contactForm" action="https://formspree.io/f/mqeeeglw" method="POST">
                        <!-- Champ caché pour le sujet de l'email -->
                        <input type="hidden" name="_subject" value="Nouveau message ADCP - Site web">
                        
                        <!-- Champ caché pour le CC (copie) -->
                        <input type="hidden" name="_cc" value="adcp@ong-adcp.org">
                        
                        <!-- Champ anti-spam (honeypot) -->
                        <input type="text" name="_gotcha" style="display:none">
                        
                        <!-- Champ pour la redirection après succès -->
                        <input type="hidden" name="_next" value="#success">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    Votre nom <span class="required">*</span>
                                </label>
                                <input type="text" id="name" name="name" class="form-control" required placeholder="Votre nom complet">
                                <div class="error-message" id="nameError"></div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    Votre email <span class="required">*</span>
                                </label>
                                <input type="email" id="email" name="email" class="form-control" required placeholder="votre@email.com">
                                <div class="error-message" id="emailError"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">
                                Téléphone (optionnel)
                            </label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Votre numéro de téléphone">
                        </div>

                        <div class="form-group">
                            <label for="subject" class="form-label">
                                Sujet <span class="required">*</span>
                            </label>
                            <select id="subject" name="subject" class="form-control" required>
                                <option value="" disabled selected>Sélectionnez un sujet</option>
                                <option value="information">Information sur l'ADCP</option>
                                <option value="partnership">Proposition de partenariat</option>
                                <option value="project">Projet de développement</option>
                                <option value="reporting">Suivi et évaluation</option>
                                <option value="volunteer">Volontariat / Stage</option>
                                <option value="press">Presse & Médias</option>
                                <option value="other">Autre</option>
                            </select>
                            <div class="error-message" id="subjectError"></div>
                        </div>

                        <div class="form-group">
                            <label for="region" class="form-label">
                                Région concernée (optionnel)
                            </label>
                            <select id="region" name="region" class="form-control">
                                <option value="" selected>Sélectionnez une région</option>
                                <option value="segou">Région de Ségou</option>
                                <option value="sebougou">Sébougou</option>
                                <option value="mopti">Région de Mopti</option>
                                <option value="bamako">District de Bamako</option>
                                <option value="kayes">Région de Kayes</option>
                                <option value="other">Autre région</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message" class="form-label">
                                Votre message <span class="required">*</span>
                            </label>
                            <textarea id="message" name="message" class="form-control" required placeholder="Décrivez votre demande, projet ou question..." rows="5"></textarea>
                            <div class="error-message" id="messageError"></div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane"></i> Envoyer le message
                            </button>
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
                <a href="mailto:partenariat@adcp-mali.org" class="btn btn-primary">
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

    <!-- Footer -->
  <footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Colonne 1 : À propos -->
            <div class="footer-col">
                <h3 class="footer-title">
                    <img src="assets/images/logo-adcp.png" alt="Logo ADCP" class="footer-logo">
                    A.D.C.P
                </h3>
                <p class="footer-description">
                    Association pour le Développement et la Consolidation de la Paix. 
                    ONG malienne signataire de l'Accord-cadre N°0.0.2.1.8.5 avec l'État du Mali.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Colonne 2 : Liens rapides -->
            <div class="footer-col">
                <h4 class="footer-title">Liens rapides</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="about.php">À propos</a></li>
                    <li><a href="actions.php">Nos projets</a></li>
                    <li><a href="zones.php">Zones d'intervention</a></li>
                    <li><a href="partenaires.php">Nos partenaires</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Domaines d'action -->
            <div class="footer-col">
                <h4 class="footer-title">Domaines d'action</h4>
                <ul class="footer-links">
                    <li><a href="actions.php#securite">Sécurité & Paix</a></li>
                    <li><a href="actions.php#developpement">Développement Local</a></li>
                    <li><a href="actions.php#femmes">Autonomisation des Femmes</a></li>
                    <li><a href="actions.php#hydraulique">Hydraulique & Eau</a></li>
                    <li><a href="actions.php#education">Éducation & Formation</a></li>
                    <li><a href="actions.php#sante">Santé & Protection</a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Contact & Adresse -->
            <div class="footer-col">
                <h4 class="footer-title">Contactez-nous</h4>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Siège social :</strong><br>
                            Sébougou, Commune Rurale de Sébougou<br>
                            Région de Ségou, Mali
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Téléphone :</strong><br>
                            (+223) 76 02 33 50<br>
                            (+223) 66 02 33 50
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email :</strong><br>
                            adcp@ong-adcp.org
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-copyright">
                <p>&copy; <?php echo date('Y'); ?> Association pour le Développement et la Consolidation de la Paix (A.D.C.P). Tous droits réservés.</p>
                <p class="legal-links">
                    <a href="legal.php">Mentions légales</a> | 
                    <a href="privacy.php">Politique de confidentialité</a> | 
                    <a href="partenariat.php">Devenir partenaire</a>
                </p>
            </div>
            <div class="footer-badges">
                <div class="badge">
                    <i class="fas fa-handshake"></i>
                    <span>Accord-cadre N°0.0.2.1.8.5</span>
                </div>
                <div class="badge">
                    <i class="fas fa-award"></i>
                    <span>ONG à but non lucratif</span>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="assets/js/main.js"></script>

    <script src="assets/js/main.js"></script>
    <script>
        // Script spécifique à la page contact avec Formspree
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion du formulaire de contact
            const contactForm = document.getElementById('contactForm');
            const successMessage = document.getElementById('successMessage');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Réinitialiser les erreurs
                    clearErrors();
                    
                    // Validation frontend
                    let isValid = true;
                    
                    // Validation du nom
                    const name = document.getElementById('name');
                    if (!name.value.trim()) {
                        showError('nameError', 'Le nom est obligatoire');
                        name.classList.add('error');
                        isValid = false;
                    } else {
                        name.classList.remove('error');
                    }
                    
                    // Validation de l'email
                    const email = document.getElementById('email');
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!email.value.trim()) {
                        showError('emailError', 'L\'email est obligatoire');
                        email.classList.add('error');
                        isValid = false;
                    } else if (!emailRegex.test(email.value)) {
                        showError('emailError', 'Format d\'email invalide');
                        email.classList.add('error');
                        isValid = false;
                    } else {
                        email.classList.remove('error');
                    }
                    
                    // Validation du sujet
                    const subject = document.getElementById('subject');
                    if (!subject.value) {
                        showError('subjectError', 'Veuillez sélectionner un sujet');
                        subject.classList.add('error');
                        isValid = false;
                    } else {
                        subject.classList.remove('error');
                    }
                    
                    // Validation du message
                    const message = document.getElementById('message');
                    if (!message.value.trim()) {
                        showError('messageError', 'Le message est obligatoire');
                        message.classList.add('error');
                        isValid = false;
                    } else if (message.value.trim().length < 10) {
                        showError('messageError', 'Le message doit contenir au moins 10 caractères');
                        message.classList.add('error');
                        isValid = false;
                    } else {
                        message.classList.remove('error');
                    }
                    
                    // Si tout est valide, envoyer à Formspree
                    if (isValid) {
                        // Désactiver le bouton pour éviter les doubles clics
                        const submitBtn = contactForm.querySelector('.btn-submit');
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi en cours...';
                        submitBtn.disabled = true;
                        
                        // Récupérer les données du formulaire
                        const formData = new FormData(contactForm);
                        
                        // Envoyer les données à Formspree
                        fetch(contactForm.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (response.ok) {
                                // Afficher le message de succès
                                successMessage.innerHTML = `
                                    <i class="fas fa-check-circle"></i>
                                    <div>
                                        <h3 style="margin-bottom: 5px; color: #2D3436;">Message envoyé avec succès !</h3>
                                        <p>Nous vous répondrons dans les plus brefs délais.</p>
                                        <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                                            <i class="fas fa-info-circle"></i> Un email de confirmation vous a été envoyé.
                                        </p>
                                    </div>
                                `;
                                successMessage.style.display = 'flex';
                                
                                // Défiler jusqu'au message
                                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                
                                // Réinitialiser le formulaire
                                contactForm.reset();
                                
                                // Cacher le message après 8 secondes
                                setTimeout(() => {
                                    successMessage.style.display = 'none';
                                }, 8000);
                            } else {
                                throw new Error('Erreur de réseau');
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            // Fallback: soumettre le formulaire normalement (au cas où)
                            contactForm.submit();
                        })
                        .finally(() => {
                            // Réactiver le bouton après 3 secondes
                            setTimeout(() => {
                                submitBtn.innerHTML = originalText;
                                submitBtn.disabled = false;
                            }, 3000);
                        });
                    }
                });
            }
            
            // Fonction pour afficher les erreurs
            function showError(elementId, message) {
                const errorElement = document.getElementById(elementId);
                if (errorElement) {
                    errorElement.textContent = message;
                    errorElement.style.color = '#f44336';
                    errorElement.style.fontSize = '0.875rem';
                    errorElement.style.marginTop = '0.25rem';
                }
            }
            
            // Fonction pour effacer les erreurs
            function clearErrors() {
                const errorElements = document.querySelectorAll('.error-message');
                errorElements.forEach(el => {
                    el.textContent = '';
                });
                
                const formControls = document.querySelectorAll('.form-control');
                formControls.forEach(el => {
                    el.classList.remove('error');
                });
            }
            
            // Gestion de la FAQ (accordéon)
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', () => {
                    // Fermer tous les autres items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Ouvrir/fermer l'item actuel
                    item.classList.toggle('active');
                });
            });
            
            // Validation en temps réel
            const inputs = document.querySelectorAll('#contactForm input, #contactForm textarea, #contactForm select');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.classList.contains('error')) {
                        this.classList.remove('error');
                        const errorId = this.id + 'Error';
                        const errorElement = document.getElementById(errorId);
                        if (errorElement) {
                            errorElement.textContent = '';
                        }
                    }
                });
            });
            
            // Animation pour les cartes de partenariat
            const partnershipCards = document.querySelectorAll('.partnership-card');
            const partnershipObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                        partnershipObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            partnershipCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                partnershipObserver.observe(card);
            });
            
            // Menu hamburger
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');
            
            if (hamburger) {
                hamburger.addEventListener('click', () => {
                    hamburger.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });
                
                // Fermer le menu en cliquant sur un lien
                document.querySelectorAll('.nav-menu a').forEach(n => {
                    n.addEventListener('click', () => {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });
            }
        });
    </script>
</body>
</html>