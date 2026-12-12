#!/usr/bin/env bash
# Tests automatiques du site ADCP (HTTP uniquement, aucune modification de donnees).
#
# Usage :
#   BASE=http://127.0.0.1:8000 ADMIN_PATH=gestion-k7q2m9x4vb \
#   ADMIN_EMAIL=moi@exemple.org ADMIN_PASS='mon-mot-de-passe' bash tests/run.sh
#
# ADMIN_* est facultatif : sans lui, seuls les tests publics sont executes.
# Un compte AVEC double authentification ne peut pas etre teste ici : utilisez un compte sans 2FA.
# A lancer sur votre machine ou apres un deploiement. Ne lancez pas de tests de charge sur InfinityFree.
set -u
BASE="${BASE:-http://127.0.0.1:8000}"; ADMIN_PATH="${ADMIN_PATH:-admin}"
JAR="$(mktemp)"; PASS=0; FAIL=0
trap 'rm -f "$JAR"' EXIT

ok()   { PASS=$((PASS+1)); printf '  \033[32mOK\033[0m   %s\n' "$1"; }
ko()   { FAIL=$((FAIL+1)); printf '  \033[31mECHEC\033[0m %s\n' "$1"; }
code() { curl -s -o /dev/null -w '%{http_code}' "$@"; }
expect_code() { local want="$1" label="$2"; shift 2; local got; got="$(code "$@")"; [ "$got" = "$want" ] && ok "$label ($got)" || ko "$label : attendu $want, obtenu $got"; }
csrf() { curl -s -b "$JAR" -c "$JAR" "$1" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }

echo "== Pages publiques"
for p in / /a-propos /actions /actualites /evenements /contact /partenariat; do expect_code 200 "GET $p" "$BASE$p"; done
expect_code 404 "page inexistante" "$BASE/n-existe-pas"
expect_code 404 "article inexistant" "$BASE/actualites/n-existe-pas"
expect_code 405 "methode interdite (DELETE /)" -X DELETE "$BASE/"

echo "== En-tetes de securite"
H="$(curl -s -D - -o /dev/null "$BASE/")"
for h in "content-security-policy" "x-frame-options: deny" "x-content-type-options: nosniff" "referrer-policy" "permissions-policy"; do
  echo "$H" | grep -qi "$h" && ok "en-tete $h" || ko "en-tete $h absent"
done
echo "$H" | grep -qi "x-powered-by" && ko "X-Powered-By expose" || ok "X-Powered-By masque"

echo "== Fichiers sensibles inaccessibles"
for p in /config/config.php /config/config.example.php /app/bootstrap.php /database/schema.sql /storage/logs/php-error.log /.git/config /README.md /tools/dev-router.php /tests/run.sh; do
  c="$(code "$BASE$p")"; { [ "$c" = 403 ] || [ "$c" = 404 ]; } && ok "$p bloque ($c)" || ko "$p accessible ($c) !"
done
c="$(code --path-as-is "$BASE/../config/config.php")"; { [ "$c" = 403 ] || [ "$c" = 404 ] || [ "$c" = 400 ]; } && ok "traversee de dossier bloquee ($c)" || ko "traversee de dossier ($c)"

echo "== Administration cachee"
if [ "$ADMIN_PATH" != "admin" ]; then
  expect_code 404 "/admin n'existe pas" "$BASE/admin"
  expect_code 404 "/admin/login n'existe pas" "$BASE/admin/login"
fi
expect_code 200 "page de connexion a l'adresse secrete" "$BASE/$ADMIN_PATH/login"
expect_code 303 "tableau de bord sans session -> redirection" "$BASE/$ADMIN_PATH"
for p in projets utilisateurs statistiques messages; do expect_code 303 "/$p sans session -> redirection" "$BASE/$ADMIN_PATH/$p"; done
H="$(curl -s -D - -o /dev/null "$BASE/$ADMIN_PATH/login")"
echo "$H" | grep -qi "x-robots-tag: noindex" && ok "login non indexable" || ko "login indexable"

echo "== Protection CSRF et injections"
expect_code 419 "POST sans jeton CSRF" -X POST --form-string "x=1" "$BASE/contact"
expect_code 419 "login sans jeton CSRF" -X POST --form-string "email=a@b.c" --form-string "password=x" "$BASE/$ADMIN_PATH/login"
expect_code 200 "injection SQL dans la recherche" -G --data-urlencode "q=' OR 1=1 --" "$BASE/actualites"
expect_code 200 "categorie invalide ignoree" "$BASE/actualites?categorie=%27%3Bdrop%20table"
B="$(curl -s -G --data-urlencode 'q=<script>alert(1)</script>' "$BASE/actualites")"
echo "$B" | grep -q '<script>alert(1)</script>' && ko "XSS reflechi dans la recherche !" || ok "XSS echappe dans la recherche"

if [ -n "${ADMIN_EMAIL:-}" ] && [ -n "${ADMIN_PASS:-}" ]; then
  echo "== Connexion administrateur"
  T="$(csrf "$BASE/$ADMIN_PATH/login")"
  L="$(curl -s -b "$JAR" -c "$JAR" -o /dev/null -w '%{redirect_url}' --form-string "_csrf=$T" --form-string "email=$ADMIN_EMAIL" --form-string "password=mauvais-mot-de-passe-123" "$BASE/$ADMIN_PATH/login")"
  case "$L" in */login) ok "mauvais mot de passe refuse";; *) ko "mauvais mot de passe : redirection $L";; esac
  T="$(csrf "$BASE/$ADMIN_PATH/login")"
  L="$(curl -s -b "$JAR" -c "$JAR" -o /dev/null -w '%{redirect_url}' --form-string "_csrf=$T" --form-string "email=$ADMIN_EMAIL" --form-string "password=$ADMIN_PASS" "$BASE/$ADMIN_PATH/login")"
  case "$L" in */login) ko "connexion refusee (mot de passe ? verrouillage ?)";; */verification) ko "ce compte a la 2FA : utilisez un compte sans 2FA";; *) ok "connexion reussie";; esac
  for p in "" /projets /evenements /actualites /messages /partenariats /statistiques /compte; do expect_code 200 "admin $p" -b "$JAR" "$BASE/$ADMIN_PATH$p"; done
  H="$(curl -s -D - -o /dev/null -b "$JAR" "$BASE/$ADMIN_PATH")"
  echo "$H" | grep -qi "cache-control: no-store" && ok "pages admin non mises en cache" || ko "pages admin cachables"
  expect_code 200 "statistiques periode invalide ignoree" -b "$JAR" "$BASE/$ADMIN_PATH/statistiques?jours=1%20OR%201=1"
  expect_code 419 "POST admin sans CSRF" -b "$JAR" -X POST --form-string x=1 "$BASE/$ADMIN_PATH/projets"
  T="$(csrf "$BASE/$ADMIN_PATH/compte")"
  expect_code 303 "deconnexion" -b "$JAR" -c "$JAR" -X POST --form-string "_csrf=$T" "$BASE/$ADMIN_PATH/logout"
  expect_code 303 "apres deconnexion : acces refuse" -b "$JAR" "$BASE/$ADMIN_PATH"
else
  echo "== (tests administrateur ignores : ADMIN_EMAIL / ADMIN_PASS non fournis)"
fi

echo; echo "Resultat : $PASS reussis, $FAIL en echec"
[ "$FAIL" -eq 0 ]
