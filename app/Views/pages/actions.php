<?php page_script("js/page-actions.js"); ?>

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


    <?php foreach (App\Models\Taxonomy::DOMAINS as $key => $domain): $list = $byDomain[$key] ?? []; ?>
    <!-- Domaine : <?= e($domain['label']) ?> -->
    <section id="<?= e($key) ?>" class="category-section">
        <div class="container">
            <div class="category-header">
                <div class="category-title-container">
                    <div class="category-icon <?= e($key) ?>">
                        <i class="fas <?= e($domain['icon']) ?>"></i>
                    </div>
                    <div>
                        <h2 class="category-title"><?= e($domain['title']) ?></h2>
                        <p class="category-subtitle"><?= e($domain['subtitle']) ?></p>
                    </div>
                </div>
            </div>

            <?php if ($list === []): ?>
                <p class="empty-state">Les projets de ce domaine seront bientôt présentés.</p>
            <?php else: ?>
            <div class="category-projects">
                <?php foreach ($list as $p): ?>
                <div class="project-card-modern">
                    <div class="project-image-container">
                        <img src="<?= e(upload_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="project-image-modern" loading="lazy">
                        <?php if ($p['location']): ?>
                        <div class="project-region-badge">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= e($p['location']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="project-content-modern">
                        <h3 class="project-title-modern"><?= e($p['title']) ?></h3>
                        <p class="project-description-modern"><?= e($p['summary']) ?></p>
                        <div class="project-meta-modern">
                            <?php if ($p['period_label']): ?><span><i class="far fa-calendar"></i> <?= e($p['period_label']) ?></span><?php endif; ?>
                            <?php if ($p['extra_label']): ?><span><i class="fas fa-users"></i> <?= e($p['extra_label']) ?></span><?php endif; ?>
                        </div>
                        <div class="project-actions-modern">
                            <a href="<?= e(url('/actions/' . $p['slug'])) ?>" class="btn-project-small btn-details-small">Détails du projet</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endforeach; ?>


   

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
                        <img src="<?= url('assets/images/temoignage-jeune.jpg') ?>" alt="Jeune participant">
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
                        <img src="<?= url('assets/images/temoignage-comite.jpg') ?>" alt="Membre comité sécurité">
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
                    <a href="<?= url('/partenariat') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-handshake"></i> Devenir partenaire
                    </a>
                    <a href="<?= url('/contact') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-envelope"></i> Nous contacter
                    </a>
                    <a href="<?= url('/actions') ?>" class="btn btn-outline btn-lg" style="color: var(--white); border-color: var(--white);">
                        <i class="fas fa-project-diagram"></i> Proposer un projet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    

    
    
</body>
</html>