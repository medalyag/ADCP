    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="hero-text">
                <h1 class="hero-title"><?= e(t('Association pour le Développement et la Consolidation de la Paix')) ?></h1>
                <p class="hero-subtitle"><?= e(t('ONG malienne intervenant dans 15 régions du Mali pour la paix, la sécurité, le développement local et la protection des droits humains.')) ?></p>
                <div class="hero-buttons">
                    <a href="<?= url('/partenariat') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-hand-holding-heart"></i> <?= e(t('Devenir partenaire')) ?>
                    </a>
                    <a href="<?= url('/actions') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-play-circle"></i> <?= e(t('Voir nos projets')) ?>
                    </a>
                </div>
            </div>
            
            <div class="hero-stats">
                <div class="stat-card">
                    <div class="stat-number" data-count="<?= (int) \App\Models\Setting::get('stat_regions') ?>">0</div>
                    <div class="stat-label"><?= e(t("Régions d'intervention")) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" data-count="<?= (int) \App\Models\Setting::get('stat_domains') ?>">0</div>
                    <div class="stat-label"><?= e(t("Domaines d'action")) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" data-count="<?= (int) \App\Models\Setting::get('stat_beneficiaries') ?>">0</div>
                    <div class="stat-label"><?= e(t('Bénéficiaires directs')) ?></div>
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
                    <a href="<?= url('/actions') ?>#securite" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Développement Local</h3>
                    <p>Appui à la décentralisation, renforcement des capacités des acteurs locaux et promotion des activités génératrices de revenus.</p>
                    <a href="<?= url('/actions') ?>#developpement" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-female"></i>
                    </div>
                    <h3>Autonomisation des Femmes</h3>
                    <p>Promotion des droits des femmes, lutte contre les VBG et soutien au développement local des femmes.</p>
                    <a href="<?= url('/actions') ?>#femmes" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3>Hydraulique & Environnement</h3>
                    <p>Accès à l'eau potable, gestion des ressources hydrauliques et protection de l'environnement.</p>
                    <a href="<?= url('/actions') ?>#hydraulique" class="mission-link">
                        En savoir plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Projets en Cours -->

    <!-- Projets en cours (dynamique) -->
    <section class="section projects bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Projets en Cours</h2>
                <p class="section-subtitle">Programmes financés par nos partenaires nationaux et internationaux</p>
            </div>

            <?php if ($projects === []): ?>
                <p class="empty-state">Les projets seront bientôt publiés.</p>
            <?php else: ?>
            <div class="projects-grid">
                <?php foreach ($projects as $p): $d = App\Models\Taxonomy::DOMAINS[$p['domain']] ?? null; ?>
                <div class="project-card">
                    <div class="project-image">
                        <img src="<?= e(upload_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                        <?php if ($d): ?><div class="project-tag"><?= e($d['label']) ?></div><?php endif; ?>
                    </div>
                    <div class="project-content">
                        <h3><?= e($p['title']) ?></h3>
                        <p><?= e($p['summary']) ?></p>
                        <div class="project-meta">
                            <?php if ($p['period_label']): ?><span><i class="far fa-calendar"></i> <?= e($p['period_label']) ?></span><?php endif; ?>
                            <?php if ($p['location']): ?><span><i class="fas fa-map-marker-alt"></i> <?= e($p['location']) ?></span><?php endif; ?>
                        </div>
                        <a href="<?= e(url('/actions/' . $p['slug'])) ?>" class="btn btn-outline">Voir le projet</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="<?= e(url('/actions')) ?>" class="btn btn-secondary">
                    Voir tous nos projets <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <?php if ($events !== []): ?>
    <!-- Prochains événements (dynamique) -->
    <section class="section events">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Prochains Événements</h2>
                <p class="section-subtitle">Rejoignez-nous sur le terrain</p>
            </div>
            <div class="events-grid">
                <?php foreach ($events as $ev): ?>
                <article class="event-card">
                    <div class="event-date">
                        <span class="day"><?= e(date('d', strtotime($ev['starts_at']))) ?></span>
                        <span class="month"><?= e(fr_month_short($ev['starts_at'])) ?></span>
                    </div>
                    <div class="event-body">
                        <h3><a href="<?= e(url('/evenements/' . $ev['slug'])) ?>"><?= e($ev['title']) ?></a></h3>
                        <p><?= e($ev['summary']) ?></p>
                        <?php if ($ev['location']): ?><span class="event-place"><i class="fas fa-map-marker-alt"></i> <?= e($ev['location']) ?></span><?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?= e(url('/evenements')) ?>" class="btn btn-outline">Tous les événements <i class="fas fa-calendar-alt"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Dernières actualités (dynamique) -->
    <section class="section news">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Dernières Actualités</h2>
                <p class="section-subtitle">Suivez nos actions sur le terrain au Mali</p>
            </div>

            <?php if ($articles === []): ?>
                <p class="empty-state">Aucune actualité pour le moment.</p>
            <?php else: ?>
            <div class="news-grid">
                <?php foreach ($articles as $a): $cat = App\Models\Taxonomy::ARTICLE_CATEGORIES[$a['category']] ?? null; ?>
                <article class="news-card">
                    <div class="news-image">
                        <img src="<?= e(upload_url($a['image'])) ?>" alt="<?= e($a['title']) ?>" loading="lazy">
                        <div class="news-date">
                            <span class="day"><?= e(date('d', strtotime($a['published_at']))) ?></span>
                            <span class="month"><?= e(fr_month_short($a['published_at'])) ?></span>
                        </div>
                    </div>
                    <div class="news-content">
                        <?php if ($cat): ?><span class="news-category"><?= e($cat['label']) ?></span><?php endif; ?>
                        <h3><a href="<?= e(url('/actualites/' . $a['slug'])) ?>"><?= e($a['title']) ?></a></h3>
                        <p><?= e($a['excerpt']) ?></p>
                        <div class="news-footer">
                            <span><i class="far fa-clock"></i> <?= (int) $a['read_minutes'] ?> min de lecture</span>
                            <a href="<?= e(url('/actualites/' . $a['slug'])) ?>" class="read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="<?= e(url('/actualites')) ?>" class="btn btn-outline">
                    Voir toutes les actualités <i class="fas fa-newspaper"></i>
                </a>
            </div>
        </div>
    </section>
