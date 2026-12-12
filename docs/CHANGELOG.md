# Journal des changements

## Version actuelle
- Retour à l'identité visuelle de l'ancien site : palette bleu #2A6B84 / corail / turquoise, Poppins + Inter, photos de bandeau d'origine, centralisées dans `theme.css`.
- Admin aux couleurs du site (menu bleu, accents corail et turquoise, logo ADCP).
- Admin caché : adresse secrète configurable (`admin_path`) ; `/admin` répond 404.
- Double authentification (TOTP) + codes de secours + réinitialisation par un administrateur.
- Statistiques de fréquentation sans cookie ni IP (page admin + résumé sur le tableau de bord).
- `robots.txt`, `sitemap.xml` dynamique, `docs/`, `tests/run.sh`, migrations SQL.

## Avant
- Base de données, espace admin multi‑comptes avec rôles, routeur MVC, protections de sécurité, design responsive.
