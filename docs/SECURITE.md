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

## Limites honnêtes
- L'adresse secrète est un **complément**, pas une protection à elle seule : le mot de passe et la 2FA restent l'essentiel.
- Sans 2FA, un mot de passe volé donne accès à l'admin : activez‑la pour **tous** les comptes.
- Perte du téléphone + des codes de secours : un autre administrateur retire la 2FA (*Utilisateurs → Modifier*).
- Si `app_key` change, les clés 2FA enregistrées deviennent illisibles : ne la changez pas après usage.
- Le verrouillage anti‑force‑brute bloque aussi le bon mot de passe pendant 15 min (compromis voulu).
- À faire vous‑même : sauvegardes régulières de la base (phpMyAdmin → Exporter), mises à jour de PHP côté hébergeur.
