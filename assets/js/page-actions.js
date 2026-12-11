/* Extrait tel quel de actions.php (le JS integre est interdit par la CSP) */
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
