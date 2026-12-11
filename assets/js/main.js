/* ADCP : menu mobile et compteurs d'accueil. Aucune dépendance. */
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('menuToggle');
    var menu = document.getElementById('navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('active');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        menu.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                menu.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { menu.classList.remove('active'); toggle.setAttribute('aria-expanded', 'false'); }
        });
    }

    // Compteurs : le chiffre final est écrit dans la page pour les lecteurs sans JavaScript
    var counters = document.querySelectorAll('.stat-number[data-count]');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    counters.forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        el.textContent = target.toLocaleString('fr-FR'); // valeur finale par défaut, jamais « 0 » figé
        if (reduce || !('IntersectionObserver' in window)) { el.textContent = target.toLocaleString('fr-FR'); return; }
        el.textContent = '0';
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) { return; }
                obs.disconnect();
                var start = null;
                (function step(ts) {
                    if (start === null) { start = ts; }
                    var p = Math.min((ts - start) / 1400, 1);
                    el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString('fr-FR');
                    if (p < 1) { requestAnimationFrame(step); }
                })(performance.now());
            });
        }, { threshold: 0.4 });
        obs.observe(el);
    });
});
