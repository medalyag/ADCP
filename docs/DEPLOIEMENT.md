# Déploiement sur InfinityFree

## 1. Première installation
1. Panneau InfinityFree → **MySQL Databases** : créez une base, notez hôte, nom, utilisateur, mot de passe.
2. phpMyAdmin → importez `database/schema.sql`, puis (facultatif) `database/seed.sql` (contenu de départ).
3. Copiez `config/config.example.php` en `config/config.php` et remplissez :
   - `db` : les identifiants de l'étape 1 ;
   - `admin_path` : **adresse secrète de l'admin**, 10 à 60 caractères `a-z 0-9 -` (ex. `gestion-k7q2m9x4vb`) ;
   - `setup_token` et `app_key` : deux longues valeurs aléatoires (40 caractères ou plus) ;
   - `site_url` : l'adresse publique du site (pour `sitemap.xml`) ;
   - `force_https` : `true` une fois le certificat SSL actif.
   Générer une valeur aléatoire : `php -r "echo bin2hex(random_bytes(24));"`
4. Envoyez **tous** les fichiers dans `htdocs/` (y compris le fichier caché `.htaccess` et `uploads/.htaccess`), plus vos dossiers `Photo/` et `documents/`.
5. Ouvrez `https://votre-site/<admin_path>/setup`, créez le premier administrateur avec le `setup_token`.
6. Connectez-vous, puis activez la double authentification (menu *Mon compte*) et **notez les codes de secours**.

## 2. Vérifications obligatoires après l'envoi
Ces adresses doivent répondre **403 ou 404** : `/config/config.php`, `/app/bootstrap.php`, `/database/schema.sql`, `/README.md`, `/docs/DEPLOIEMENT.md`, `/admin`.
Lancez aussi : `BASE=https://votre-site ADMIN_PATH=votre-secret bash tests/run.sh` (voir `tests/run.sh`).

## 3. Mise à jour d'un site déjà en ligne
Envoyez les fichiers modifiés. **En local (ligne de commande)** : `php tools/migrate.php` applique les migrations avec les identifiants de `config/config.php` (une seule fois chacune, sans client `mysql`). **Sur InfinityFree** : exécutez dans phpMyAdmin (onglet SQL), dans l'ordre, les migrations de `database/migrations/` pas encore appliquées :
- `001_double_authentification.sql` — colonnes 2FA des comptes ;
- `002_statistiques_frequentation.sql` — table des statistiques ;
- `003_fonctionnalites.sql` — paramètres, documents, indicateurs, galerie, équipe ;
- `004_suivi_messages.sql` — statut et note interne des messages.
Puis dans l'admin : **Paramètres** (compteurs de l'accueil, WhatsApp, page « Soutenir »), **Utilisateurs** (activez la 2FA : elle est obligatoire pour les administrateurs).
**Photos de bandeau** : en local, `php tools/fetch-hero-images.php` télécharge les 5 photos dans `assets/img/hero/` ; envoyez ce dossier sur le serveur (sans elles, le bandeau est un dégradé bleu).
Ajoutez `admin_path` et `site_url` dans `config/config.php`. Sans `admin_path`, l'admin reste à `/admin` (déconseillé).

## 4. Limites d'InfinityFree
Pas de SSH ni de Composer ; `mail()` est bloqué (les messages du formulaire arrivent dans l'admin, aucun email n'est envoyé).
Les photos de bandeau viennent d'Unsplash (comme l'ancien site) : pour vous en passer, changez les variables `--hero-*` dans `assets/css/theme.css`.

## Après une mise à jour de sécurité
1. `git pull`, puis `php tools/migrate.php` (ou, dans phpMyAdmin, importez `database/migrations/006_session_epoch.sql`).
2. Chaque compte (admin **et** éditeur) devra activer la double authentification à sa prochaine connexion.
3. `trusted_proxies` : laissez `[]` sur InfinityFree. Vérifiez après déploiement que le journal d'activité distingue bien deux visiteurs d'adresses différentes ; sinon contactez l'hébergeur.

## Liste de contrôle après déploiement
- `/config/config.php`, `/storage/`, `/database/`, `/.git/` : réponse 403 ou 404.
- `/admin` : 404 (seule l'adresse secrète fonctionne).
- `env` = `production`, `force_https` = `true`, `require_2fa` = `true`.
- `admin_path`, `setup_token`, `app_key` : longs, différents entre eux, jamais partagés.
- 2FA active sur tous les comptes ; compte MySQL limité à ce site.
- Une sauvegarde récente conservée hors du site ; `tests/run.sh` réussit contre le site déployé.
