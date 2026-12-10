<?php 
    $tilte = 'accueil';
    require 'header.php';

?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Association pour le Développement et la Consolidation de la Paix</h1>
                <p class="hero-subtitle">ONG malienne intervenant dans 15 régions du Mali pour la paix, la sécurité, le développement local et la protection des droits humains.</p>
                <div class="hero-buttons">
                    <a href="donate.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-hand-holding-heart"></i> Soutenir nos actions
                    </a>
                    <a href="actions.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-play-circle"></i> Voir nos projets
                    </a>
                </div>
            </div>
            
            <div class="hero-stats">
                <div class="stat-card">
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-label">Régions d'intervention</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" data-count="10">0</div>
                    <div class="stat-label">Domaines d'action</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" data-count="10000">0</div>
                    <div class="stat-label">Bénéficiaires directs</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Missions -->
    <section class="section missions">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Domaines d'Intervention</h2>
                <p class="section-subtitle">Conformément à l'Accord-cadre N°0.0.2.1.8.5 avec l'État malien</p>
            </div>
            
            <div class="missions-grid">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Sécurité & Paix</h3>
                    <p>Gouvernance du secteur de la sécurité, consolidation de la paix, réconciliation et gestion des risques sécuritaires.</p>
                    <a href="actions.php#securite" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Développement Local</h3>
                    <p>Appui à la décentralisation, renforcement des capacités des acteurs locaux et promotion des activités génératrices de revenus.</p>
                    <a href="actions.php#developpement" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-female"></i>
                    </div>
                    <h3>Autonomisation des Femmes</h3>
                    <p>Promotion des droits des femmes, lutte contre les VBG et soutien au développement local des femmes.</p>
                    <a href="actions.php#femmes" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3>Hydraulique & Environnement</h3>
                    <p>Accès à l'eau potable, gestion des ressources hydrauliques et protection de l'environnement.</p>
                    <a href="actions.php#hydraulique" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Projets en Cours -->
    <section class="section projects bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Projets en Cours</h2>
                <p class="section-subtitle">Programmes financés par nos partenaires nationaux et internationaux</p>
            </div>
            
            <div class="projects-grid">
                <!-- Projet 1 -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="Photo/Prise-de-resques.jpeg" alt="Projet PARTAGE Sécurité">
                        <div class="project-tag">Sécurité</div>
                    </div>
                    <div class="project-content">
                        <h3>Projet PARTAGE - Risques et Sécurité </h3>
                        <p>Atelier de Renforcemeent des capacités et mise en place du comité interne de gestion des risques et de sécurité de l'ADCP.</p>

                        
                        <div class="project-meta">
                            <span><i class="far fa-calendar"></i> Période : Oct-Déc 2025</span>
                            <span><i class="fas fa-map-marker-alt"></i> Cercle de Ségou</span>
                        </div>
                        
                        <a href="single-action.php?id=1" class="btn btn-outline">Voir le projet</a>
                    </div>
                </div>
                
                <!-- Projet 2 -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="Photo/cohesion.jpg" alt="Forum jeunes Sébougou">
                        <div class="project-tag">Paix</div>
                    </div>
                    <div class="project-content">
                        <h3>Forum Jeunes pour la Paix</h3>
                        <p>Sensibilisation des jeunes sur la prévention des risques et promotion de la cohésion sociale à Sébougou.</p>
                        
                        
                        <div class="project-meta">
                            <span><i class="far fa-calendar"></i> Réalisé : 08 Décembre 2025</span>
                            <span><i class="fas fa-map-marker-alt"></i> Sébougou</span>
                        </div>
                        
                        <a href="single-action.php?id=2" class="btn btn-outline">Voir le rapport</a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="actions.php" class="btn btn-secondary">
                    Voir tous nos projets <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Dernières Actualités -->
    <section class="section news">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Dernières Actualités</h2>
                <p class="section-subtitle">Suivez nos actions sur le terrain au Mali</p>
            </div>
            
            <div class="news-grid">
                <!-- Article 1 -->
                <article class="news-card">
                    <div class="news-image">
                        <img src="Photo/radio.jpg" alt="Émission Radio Mayaa">
                        <div class="news-date">
                            <span class="day">09</span>
                            <span class="month">Déc</span>
                        </div>
                    </div>
                    <div class="news-content">
                        <span class="news-category">Sensibilisation</span>
                        <h3><a href="single-news.php?id=1">Émission radio sur la sécurité</a></h3>
                        <p>Collaboration avec Radio Mayaa pour diffuser des messages de prévention des risques en français et bambara.</p>
                        <div class="news-footer">
                            <span><i class="far fa-clock"></i> 3 min de lecture</span>
                            <a href="single-news.php?id=1" class="read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                
                <!-- Article 2 -->
                <article class="news-card">
                    <div class="news-image">
                        <img src="Photo/materiels.jpg" alt="Matériel de sécurité">
                        <div class="news-date">
                            <span class="day">03</span>
                            <span class="month">Déc</span>
                        </div>
                    </div>
                    <div class="news-content">
                        <span class="news-category">Équipement</span>
                        <h3><a href="single-news.php?id=2">Acquisition de matériel de sécurité</a></h3>
                        <p>Installation de gilets, torches, extincteurs et barbelés pour renforcer la protection de notre bureau.</p>
                        <div class="news-footer">
                            <span><i class="far fa-clock"></i> 4 min de lecture</span>
                            <a href="single-news.php?id=2" class="read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                
                <!-- Article 3 -->
                <article class="news-card">
                    <div class="news-image">
                        <img src="Photo/acord-cadre.png" alt="Signature accord-cadre">
                        <div class="news-date">
                            <span class="day">18</span>
                            <span class="month">Sep</span>
                        </div>
                    </div>
                    <div class="news-content">
                        <span class="news-category">Institutionnel</span>
                        <h3><a href="single-news.php?id=3">Renouvellement accord-cadre</a></h3>
                        <p>Signature de l'accord-cadre N°0.0.2.1.8.5 avec le Gouvernement du Mali pour la période 2025-2028.</p>
                        <div class="news-footer">
                            <span><i class="far fa-clock"></i> 5 min de lecture</span>
                            <a href="single-news.php?id=3" class="read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
            
            <div class="text-center mt-4">
                <a href="news.php" class="btn btn-outline">
                    Voir toutes les actualités <i class="fas fa-newspaper"></i>
                </a>
            </div>
        </div>
    </section>

<?php require 'footer.php' ?>