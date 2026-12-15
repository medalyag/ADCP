<!-- Hero Section -->
    <section class="about-hero">
        <div class="container about-hero-content">
            <h1><?= e(t('Association pour le Développement et la Consolidation de la Paix')) ?></h1>
            <p><?= e(t('ONG malienne signataire de l\'Accord-cadre N°0.0.2.1.8.5 avec l\'État du Mali, engagée dans le développement durable et la promotion de la paix.')) ?></p>
        </div>
    </section>

    <!-- Notre Mission -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Notre Mission')) ?></h2>
                <p class="section-subtitle"><?= e(t('Contribuer au développement économique, social et culturel du Mali')) ?></p>
            </div>
            
            <div class="mission-statement" style="max-width: 800px; margin: 0 auto; text-align: center;">
                <div style="font-size: var(--font-size-xl); line-height: 1.8; color: var(--dark-color); margin-bottom: var(--space-xl);">
                    <p><?= e(t('Conformément à l\'Accord-cadre signé avec le Gouvernement de la République du Mali, notre mission est de')) ?> <strong><?= e(t('contribuer efficacement au développement économique, social et culturel')) ?></strong> <?= e(t('des populations maliennes, au')) ?> <strong><?= e(t('renforcement des capacités des acteurs du développement')) ?></strong><?= e(t(', et à la')) ?> <strong><?= e(t('promotion d\'une société civile active')) ?></strong> <?= e(t('participant à la formulation et mise en œuvre des politiques de développement.')) ?></p>
                </div>
                
                <div style="display: flex; flex-wrap: wrap; gap: var(--space-xl); justify-content: center; margin-top: var(--space-2xl);">
                    <div style="text-align: center;">
                        <div style="font-size: var(--font-size-3xl); color: var(--primary-color); font-weight: 700; margin-bottom: var(--space-xs);">15</div>
                        <div style="color: var(--gray-dark);"><?= e(t('Régions d\'intervention')) ?></div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: var(--font-size-3xl); color: var(--primary-color); font-weight: 700; margin-bottom: var(--space-xs);">10+</div>
                        <div style="color: var(--gray-dark);"><?= e(t('Domaines d\'action')) ?></div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: var(--font-size-3xl); color: var(--primary-color); font-weight: 700; margin-bottom: var(--space-xs);">10k+</div>
                        <div style="color: var(--gray-dark);"><?= e(t('Bénéficiaires directs')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre Histoire -->
    <section class="our-story bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Notre Histoire')) ?></h2>
                <p class="section-subtitle"><?= e(t('Un engagement pour le développement et la paix au Mali')) ?></p>
            </div>
            
            <div class="story-timeline">
                <!-- Création -->
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year"><?= e(t('Mars 2022')) ?></span>
                        <h3><?= e(t('Création de l\'Association')) ?></h3>
                        <p><?= e(t('Fondation de l\'Association pour le Développement et la Consolidation de la Paix (A.D.C.P) avec pour objectif de contribuer au développement du Mali.')) ?></p>
                    </div>
                </div>
                <!-- mise en oeuvre des activites de ONG  -->
                 <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2023</span>
                        <h3><?= e(t('Debut des Traveaux de L\'association')) ?> </h3>
                        <p><?= e(t('L\'association a commencer ces traveaux sur le terain.')) ?></p>
                    </div>
                </div>
                <!-- Accord-cadre -->
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2024</span>
                        <h3><?= e(t('Signature de l\'Accord-cadre')) ?></h3>
                        <p><?= e(t('Obtention de l\'Accord-cadre N°0.0.2.1.8.5 avec le Gouvernement du Mali, officialisant notre statut d\'ONG partenaire de l\'État.')) ?></p>
                    </div>
                </div>
                
                <!-- Premier projet -->
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2025</span>
                        <h3><?= e(t('Début des opérations terrain')) ?></h3>
                        <p><?= e(t('Mise en œuvre des premiers projets de développement dans les régions de Ségou et Sébougou.')) ?></p>
                    </div>
                </div>
                
                <!-- Projet PARTAGE -->
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year"><?= e(t('Oct 2025')) ?></span>
                        <h3><?= e(t('Projet Sur La Gestion des Risques et de Sécurité')) ?> </h3>
                        <p>
                            <?= e(t('Atelier de Renforcemeent des capacités et mise en place du comité interne de gestion des risques et de sécurité de l\'ADCP. Avec le soutient financé de la PONAH (Plateformes des ONG Nationales actives au Mali)')) ?> 
                        </p>
                    </div>
                </div>
                
                <!-- Aujourd'hui -->
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year"><?= e(t('Aujourd\'hui')) ?></span>
                        <h3><?= e(t('Une ONG reconnue')) ?></h3>
                        <p><?= e(t('Présents dans 15 régions du Mali avec des projets dans les domaines de la sécurité, du développement local, de la paix et de la protection des droits humains.')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Valeurs -->
    <section class="our-values">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Nos Valeurs Fondamentales')) ?></h2>
                <p class="section-subtitle"><?= e(t('Les principes qui guident notre action au Mali')) ?></p>
            </div>
            
            <div class="values-grid">
                <!-- Solidarité -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3><?= e(t('Partage et Solidarité')) ?></h3>
                    <p><?= e(t('Nous travaillons main dans la main avec les communautés locales pour des solutions adaptées et durables.')) ?></p>
                </div>
                
                <!-- Transparence -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3><?= e(t('Transparence')) ?></h3>
                    <p><?= e(t('Nous transmettons annuellement nos rapports d\'activités et financiers à la Direction Générale de l\'Administration du Territoire.')) ?></p>
                </div>
                
                <!-- Respect des lois -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3><?= e(t('Respect des Lois')) ?></h3>
                    <p><?= e(t('Nous œuvrons dans le strict respect de la Constitution et des lois maliennes, conformément à notre accord-cadre.')) ?></p>
                </div>
                
                <!-- Innovation -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3><?= e(t('Innovation Sociale')) ?></h3>
                    <p><?= e(t('Nous recherchons des solutions nouvelles pour accélérer l\'appropriation et la prise en charge du développement local.')) ?></p>
                </div>
                
                <!-- Respect -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3><?= e(t('Respect des Cultures')) ?></h3>
                    <p><?= e(t('Nous respectons les traditions, coutumes et valeurs des communautés avec lesquelles nous collaborons.')) ?></p>
                </div>
                
                <!-- Durabilité -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3><?= e(t('Durabilité')) ?></h3>
                    <p><?= e(t('Nos projets sont conçus pour un impact à long terme et s\'inscrivent dans une vision de développement durable.')) ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Documents institutionnels -->
    <section class="institutional-docs bg-light" id="documents">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Documents institutionnels')) ?></h2>
                <p class="section-subtitle"><?= e(t('Consultez et téléchargez nos documents officiels.')) ?></p>
            </div>
            <?php require APP_PATH . '/Views/partials/documents.php'; ?>
        </div>
    </section>

    <!-- Notre Équipe -->
    <section class="our-team">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Notre Équipe de Direction')) ?></h2>
                <p class="section-subtitle"><?= e(t('Des professionnels engagés pour le développement du Mali')) ?></p>
            </div>
            
            <div class="team-grid">
                <?php foreach (\App\Models\TeamMember::published() as $m):
                    $photo = $m['image'] ? upload_thumb_url($m['image']) : ($m['legacy_photo'] && preg_match('#^Photo/[A-Za-z0-9_.-]+$#', $m['legacy_photo']) ? url($m['legacy_photo']) : url('photo.jpg')); ?>
                <div class="team-member">
                    <div class="member-photo"><img src="<?= e($photo) ?>" alt="<?= e($m['name']) ?>" loading="lazy"></div>
                    <div class="member-info">
                        <h3><?= e($m['name']) ?></h3>
                        <span class="member-role"><?= e(tr($m, 'role')) ?></span>
                        <?php if ($m['description']): ?><p class="member-description"><?= e(tr($m, 'description')) ?></p><?php endif; ?>
                        <?php if ($m['contact']): ?><div class="member-contact"><i class="fas fa-envelope"></i> <?= e($m['contact']) ?></div><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
<!-- Coordinateur Terrain -->
            
            </div>
            
            <div style="text-align: center; margin-top: var(--space-2xl);">
                <p style="color: var(--gray-dark); max-width: 800px; margin: 0 auto;">
                    <?= e(t('Notre équipe compte des')) ?> <strong><?= e(t('spécialistes nationaux recrutés de manière préférentielle')) ?></strong> <?= e(t('conformément à nos engagements, ainsi que des')) ?> <strong><?= e(t('experts techniques')) ?></strong> <?= e(t('dédiés au succès de nos programmes de développement.')) ?>
                </p>
                <a href="<?= url('/contact') ?>" class="btn btn-outline" style="margin-top: var(--space-lg);">
                    <i class="fas fa-users"></i> <?= e(t('Découvrir toute notre équipe')) ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Nos Chiffres -->
    <section class="our-numbers">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title" style="color: var(--white);"><?= e(t('Notre Cadre Légal et Opérationnel')) ?></h2>
                <p class="section-subtitle" style="color: rgba(255, 255, 255, 0.9);"><?= e(t('Des bases solides pour une action efficace')) ?></p>
            </div>
            
            <div class="numbers-grid">
                <div class="number-card">
                    <div class="number-value">N°0.0.2.1.8.5</div>
                    <div class="number-label"><?= e(t('Accord-cadre avec l\'État')) ?></div>
                </div>
                
                <div class="number-card">
                    <div class="number-value">15</div>
                    <div class="number-label"><?= e(t('Régions couvertes')) ?></div>
                </div>
                
                <div class="number-card">
                    <div class="number-value">100%</div>
                    <div class="number-label"><?= e(t('Conformité aux lois maliennes')) ?></div>
                </div>
                
                <div class="number-card">
                    <div class="number-value">24/7</div>
                    <div class="number-label"><?= e(t('Disponibilité opérationnelle')) ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparence -->
    <section class="transparency">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Transparence et Conformité')) ?></h2>
                <p class="section-subtitle"><?= e(t('Une gestion rigoureuse conforme à nos engagements')) ?></p>
            </div>
            
            <div class="transparency-grid">
                <!-- Rapport d'Activités -->
                <div class="transparency-card">
                    <div class="transparency-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3><?= e(t('Rapports d\'Activités')) ?></h3>
                    <p><?= e(t('Transmission annuelle du rapport d\'activités à la Direction Générale de l\'Administration du Territoire.')) ?></p>
                    <a href="reports/activites-2025.pdf" class="btn-download" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-download"></i> <?= e(t('Format standard')) ?>
                    </a>
                </div>
                
                <!-- Rapports Financiers -->
                <div class="transparency-card">
                    <div class="transparency-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3><?= e(t('Rapports Financiers')) ?></h3>
                    <p><?= e(t('Rapport financier annuel statutairement adopté selon le canevas type accepté par les parties.')) ?></p>
                    <a href="reports/financier-2025.pdf" class="btn-download">
                        <i class="fas fa-chart-bar"></i> <?= e(t('Consulter 2025')) ?>
                    </a>
                </div>
                
                <!-- Conformité -->
                <div class="transparency-card">
                    <div class="transparency-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3><?= e(t('Conformité Légale')) ?></h3>
                    <p><?= e(t('Respect strict de la législation du travail, des lois sociales et des procédures douanières en vigueur au Mali.')) ?></p>
                    <a href="<?= url('/contact') ?>" class="btn-download">
                        <i class="fas fa-gavel"></i> <?= e(t('Nos engagements')) ?>
                    </a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: var(--space-2xl);">
                <p style="color: var(--gray-dark); max-width: 800px; margin: 0 auto; margin-bottom: var(--space-lg);">
                    <strong><?= e(t('Engagement de transparence :')) ?></strong> <?= e(t('Conformément à l\'article 5 de notre accord-cadre, nous transmettons nos rapports avant le 31 janvier de chaque année.')) ?>
                </p>
                <a href="<?= url('/contact') ?>" class="btn btn-primary">
                    <i class="fas fa-chart-line"></i> <?= e(t('En savoir plus sur notre gouvernance')) ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Nos Partenaires -->
    <section class="our-partners">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Nos Partenaires Institutionnels')) ?></h2>
                <p class="section-subtitle"><?= e(t('Des alliances stratégiques pour le développement du Mali')) ?></p>
            </div>
            
            <div class="partners-grid">
                <div class="partner-logo">
                    <img src="<?= url('Photo/flag-mali.jpg') ?>" alt="<?= e(t('Gouvernement du Mali')) ?>">
                </div>
                
                <div class="partner-logo">
                    <img src="<?= url('Photo/PONAH.png') ?>" alt="<?= e(t('PONAH')) ?>">
                </div>
                
               
                
               
            </div>
            
            <div style="text-align: center; margin-top: var(--space-2xl);">
                <p style="color: var(--gray-dark); max-width: 800px; margin: 0 auto;">
                    <?= e(t('Nous travaillons en étroite collaboration avec le')) ?> <strong><?= e(t('Gouvernement malien')) ?></strong><?= e(t(', les')) ?> <strong><?= e(t('collectivités territoriales')) ?></strong><?= e(t(', les')) ?> <strong><?= e(t('agences internationales')) ?></strong> <?= e(t('et les')) ?> <strong><?= e(t('ONG partenaires')) ?></strong> <?= e(t('pour assurer la coordination et l\'efficacité de nos actions de développement.')) ?>
                </p>
                <a href="<?= url('/partenariat') ?>" class="btn btn-outline" style="margin-top: var(--space-lg);">
                    <i class="fas fa-handshake"></i> <?= e(t('Voir tous nos partenaires')) ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Zones d'Intervention -->
    <section id="Nos Zones d'Intervention" class="zones-section bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?= e(t('Nos Zones d\'Intervention')) ?></h2>
                <p class="section-subtitle"><?= e(t('Présents dans 15 régions et le District de Bamako')) ?></p>
            </div>
            
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="background: var(--white); padding: var(--space-xl); border-radius: var(--border-radius); box-shadow: var(--shadow-sm);">
                    <h3 style="text-align: center; margin-bottom: var(--space-lg);"><?= e(t('Régions couvertes :')) ?></h3>
                    <div style="display: flex; flex-wrap: wrap; gap: var(--space-md); justify-content: center;">
                        <span class="region-tag"><?= e(t('Kayes')) ?></span>
                        <span class="region-tag"><?= e(t('Koulikoro')) ?></span>
                        <span class="region-tag"><?= e(t('Sikasso')) ?></span>
                        <span class="region-tag"><?= e(t('Ségou')) ?></span>
                        <span class="region-tag"><?= e(t('Mopti')) ?></span>
                        <span class="region-tag"><?= e(t('Kidal')) ?></span>
                        <span class="region-tag"><?= e(t('Gao')) ?></span>
                        <span class="region-tag"><?= e(t('Tombouctou')) ?></span>
                        <span class="region-tag"><?= e(t('Taoudenni')) ?></span>
                        <span class="region-tag"><?= e(t('Douentza')) ?></span>
                        <span class="region-tag"><?= e(t('Bougouni')) ?></span>
                        <span class="region-tag"><?= e(t('San')) ?></span>
                        <span class="region-tag"><?= e(t('Bandiagara')) ?></span>
                        <span class="region-tag"><?= e(t('Ménaka')) ?></span>
                        <span class="region-tag"><?= e(t('District de Bamako')) ?></span>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <!-- CTA Engagement -->
    <section class="cta-donate">
        <div class="container">
            <div class="cta-content">
                <h2><?= e(t('Participez à notre mission de développement')) ?></h2>
                <p><?= e(t('Rejoignez-nous pour contribuer au développement économique, social et culturel du Mali.')) ?></p>
                <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap; margin-top: var(--space-xl);">
                    <a href="<?= url('/contact') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-envelope"></i> <?= e(t('Nous contacter')) ?>
                    </a>
                    <a href="<?= url('/partenariat') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-handshake"></i> <?= e(t('Devenir partenaire')) ?>
                    </a>
                    <a href="<?= url('/actions') ?>" class="btn btn-outline btn-lg" style="color: var(--white); border-color: var(--white);">
                        <i class="fas fa-project-diagram"></i> <?= e(t('Voir nos projets')) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>



    
    
</body>
</html>