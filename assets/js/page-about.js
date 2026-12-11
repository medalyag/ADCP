/* Extrait tel quel de about.php (le JS integre est interdit par la CSP) */
// Script spécifique à la page "Qui sommes-nous"
document.addEventListener('DOMContentLoaded', function() {
    // Animation des badges régionaux
    const regionTags = document.querySelectorAll('.region-tag');
    regionTags.forEach((tag, index) => {
        tag.style.opacity = '0';
        tag.style.transform = 'translateY(10px)';
        tag.style.transition = 'opacity 0.5s ease, transform 0.5s ease';

        setTimeout(() => {
            tag.style.opacity = '1';
            tag.style.transform = 'translateY(0)';
        }, 100 + index * 50);
    });

    // Animation au scroll pour les cartes
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    // Appliquer l'animation aux cartes de valeurs
    document.querySelectorAll('.value-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        fadeObserver.observe(card);
    });

    // Animation pour la timeline
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateX(0)';
            }
        });
    }, { threshold: 0.2 });

    // Appliquer l'animation aux éléments de timeline
    document.querySelectorAll('.timeline-content').forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-30px)';
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        timelineObserver.observe(item);
    });

    // Animation pour les membres de l'équipe
    const teamObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'scale(1)';
            }
        });
    }, { threshold: 0.2 });

    // Appliquer l'animation aux photos des membres
    document.querySelectorAll('.member-photo').forEach(photo => {
        photo.style.opacity = '0';
        photo.style.transform = 'scale(0.8)';
        photo.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        teamObserver.observe(photo);
    });
});
