<?php
    $title = 'actualite';
    require 'header.php'
?>
<!-- Hero Section -->
<section class="news-hero">
    <div class="container">
        <h1>Actualités de l'ADCP</h1>
        <p>Suivez nos actions de développement et de consolidation de la paix au Mali. Retrouvez nos dernières activités, rapports et témoignages du terrain.</p>
    </div>
</section>

<!-- Navigation des catégories -->
<section class="news-categories">
    <div class="container categories-container">
        <h3>Filtrer par catégorie :</h3>
        <div class="categories-buttons">
            <button class="category-filter active" data-filter="all">
                <i class="fas fa-newspaper"></i> Toutes les actualités
            </button>
            <button class="category-filter" data-filter="securite">
                <i class="fas fa-shield-alt"></i> Sécurité & Paix
            </button>
            <button class="category-filter" data-filter="projet">
                <i class="fas fa-project-diagram"></i> Projets
            </button>
            <button class="category-filter" data-filter="temoignage">
                <i class="fas fa-comment"></i> Témoignages
            </button>
            <button class="category-filter" data-filter="rapport">
                <i class="fas fa-file-alt"></i> Rapports
            </button>
            <button class="category-filter" data-filter="partenariat">
                <i class="fas fa-handshake"></i> Partenariats
            </button>
        </div>
    </div>
</section>

