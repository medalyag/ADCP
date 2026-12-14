# Site de l'ADCP

Site de l'Association pour le Développement et la Consolidation de la Paix (Sébougou, Ségou, Mali).
PHP natif (8.0+), MySQL/MariaDB, architecture MVC avec routeur. Compatible InfinityFree.

## En bref
- **Site public** : accueil, qui sommes-nous, actions/projets, actualités, événements, contact, partenariat.
- **Administration cachée** : adresse secrète (`admin_path`), comptes avec rôles (admin / éditeur), double authentification, gestion des projets, événements, actualités, messages, offres de partenariat.
- **Contenus** : documents, indicateurs de suivi‑évaluation, galeries photo, équipe, page « Soutenir », version anglaise (`/en`, interface seulement).
- **Statistiques de fréquentation** sans cookie ni IP, dans l'admin.
- **Design** : palette et polices dans un seul fichier, `assets/css/theme.css`.

## Documentation
| Fichier | Contenu |
|---|---|
| [docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md) | Installation et mise à jour sur InfinityFree, vérifications |
| [docs/SECURITE.md](docs/SECURITE.md) | Protections en place et limites |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Organisation du code |
| [docs/CHANGELOG.md](docs/CHANGELOG.md) | Historique |

## Tester en local
```bash
cp config/config.example.php config/config.php      # puis remplir (base MySQL locale, admin_path…)
mysql -u root -p ma_base < database/schema.sql
php -S 127.0.0.1:8000 tools/dev-router.php
BASE=http://127.0.0.1:8000 ADMIN_PATH=votre-secret bash tests/run.sh
```
Le premier administrateur se crée sur `/<admin_path>/setup` (jeton `setup_token` de la configuration).

## Règles à ne jamais oublier
- `config/config.php` n'est **jamais** publié (ignoré par Git) ; ne partagez jamais `admin_path`, `setup_token` ni `app_key`.
- Activez la double authentification pour tous les comptes et faites des sauvegardes régulières de la base.
- Après chaque envoi sur le serveur, vérifiez que `/config/config.php` et `/app/bootstrap.php` répondent 403 ou 404.
