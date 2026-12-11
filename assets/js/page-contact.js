/* Formulaire de contact / partenariat : confort d'utilisation uniquement.
   La vraie validation est faite côté serveur. */
document.addEventListener('DOMContentLoaded', function () {
    // Efface l'état d'erreur dès que l'utilisateur corrige un champ
    document.querySelectorAll('form .form-control').forEach(function (input) {
        input.addEventListener('input', function () {
            input.classList.remove('error');
            var msg = input.closest('.form-group') && input.closest('.form-group').querySelector('.error-message');
            if (msg) { msg.textContent = ''; }
        });
    });

    // Empêche le double envoi
    document.querySelectorAll('#contactForm, #partnershipForm').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();
                return;
            }
            var btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Envoi en cours...';
            }
        });
    });

    // FAQ (accordéon)
    var faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(function (item) {
        var q = item.querySelector('.faq-question');
        if (!q) { return; }
        q.addEventListener('click', function () {
            faqItems.forEach(function (other) {
                if (other !== item) { other.classList.remove('active'); }
            });
            item.classList.toggle('active');
        });
    });
});