<!-- Contenu principal avec sidebar -->
<section class="news-section">
    <div class="container sidebar-container">
        <!-- Contenu principal -->
        <div class="main-content">
            <!-- Article vedette -->
            <div class="featured-article fade-in">
                <div class="featured-content">
                    <div class="featured-image">
                        <img src="Photo/radio.jpg" alt="Émission radio sur la sécurité">
                    </div>
                    <div class="featured-text">
                        <span class="featured-badge">Projet PARTAGE</span>
                        <h2 class="featured-title">
                            <a href="single-news.php?id=1">Émission radio sur la prévention des risques avec Radio Mayaa</a>
                        </h2>
                        <p class="featured-excerpt">
                            Dans le cadre du projet PARTAGE, l'ADCP a produit une émission spéciale et deux spots radiophoniques en français et bambara pour sensibiliser les populations aux risques sécuritaires dans la région de Ségou.
                        </p>
                        <div class="featured-meta">
                            <div class="meta-item">
                                <i class="far fa-calendar"></i>
                                <span>09 décembre 2025</span>
                            </div>
                            <div class="meta-item">
                                <i class="far fa-clock"></i>
                                <span>4 min de lecture</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Ségou, Mali</span>
                            </div>
                        </div>
                        <a href="single-news.php?id=1" class="btn btn-primary">
                            <i class="fas fa-book-open"></i> Lire l'article complet
                        </a>
                    </div>
                </div>
            </div>

            <!-- Grille des articles -->
            <div class="news-grid" id="newsGrid">
                <!-- Article 1 -->
                <article class="article-card" data-category="securite">
                    <div class="article-image-container">
                        <img src="Photo/jeunesse.jpg" alt="Forum jeunes Sébougou" class="article-image">
                        <div class="article-date">
                            <span class="day">08</span>
                            <span class="month">Déc</span>
                        </div>
                        <span class="article-category securite">Sécurité & Paix</span>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="single-news.php?id=2">Forum jeunes pour la prévention des risques à Sébougou</a>
                        </h3>
                        <p class="article-excerpt">
                            25 jeunes hommes et femmes ont participé à un forum communautaire sur la gestion des risques sécuritaires organisé par l'ADCP dans la commune de Sébougou.
                        </p>
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Sébougou, Mali</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span>Par la Direction ADCP</span>
                            </div>
                        </div>
                        <div class="article-actions">
                            <span class="read-time">
                                <i class="far fa-clock"></i> 3 min
                            </span>
                            <a href="single-news.php?id=2" class="btn-read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Article 2 -->
                <article class="article-card" data-category="projet">
                    <div class="article-image-container">
                        <img src="Photo/materiels.jpg" alt="Matériel de sécurité" class="article-image">
                        <div class="article-date">
                            <span class="day">03</span>
                            <span class="month">Déc</span>
                        </div>
                        <span class="article-category projet">Projets</span>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="single-news.php?id=3">Acquisition de matériel de sécurité pour l'ADCP</a>
                        </h3>
                        <p class="article-excerpt">
                            Dans le cadre du renforcement de ses capacités, l'ADCP a acquis et installé du matériel de sécurité essentiel : gilets, torches, extincteurs et barbelés pour la protection de son bureau.
                        </p>
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Siège ADCP, Sébougou</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span>Par Aminata Diakité (RAF)</span>
                            </div>
                        </div>
                        <div class="article-actions">
                            <span class="read-time">
                                <i class="far fa-clock"></i> 4 min
                            </span>
                            <a href="single-news.php?id=3" class="btn-read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Article 3 -->
                <article class="article-card" data-category="rapport">
                    <div class="article-image-container">
                        <img src="Photo/acord-cadre.png" alt="Signature accord-cadre" class="article-image">
                        <div class="article-date">
                            <span class="day">18</span>
                            <span class="month">Sep</span>
                        </div>
                        <span class="article-category rapport">Rapports</span>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="single-news.php?id=4">Signature de l'Accord-cadre N°0.0.2.1.8.5 avec l'État malien</a>
                        </h3>
                        <p class="article-excerpt">
                            Le Président Mohamed AG ABDALLAH a signé l'Accord-cadre officiel avec le Ministère de l'Administration Territoriale et de la Décentralisation, renforçant le statut de l'ADCP comme ONG partenaire de l'État.
                        </p>
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Bamako, Mali</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span>Communiqué officiel</span>
                            </div>
                        </div>
                        <div class="article-actions">
                            <span class="read-time">
                                <i class="far fa-clock"></i> 5 min
                            </span>
                            <a href="single-news.php?id=4" class="btn-read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Article 4 -->
                <article class="article-card" data-category="partenariat">
                    <div class="article-image-container">
                        <img src="Photo/Prise-de-resques.jpeg" alt="Partenariat UE" class="article-image">
                        <div class="article-date">
                            <span class="day">15</span>
                            <span class="month">Oct</span>
                        </div>
                        <span class="article-category partenariat">Partenariats</span>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="single-news.php?id=5">Lancement du projet PARTAGE Sur la gestion des Risque et securité</a>
                        </h3>
                        <p class="article-excerpt">
                            L'ADCP rejoint lùtelier de Renforcemeent des capacités et mise en place du comité interne de gestion des risques et de sécurité de l'ADCP.
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Région de Ségou</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span>Par Fadimata Wallet Abdallah</span>
                            </div>
                        </div>
                        <div class="article-actions">
                            <span class="read-time">
                                <i class="far fa-clock"></i> 4 min
                            </span>
                            <a href="single-news.php?id=5" class="btn-read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Article 5 -->
                <article class="article-card" data-category="temoignage">
                    <div class="article-image-container">
                        <img src="" alt="Témoignage d'un jeune" class="article-image">
                        <div class="article-date">
                            <span class="day">10</span>
                            <span class="month">Déc</span>
                        </div>
                        <span class="article-category temoignage">Témoignage</span>
                    </div>
                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="single-news.php?id=6">"Le forum nous a ouvert les yeux" - Témoignage d'un jeune participant</a>
                        </h3>
                        <p class="article-excerpt">
                            Moussa, 22 ans, partage son expérience du forum sur la prévention des risques organisé par l'ADCP et comment cette formation a changé sa perception de la sécurité communautaire.
                        </p>
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Sébougou, Mali</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span>Témoignage</span>
                            </div>
                        </div>
                        <div class="article-actions">
                            <span class="read-time">
                                <i class="far fa-clock"></i> 3 min
                            </span>
                            <a href="single-news.php?id=6" class="btn-read-more">
                                Lire la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Article 6 -->
            </div>

            <!-- Pagination -->
            <div class="news-pagination">
                <a href="#" class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <!-- Recherche -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Rechercher</h3>
                <form class="search-form">
                    <input type="text" class="search-input" placeholder="Mot-clé, sujet...">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- Catégories -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Catégories</h3>
                <ul class="categories-list">
                    <li>
                        <a href="news.php?category=securite">
                            <span>Sécurité & Paix</span>
                            <span class="category-count">8</span>
                        </a>
                    </li>
                    <li>
                        <a href="news.php?category=projet">
                            <span>Projets</span>
                            <span class="category-count">6</span>
                        </a>
                    </li>
                    <li>
                        <a href="news.php?category=temoignage">
                            <span>Témoignages</span>
                            <span class="category-count">4</span>
                        </a>
                    </li>
                    <li>
                        <a href="news.php?category=rapport">
                            <span>Rapports</span>
                            <span class="category-count">5</span>
                        </a>
                    </li>
                    <li>
                        <a href="news.php?category=partenariat">
                            <span>Partenariats</span>
                            <span class="category-count">3</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Archives -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Archives</h3>
                <ul class="archive-list">
                    <li><a href="news.php?month=2025-12">Décembre 2025</a></li>
                    <li><a href="news.php?month=2025-11">Novembre 2025</a></li>
                    <li><a href="news.php?month=2025-10">Octobre 2025</a></li>
                    <li><a href="news.php?month=2025-09">Septembre 2025</a></li>
                    <li><a href="news.php?month=2025-08">Août 2025</a></li>
                    <li><a href="news.php?year=2024">Voir 2024</a></li>
                </ul>
            </div>

            <!-- Articles populaires -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Articles populaires</h3>
                <ul class="popular-articles">
                    <li class="popular-article">
                        <div class="popular-image">
                            <img src="Photo/radio.jpg" alt="Radio Mayaa">
                        </div>
                        <div class="popular-content">
                            <h4><a href="single-news.php?id=1">Émission radio sur la sécurité</a></h4>
                            <div class="popular-meta">09 déc 2025</div>
                        </div>
                    </li>
                    <li class="popular-article">
                        <div class="popular-image">
                            <img src="Photo/cohesion.jpg" alt="Forum jeunes">
                        </div>
                        <div class="popular-content">
                            <h4><a href="single-news.php?id=2">Forum jeunes Sébougou</a></h4>
                            <div class="popular-meta">08 déc 2025</div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Documents officiels -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Documents officiels</h3>
                <ul class="documents-list">
                    <li>
                        <i class="fas fa-file-pdf"></i>
                        <a href="documents/accord-cadre.pdf" target="_blank">Accord-cadre N°0.0.2.1.8.5</a>
                    </li>
                    <li>
                        <i class="fas fa-file-alt"></i>
                        <a href="documents/rapport-activite-2025.pdf" target="_blank">Rapport d'activités 2025</a>
                    </li>
                    <li>
                        <i class="fas fa-chart-line"></i>
                        <a href="documents/rapport-projet-partage.pdf" target="_blank">Rapport projet PARTAGE</a>
                    </li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<!-- CTA -->
