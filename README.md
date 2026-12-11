# Site de l'ADCP

Site de l'Association pour le Développement et la Consolidation de la Paix.
PHP natif (8.0+), MySQL, architecture MVC avec routeur. Compatible InfinityFree.

## Structure

```
index.php            point d'entrée unique (routeur)
.htaccess            réécriture d'URL + blocage des dossiers internes
app/                 code du site (inaccessible depuis le web)
  Core/              routeur, base de données, sessions, CSRF, auth, upload, validation
  Controllers/       pages publiques  +  Admin/ (espace d'administration)
  Models/            accès aux données
  Views/             gabarits HTML
  routes.php         toutes les adresses du site
config/              config.example.php (modèle) — config.php n'est JAMAIS publié
database/            schema.sql (tables) et seed.sql (contenu repris de l'ancien site)
storage/             journaux d'erreurs et sessions (inaccessible depuis le web)
uploads/             images envoyées depuis l'admin (aucun script ne peut s'y exécuter)
assets/              css/ (design), js/, img/
tools/               dev-router.php : serveur de test local (php -S 127.0.0.1:8000 tools/dev-router.php)
```

## Adresses

Public : `/`, `/a-propos`, `/actions`, `/actions/{slug}`, `/actualites`, `/actualites/{slug}`,
`/evenements`, `/evenements/{slug}`, `/contact`, `/partenariat`.
Admin : `/admin` (projets, événements, actualités, messages, offres de partenariat, utilisateurs).

## Installation sur InfinityFree

1. **Base de données** : panneau InfinityFree > MySQL Databases > créer une base. Notez l'hôte (`sqlXXX.infinityfree.com`), le nom, l'utilisateur et le mot de passe.
2. **phpMyAdmin** : importez `database/schema.sql`, puis `database/seed.sql` (contenu actuel du site).
3. **Configuration** : copiez `config/config.example.php` en `config/config.php` et remplissez-le.
   - `setup_token` et `app_key` : deux longues valeurs aléatoires différentes (40 caractères ou plus).
   - `force_https` : `true` une fois le certificat SSL gratuit activé.
4. **Fichiers** : envoyez TOUT le contenu du projet dans le dossier `htdocs/` (FTP ou gestionnaire de fichiers), **y compris les fichiers cachés `.htaccess`** (racine, `app/`, `config/`, `database/`, `storage/`, `uploads/`).
5. **Images** : le design (`assets/css/`, `assets/js/main.js`) est inclus dans le dépôt. Il ne reste à copier que vos dossiers de photos `Photo/` et `documents/` (non versionnés), s'ils servent encore. Les images des projets, actualités et événements se téléversent désormais depuis l'admin.
6. **Premier administrateur** : ouvrez `https://votre-site/admin/setup`, entrez le jeton `setup_token` et créez votre compte. Cette page disparaît ensuite d'elle-même.
7. **Vérification obligatoire** : ouvrez `https://votre-site/config/config.php`, `https://votre-site/app/bootstrap.php` et `https://votre-site/database/schema.sql`. Chacune doit afficher « Forbidden » (403). Si l'une s'affiche, **ne mettez pas le site en ligne** et vérifiez que les `.htaccess` ont bien été envoyés.

## Sécurité mise en place

- Requêtes SQL toutes préparées (PDO), aucune concaténation de données utilisateur.
- Tout texte affiché est échappé (`e()`) : pas de HTML libre, donc pas de XSS stocké.
- Jeton CSRF + vérification de l'origine sur tous les formulaires POST.
- Mots de passe hachés (bcrypt coût 12), 12 caractères minimum, verrouillage après 5 échecs / 15 min, message identique que l'email existe ou non.
- Session : cookie HttpOnly, SameSite, Secure en HTTPS, régénérée à la connexion, expiration (30 min d'inactivité, 8 h maximum), liée au navigateur.
- Rôles : `admin` (tout, dont les comptes) et `editor` (contenus, messages, offres). Un compte désactivé est coupé immédiatement.
- Upload : type vérifié sur le contenu, image ré-encodée (tout code caché est détruit), nom aléatoire, 3 Mo maximum, exécution de scripts interdite dans `uploads/`.
- Formulaires publics : champ piège, délai minimum, limite d'envois par IP. Les IP ne sont jamais stockées en clair.
- En-têtes : CSP stricte (aucun JavaScript intégré), HSTS, X-Frame-Options, nosniff, Referrer-Policy.
- Aucune erreur technique affichée aux visiteurs ; elles vont dans `storage/logs/`.
- Journal d'audit des actions sensibles (table `audit_log`).

## À savoir

- Aucun e-mail n'est envoyé (la fonction `mail()` est bloquée par InfinityFree). Les messages et offres arrivent dans l'admin, avec un compteur de non-lus.
- Le texte des actualités/projets est du texte brut : deux sauts de ligne = nouveau paragraphe.
- Sauvegardez régulièrement la base via phpMyAdmin (Exporter).

## Design

Tout se règle dans les variables en tête de `assets/css/style.css` (couleurs `--indigo-*`, `--gold`, polices, espacements). Le motif géométrique du bandeau et du pied de page est défini une seule fois (`--pattern`). Le contenu ne dépend jamais de JavaScript pour s'afficher.
