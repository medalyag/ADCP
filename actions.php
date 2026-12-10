<?php 
$tilte = 'actions';
require 'header.php';
 ?>  

    <!-- Hero Section -->
    <section class="actions-hero">
        <div class="container">
            <h1>Nos Actions au Mali</h1>
            <p>Découvrez nos projets de développement et de consolidation de la paix, organisés par domaine d'intervention. Chaque action contribue au développement durable du Mali.</p>
        </div>
    </section>

    <!-- Navigation rapide par catégorie -->
    <section class="category-nav">
        <div class="container">
            <h3>Naviguer par domaine d'action :</h3>
            <div class="category-buttons">
                <a href="#securite" class="category-btn">
                    <i class="fas fa-shield-alt"></i> Sécurité & Paix
                </a>
                <a href="#developpement" class="category-btn">
                    <i class="fas fa-users"></i> Développement Local
                </a>
                <a href="#femmes" class="category-btn">
                    <i class="fas fa-female"></i> Autonomisation Femmes
                </a>
                <a href="#hydraulique" class="category-btn">
                    <i class="fas fa-tint"></i> Hydraulique
                </a>
                <a href="#education" class="category-btn">
                    <i class="fas fa-graduation-cap"></i> Éducation
                </a>
            </div>
        </div>
    </section>

    <!-- Stats globales -->
    <section class="actions-stats">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title" style="color: var(--white);">Notre Impact au Mali</h2>
                <p class="section-subtitle" style="color: rgba(255, 255, 255, 0.9);">Conformément à l'Accord-cadre N°0.0.2.1.8.5</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">15</div>
                    <div class="stat-label">Régions d'intervention</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="10">0</div>
                    <div class="stat-label">Domaines d'action</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="10000">0</div>
                    <div class="stat-label">Bénéficiaires directs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Conformité aux lois maliennes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Sécurité & Paix -->
    <section id="securite" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon securite">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h2 class="category-title">Sécurité & Consolidation de la Paix</h2>
                        <p class="category-subtitle">Renforcement des capacités en gestion des risques sécuritaires</p>
                    </div>
                </div>
                <a href="category.php?cat=securite" class="category-link">
                    Voir tous les projets sécurité <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="category-projects">
                <!-- Projet PARTAGE -->
                <div class="project-card-modern">
                    <div class="project-image-container">
                        <img src="Photo/Prise-de-resques.jpeg" alt="Projet PARTAGE Sécurité" class="project-image-modern">
                        <div class="project-region-badge">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Ségou - Sébougou</span>
                        </div>
                    </div>
                    <div class="project-content-modern">
                        <h3 class="project-title-modern">Projet PARTAGE - Sécurité OSC Sahel Central</h3>
                        <p class="project-description-modern">Atelier de Renforcemeent des capacités et mise en place du comité interne de gestion des risques et de sécurité de l'ADCP.</p>
                        
                     
                        <div class="project-meta-modern">
                            <span><i class="far fa-calendar"></i> Oct 2025 - Déc 2025</span>
                            
                        </div>
                        
                        <div class="project-actions-modern">
                            <a href="single-action.php?id=partage" class="btn-project-small btn-details-small">
                                Détails du projet
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Forum Jeunes Sécurité -->
                <div class="project-card-modern">
                    <div class="project-image-container">
                        <img src="Photo/cohesion.jpg" alt="Forum Jeunes Sébougou" class="project-image-modern">
                        <div class="project-region-badge">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Sébougou</span>
                        </div>
                    </div>
                    <div class="project-content-modern">
                        <h3 class="project-title-modern">Forum Jeunes pour la Prévention des Risques</h3>
                        <p class="project-description-modern">Sensibilisation des jeunes sur les risques sécuritaires et promotion de la cohésion sociale.</p>
                                           
                        <div class="project-meta-modern">
                            <span><i class="far fa-calendar"></i> 08 Décembre 2025</span>
                            <span><i class="fas fa-users"></i> 25 jeunes participants</span>
                        </div>
                        
                        <div class="project-actions-modern">
                            <a href="single-action.php?id=forum-jeunes" class="btn-project-small btn-details-small">
                                Voir le rapport
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Développement Local -->
    <section id="developpement" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon developpement">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h2 class="category-title">Développement Local & Décentralisation</h2>
                        <p class="category-subtitle">Renforcement des capacités des acteurs du développement local</p>
                    </div>
                </div>
                <a href="category.php?cat=developpement" class="category-link">
                    Voir tous les projets développement <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="category-projects">
                <!-- Projet AGR -->
                 <h2>Pas de projet réaliser pour le moment</h2>
                
            </div>
        </div>
    </section>

    <!-- Section Autonomisation Femmes -->
    <section id="femmes" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon femmes">
                        <i class="fas fa-female"></i>
                    </div>
                    <div>
                        <h2 class="category-title">Autonomisation des Femmes & Lutte contre les VBG</h2>
                        <p class="category-subtitle">Promotion des droits des femmes et développement local</p>
                    </div>
                </div>
                <a href="category.php?cat=femmes" class="category-link">
                    Voir tous les projets femmes <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="category-projects">
                <!-- Projet Femmes -->
                <h2>Pas de projet réaliser pour le moment</h2>
            </div>
        </div>
    </section>

    <!-- Section Hydraulique -->
    <section id="hydraulique" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon hydraulique">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div>
                        <h2 class="category-title">Hydraulique & Accès à l'Eau</h2>
                        <p class="category-subtitle">Accès durable à l'eau potable pour les communautés</p>
                    </div>
                </div>
                <a href="category.php?cat=hydraulique" class="category-link">
                    Voir tous les projets hydraulique <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="category-projects">
                <h2>Pas de projet réaliser pour le moment</h2>
            </div>
        </div>
    </section>

    <!-- Section Éducation -->
    <section id="education" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon education">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h2 class="category-title">Éducation & Formation Professionnelle</h2>
                        <p class="category-subtitle">Accès à l'éducation et développement des compétences</p>
                    </div>
                </div>
                <a href="category.php?cat=education" class="category-link">
                    Voir tous les projets éducation <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="category-projects">
                <!-- Projet Éducation -->
                 <h2>Pas de projet réaliser pour le moment</h2>
            </div>
        </div>
    </section>

   

    <!-- Témoignages -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Témoignages du Terrain</h2>
                <p class="section-subtitle">L'impact de nos actions vues par les bénéficiaires</p>
            </div>
            
            <div class="testimonial-card">
                <p class="testimonial-content">
                    "Le forum des jeunes organisé par l'ADCP nous a permis de mieux comprendre les risques sécuritaires dans notre commune. Maintenant, nous savons comment réagir et protéger notre communauté."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="assets/images/temoignage-jeune.jpg" alt="Jeune participant">
                    </div>
                    <div class="author-info">
                        <h4>Moussa Traoré</h4>
                        <p>Jeune participant au forum, Sébougou</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <p class="testimonial-content">
                    "Grâce au matériel de sécurité fourni par l'ADCP, la sécurité de nos locaux est assureé"
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="assets/images/temoignage-comite.jpg" alt="Membre comité sécurité">
                    </div>
                    <div class="author-info">
                        <h4>Aminata Diarra</h4>
                        <p>Membre du comité de sécurité, Ségou</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact concret -->
    <section class="impact-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Notre Impact Concret</h2>
                <p class="section-subtitle">Résultats de nos actions de développement</p>
            </div>
            
            <div class="impact-grid">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="impact-number">5</div>
                    <div class="impact-text">OSC renforcées en gestion des risques sécuritaires</div>
                </div>
                
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-broadcast-tower"></i>
                    </div>
                    <div class="impact-number">3</div>
                    <div class="impact-text">émissions radio de sensibilisation produites</div>
                </div>
                
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="impact-number">25</div>
                    <div class="impact-text">jeunes formés à la prévention des risques</div>
                </div>
                
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-fire-extinguisher"></i>
                    </div>
                    <div class="impact-number">10</div>
                    <div class="impact-text">kits de sécurité distribués aux comités locaux</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA final -->
    <section class="cta-donate">
        <div class="container">
            <div class="cta-content">
                <h2>Contribuez au développement du Mali</h2>
                <p>Votre soutien nous permet de poursuivre nos actions de développement et de consolidation de la paix.</p>
                <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap; margin-top: var(--space-xl);">
                    <a href="partenariat.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-handshake"></i> Devenir partenaire
                    </a>
                    <a href="contact.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-envelope"></i> Nous contacter
                    </a>
                    <a href="projets.php" class="btn btn-outline btn-lg" style="color: var(--white); border-color: var(--white);">
                        <i class="fas fa-project-diagram"></i> Proposer un projet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php require 'footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        // Script spécifique à la page "Nos Actions"
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des statistiques
            function animateStats() {
                const statElements = document.querySelectorAll('.stat-number[data-count]');
                
                statElements.forEach(element => {
                    const target = parseInt(element.getAttribute('data-count'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        element.textContent = Math.floor(current).toLocaleString();
                    }, 16);
                });
            }
            
            // Démarrer l'animation des stats
            animateStats();
            
            // Animation au scroll pour les cartes de projet
            const projectObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                        projectObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            // Appliquer l'animation aux cartes de projet
            document.querySelectorAll('.project-card-modern').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                projectObserver.observe(card);
            });
            
            // Animation au scroll pour les cartes de région
            const regionObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                        regionObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            // Appliquer l'animation aux cartes de région
            document.querySelectorAll('.region-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                regionObserver.observe(card);
            });
            
            // Animation au scroll pour les cartes d'impact
            const impactObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                        impactObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            // Appliquer l'animation aux cartes d'impact
            document.querySelectorAll('.impact-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                impactObserver.observe(card);
            });
            
            // Animation des barres de progression au scroll
            const progressObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const progressFill = entry.target.querySelector('.progress-fill-modern');
                        const currentWidth = progressFill.style.width;
                        
                        // Réinitialiser et réanimer
                        progressFill.style.width = '0%';
                        setTimeout(() => {
                            progressFill.style.width = currentWidth;
                        }, 100);
                        
                        progressObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            // Observer les barres de progression
            document.querySelectorAll('.project-progress-modern').forEach(container => {
                progressObserver.observe(container);
            });
            
            // Smooth scroll pour les ancres
            document.querySelectorAll('.category-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    
                    if (href.startsWith('#')) {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        
                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 100,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>