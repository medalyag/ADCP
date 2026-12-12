# Architecture

PHP 8 natif, structure MVC maison, sans dépendance externe.

```
index.php              point d'entrée unique (toutes les URL passent ici)
app/Core/              noyau : Router, Request, Session, Csrf, Auth, Totp, TwoFactor, AdminPath, Analytics, Database, Validator, Uploader…
app/Controllers/       pages publiques ; Admin/ = espace d'administration
app/Models/            accès base de données (Project, Event, Article, Message, Partnership, User, Stats)
app/Views/             gabarits (layouts/, pages/, admin/)
app/routes.php         toutes les routes du site
config/                config.php (secret, ignoré par Git) et modèle
database/              schema.sql, seed.sql, migrations/
assets/css/theme.css   couleurs, polices, photos de bandeau : partagé par le site ET l'admin
assets/css/*.css       styles du site ; admin.css pour l'administration
storage/ uploads/      sessions, journaux, images envoyées (hors Git)
tests/run.sh           tests automatiques ; tools/dev-router.php = serveur de test local
```

**Admin caché** : le code utilise toujours `/admin/...` ; `AdminPath` traduit `/<admin_path>/...` en entrée et réécrit les liens en sortie (`url()`).
**Statistiques** : `Analytics` enregistre à la fin de la requête (jamais bloquant) ; `Stats` lit ; page `/<admin_path>/statistiques`.
**Changer le design** : modifiez uniquement `assets/css/theme.css`.
