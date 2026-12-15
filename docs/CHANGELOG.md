# Journal des changements

## Version actuelle
- Refonte design : palette bleu + vert émeraude (plus aucune couleur orange/corail), boutons unifiés, navigation épurée (6 liens + « Soutenir » + FR/EN), menu mobile sans dépendance d'icônes.
- Anglais complet : interface, formulaires, messages d'erreur, dates, et champs « version anglaise » pour projets, actualités, événements, équipe, documents (repli sur le français avec avis).
- Éditeur de texte riche intégré (titres, gras, italique, souligné, listes, alignement, citations, encadrés, liens, images) ; HTML re-nettoyé par liste blanche (`HtmlSanitizer`).
- Aperçu fidèle du brouillon (page publique réelle, sans rien enregistrer, FR ou EN).
- Documents déplacés dans « Qui sommes-nous ? » (`/documents` redirige) ; aucun document supprimé.
- Migration `005_version_anglaise.sql`.

## Version précédente (2)
- Sécurité : sauvegarde SQL téléchargeable, 2FA obligatoire pour les administrateurs, journal d'activité, photos de bandeau hébergées localement (CSP plus stricte).
- Fonctionnalités : bibliothèque de documents, indicateurs de suivi‑évaluation par projet, galeries photo, équipe gérée depuis l'admin, page « Soutenir » (Orange/Moov Money, banque), bouton WhatsApp, compteurs de l'accueil modifiables, interface en anglais (`/en`).
- Confort admin : aperçu avant publication, publication programmée (actualités), export CSV, suivi des messages (statut + note), texte mis en forme sécurisé.
- Qualité : balises Open Graph / hreflang, miniatures d'images, `tests/features-local.sh` et `tests/comfort-local.sh`.

## Version précédente
- Retour à l'identité visuelle de l'ancien site : palette bleu #2A6B84 / corail / turquoise, Poppins + Inter, photos de bandeau d'origine, centralisées dans `theme.css`.
- Admin aux couleurs du site (menu bleu, accents corail et turquoise, logo ADCP).
- Admin caché : adresse secrète configurable (`admin_path`) ; `/admin` répond 404.
- Double authentification (TOTP) + codes de secours + réinitialisation par un administrateur.
- Statistiques de fréquentation sans cookie ni IP (page admin + résumé sur le tableau de bord).
- `robots.txt`, `sitemap.xml` dynamique, `docs/`, `tests/run.sh`, migrations SQL.

## Avant
- Base de données, espace admin multi‑comptes avec rôles, routeur MVC, protections de sécurité, design responsive.