<section class="cta-donate">
    <div class="container">
        <div class="cta-content">
            <h2>Intéressé par nos actions ?</h2>
            <p>Contactez-nous pour en savoir plus sur nos projets de développement et de consolidation de la paix au Mali.</p>
            <a href="contact.php" class="btn btn-primary btn-lg">
                <i class="fas fa-envelope"></i> Nous contacter
            </a>
        </div>
    </div>
</section>

<?php require 'footer.php'; ?>


<script>
    // Script spécifique à la page "Actualités"
    document.addEventListener('DOMContentLoaded', function() {
        // Filtrage des articles par catégorie
        const filterButtons = document.querySelectorAll('.category-filter');
        const articles = document.querySelectorAll('.article-card');
        const featuredArticle = document.querySelector('.featured-article');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Retirer la classe active de tous les boutons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                // Gérer l'article vedette
                if (filter === 'all') {
                    featuredArticle.style.display = 'block';
                } else {
                    featuredArticle.style.display = 'none';
                }
                
                // Filtrer les articles
                articles.forEach(article => {
                    const category = article.getAttribute('data-category');
                    
                    if (filter === 'all' || category === filter) {
                        article.style.display = 'block';
                        setTimeout(() => {
                            article.style.opacity = '1';
                            article.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        article.style.opacity = '0';
                        article.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            article.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
        
        // Animation au scroll pour les articles
        const articleObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    articleObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        // Appliquer l'animation aux articles
        articles.forEach(article => {
            article.style.opacity = '0';
            article.style.transform = 'translateY(20px)';
            article.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            articleObserver.observe(article);
        });
        
        // Animation pour l'article vedette
        if (featuredArticle) {
            featuredArticle.style.opacity = '0';
            featuredArticle.style.transform = 'translateY(30px)';
            featuredArticle.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            
            const featuredObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        featuredObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            
            featuredObserver.observe(featuredArticle);
        }
        
        // Simulation de pagination
        const pageButtons = document.querySelectorAll('.page-btn:not(.disabled):not(.active)');
        pageButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!this.classList.contains('disabled') && !this.classList.contains('active')) {
                    e.preventDefault();
                    
                    // Simulation de chargement
                    const newsGrid = document.getElementById('newsGrid');
                    newsGrid.style.opacity = '0.5';
                    
                    // Retirer active de tous les boutons
                    document.querySelectorAll('.page-btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    
                    // Ajouter active au bouton cliqué
                    this.classList.add('active');
                    
                    setTimeout(() => {
                        newsGrid.style.opacity = '1';
                        // Ici, normalement tu chargerais les nouvelles données
                    }, 500);
                }
            });
        });
        
        // Recherche
        const searchForm = document.querySelector('.search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const searchInput = this.querySelector('.search-input');
                const searchTerm = searchInput.value.trim();
                
                if (searchTerm) {
                    alert(`Recherche pour : "${searchTerm}"\n\nDans une version réelle, cette recherche enverrait une requête au serveur.`);
                    searchInput.value = '';
                }
            });
        }
        
        // Animation pour les widgets de la sidebar
        const sidebarObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateX(0)';
                    }, index * 100);
                    sidebarObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        // Appliquer l'animation aux widgets
        document.querySelectorAll('.sidebar-widget').forEach(widget => {
            widget.style.opacity = '0';
            widget.style.transform = 'translateX(20px)';
            widget.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            sidebarObserver.observe(widget);
        });
        
        // Téléchargement de documents
        document.querySelectorAll('.documents-list a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Simulation de téléchargement
                const fileName = this.textContent;
                alert(`Téléchargement du document : ${fileName}\n\nDans une version réelle, le fichier commencerait à télécharger.`);
            });
        });
    });
</script>
</body>
</html>