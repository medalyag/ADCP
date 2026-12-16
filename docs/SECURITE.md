# Sécurité — ce qui est en place

| Menace | Protection |
|---|---|
| Injection SQL | PDO, requêtes préparées uniquement ; listes blanches pour les colonnes |
| XSS | Tout affichage passe par `e()` ; le texte libre ne peut contenir aucun HTML ; CSP stricte sans script en ligne |
| CSRF | Jeton sur chaque POST + contrôle de l'en-tête Origin/Referer |
| Vol de session | Cookie HttpOnly, SameSite=Lax, Secure en HTTPS ; régénération à la connexion ; expiration 30 min d'inactivité / 8 h ; liée au navigateur |
| Mots de passe | bcrypt coût 12, 12 caractères minimum ; temps de réponse constant |
| Force brute | 5 échecs/compte et 10/IP par 15 min ; idem pour les codes 2FA |
| Vol de mot de passe | **Double authentification TOTP** facultative (clé chiffrée AES‑256‑GCM, codes à usage unique, 8 codes de secours) |
| Découverte de l'admin | **Adresse secrète** (`admin_path`) : `/admin` répond 404 |
| Robots / spam | Champ piège, délai minimal, limite par IP, faux succès aux robots |
| Fichiers envoyés | Type vérifié, image ré‑encodée (GD), nom aléatoire, 3 Mo max, exécution PHP interdite dans `uploads/` |
| Accès aux fichiers internes | `.htaccess` : `app`, `config`, `database`, `storage`, `tests`, `tools`, `docs`, fichiers cachés et extensions sensibles interdits |
| Vie privée | IP jamais stockées en clair ; statistiques sans cookie, sans IP |
| Traçabilité | Journal `audit_log` (connexions, changements de comptes, 2FA) |

## Droits de la base de données (moindre privilège)
Sur InfinityFree, créez si possible un utilisateur MySQL dédié au site avec **seulement** SELECT, INSERT, UPDATE, DELETE sur sa base (pas DROP, ALTER, FILE, GRANT). Les migrations (`tools/migrate.php`, phpMyAdmin) se lancent avec un compte plus puissant, en local ou ponctuellement. Si l'hébergeur n'offre qu'un seul compte, gardez un mot de passe unique et long, jamais réutilisé.

## Changer `app_key` ou les mots de passe sans rien casser
1. `app_key` chiffre les clés 2FA. La changer rend ces clés illisibles : avant, **chaque administrateur** désactive sa 2FA (*Mon compte*), puis changez `app_key` (au moins 32 caractères aléatoires), puis chacun réactive la 2FA.
2. Mot de passe de la base : changez‑le chez l'hébergeur, puis mettez `config/config.php` à jour immédiatement.
3. En cas de fuite suspectée : changez les mots de passe des comptes, consultez *Activité*, faites une *Sauvegarde*, et réinitialisez `app_key` comme ci‑dessus.

## Documents, exports et sauvegardes
- Documents publics : PDF/Word/Excel validés sur leur contenu, stockés hors dossier public (`storage/documents/`), téléchargés en pièce jointe (jamais exécutés). N'y publiez rien de confidentiel.
- Exports CSV : les cellules commençant par `= + - @` sont neutralisées (injection de formules).
- Éditeur riche : le HTML envoyé est RECONSTRUIT par une liste blanche (`app/Core/HtmlSanitizer.php`) à l'enregistrement et à l'affichage : pas de script, iframe, formulaire, style en ligne, `on*=`, `javascript:` ni `data:` ; images limitées aux fichiers envoyés sur le site ; liens externes en `noopener nofollow`.
- Images de l'éditeur : mêmes contrôles que tout téléversement (type réel, ré‑encodage, nom aléatoire).
- La sauvegarde SQL contient les comptes et les messages : à conserver sur un appareil protégé.

## Correctifs de l'audit (décembre 2026)
- Anti-force brute : tentative comptée *avant* la vérification (`RateLimiter::attempt`), seuils : 10/IP, 5/e-mail+IP, 20/e-mail (15 min).
- Rôles : messages, offres de partenariat et leurs exports = `role:admin`. 2FA obligatoire pour tous (`require_2fa`).
- Sessions : colonne `users.session_epoch` ; incrémentée à chaque changement de mot de passe ou retrait de 2FA, ce qui invalide les autres sessions.
- Actions sensibles : mot de passe requis pour activer la 2FA et télécharger la sauvegarde ; mot de passe + code pour désactiver la 2FA (5 essais / 15 min).
- IP : `REMOTE_ADDR` uniquement, sauf proxy listé dans `trusted_proxies`.
- Tests : `tests/audit-local.sh`.

## Limites honnêtes
- L'adresse secrète est un **complément**, pas une protection à elle seule : le mot de passe et la 2FA restent l'essentiel.
- Sans 2FA, un mot de passe volé donne accès à l'admin : activez‑la pour **tous** les comptes.
- Perte du téléphone + des codes de secours : un autre administrateur retire la 2FA (*Utilisateurs → Modifier*).
- Si `app_key` change, les clés 2FA enregistrées deviennent illisibles : ne la changez pas après usage.
- Le verrouillage anti‑force‑brute bloque aussi le bon mot de passe pendant 15 min (compromis voulu).
- À faire vous‑même : sauvegardes régulières de la base (phpMyAdmin → Exporter), mises à jour de PHP côté hébergeur.
