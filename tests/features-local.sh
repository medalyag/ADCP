#!/usr/bin/env bash
# Tests fonctionnels LOCAUX (ecrivent dans la base de test et utilisent le client mysql).
# NE JAMAIS lancer sur le site en ligne. Prerequis : base adcp_test, comptes de test, require_2fa_admins=false.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
mysql adcp_test -e 'delete from documents; delete from project_indicators; delete from gallery_images'
rm -f "$ROOT"/storage/documents/*.pdf
BASE=http://127.0.0.1:8098; A=$BASE/gestion-k7q2m9x4vb; J=$(mktemp); JE=$(mktemp)
P=0;F=0
ok(){ P=$((P+1)); echo "  OK   $1"; }; ko(){ F=$((F+1)); echo "  ECHEC $1"; }
code(){ curl -s -o /dev/null -w '%{http_code}' "$@"; }
exp(){ w=$1; l=$2; shift 2; g=$(code "$@"); [ "$g" = "$w" ] && ok "$l ($g)" || ko "$l: attendu $w, obtenu $g"; }
tok(){ curl -s -b $1 -c $1 "$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
login(){ T=$(tok $1 $A/login); curl -s -o /dev/null -b $1 -c $1 --form-string _csrf=$T --form-string email=$2 --form-string password='Test-Pass-2026x' $A/login; }
login $J admin@adcp.org; login $JE edith@adcp.org
cd "$(mktemp -d)"; cp "$OLDPWD/tests/fixtures/"* . 2>/dev/null
echo "== Pages"
for p in /soutenir /a-propos / /actions /evenements; do exp 200 "public $p" $BASE$p; done
for p in documents/nouveau documents equipe equipe/nouveau parametres projets/1/indicateurs projets/1/galerie evenements/1/galerie; do exp 200 "admin $p" -b $J $A/$p; done
exp 403 "editeur: parametres" -b $JE $A/parametres
exp 404 "galerie type invalide" -b $J $A/utilisateurs/1/galerie
exp 404 "galerie projet inexistant" -b $J $A/projets/99999/galerie
exp 303 "sans session: documents" $A/documents
exp 303 "sans session: galerie" $A/projets/1/galerie
exp 301 "ancienne adresse /documents redirigee" $BASE/documents
echo "== Parametres"
T=$(tok $J $A/parametres)
exp 419 "parametres sans CSRF" -b $J -X POST --form-string stat_regions=3 $A/parametres
exp 303 "parametres: valeur invalide" -b $J --form-string _csrf=$T --form-string stat_regions=abc $A/parametres
curl -s -b $J -c $J $A/parametres | grep -q "nombre entier" && ok "erreur affichee" || ko "erreur non affichee"
exp 303 "parametres valides" -b $J --form-string _csrf=$T --form-string stat_regions=7 --form-string stat_domains=10 --form-string stat_beneficiaries=12000 --form-string whatsapp_number=22370000000 --form-string 'support_orange=70 00 00 00 - ADCP <b>x</b>' --form-string support_intro=$'Merci\n\nPour votre don' $A/parametres
curl -s $BASE/ | grep -q 'data-count="7"' && ok "compteur accueil depuis parametres" || ko "compteur"
curl -s $BASE/ | grep -q 'wa.me/22370000000' && ok "bouton WhatsApp affiche" || ko "whatsapp"
curl -s $BASE/soutenir | grep -q '&lt;b&gt;x&lt;/b&gt;' && ok "XSS echappe sur Soutenir" || ko "XSS Soutenir"
T=$(tok $J $A/parametres)
exp 303 "whatsapp invalide refuse" -b $J --form-string _csrf=$T --form-string 'whatsapp_number=javascript:1' $A/parametres
curl -s $BASE/ | grep -q 'wa.me/22370000000' && ok "valeur precedente conservee" || ko "valeur ecrasee"
echo "== Documents"
printf '%%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%%%EOF\n' > ok.pdf
printf '<?php echo 1;' > evil.php; cp evil.php evil.pdf; printf 'MZ binary' > x.exe
echo '<script>alert(1)</script>' > xss.html
T=$(tok $J $A/documents/nouveau)
up(){ curl -s -o /dev/null -w '%{http_code}' -b $J -c $J --form-string _csrf=$T --form-string "title=$1" --form-string category=rapport --form-string year=2025 --form-string is_published=1 -F "document=@$2;type=$3" $A/documents; }
[ "$(up 'Rapport <i>2025</i>' ok.pdf application/pdf)" = 303 ] && ok "PDF valide accepte" || ko "PDF refuse"
curl -s -b $J $A/documents | grep -q "Rapport &lt;i&gt;2025" && ok "titre echappe admin" || ko "titre admin"
T=$(tok $J $A/documents/nouveau)
for f in "evil.pdf application/pdf" "evil.php application/x-php" "x.exe application/pdf" "xss.html application/pdf"; do set -- $f; r=$(up bad $1 $2); curl -s -b $J -c $J $A/documents/nouveau >/dev/null; [ "$(mysql adcp_test -N -e "select count(*) from documents")" = 1 ] && ok "refuse: $1" || ko "ACCEPTE: $1"; T=$(tok $J $A/documents/nouveau); done
ls $ROOT/storage/documents | grep -v gitkeep | grep -vE '^[a-f0-9]{32}\.pdf$' && ko "nom inattendu" || ok "noms de fichiers aleatoires"
DID=$(mysql adcp_test -N -e "select id from documents limit 1")
curl -s $BASE/a-propos | grep -q "Rapport &lt;i&gt;2025" && ok "liste publique echappee" || ko "liste publique"
H=$(curl -s -D - -o /tmp/dl.pdf $BASE/documents/$DID/telecharger)
echo "$H" | grep -qi "content-disposition: attachment" && echo "$H" | grep -qi "content-type: application/pdf" && echo "$H" | grep -qi nosniff && ok "telechargement force + nosniff" || ko "en-tetes telechargement"
cmp -s /tmp/dl.pdf ok.pdf && ok "contenu identique" || ko "contenu different"
exp 404 "id inexistant" $BASE/documents/99999/telecharger
exp 404 "id non numerique" $BASE/documents/abc/telecharger
exp 403 "traversee (bloquee)" --path-as-is $BASE/documents/../../config/config.php/telecharger
exp 403 "storage direct" $BASE/storage/documents/x.pdf
mysql adcp_test -e "update documents set is_published=0"; exp 404 "masque = introuvable" $BASE/documents/$DID/telecharger; mysql adcp_test -e "update documents set is_published=1"
exp 419 "suppression sans CSRF" -b $J -X POST $A/documents/$DID/supprimer
echo "== Indicateurs"
T=$(tok $J $A/projets/1/indicateurs)
ind(){ code -b $J --form-string _csrf=$T --form-string "label=$1" --form-string unit=pers --form-string baseline=0 --form-string "target=$2" --form-string "current=$3" $A/projets/1/indicateurs; }
[ "$(ind 'Jeunes <b>formes</b>' 120 45,5)" = 303 ] && ok "indicateur ajoute" || ko "ajout"
[ "$(mysql adcp_test -N -e 'select current from project_indicators')" = "45.50" ] && ok "virgule decimale" || ko "decimal"
[ "$(ind bad abc 1)" = 303 ] && [ "$(mysql adcp_test -N -e 'select count(*) from project_indicators')" = 1 ] && ok "cible invalide refusee" || ko "cible invalide"
[ "$(ind "x'; DROP TABLE users;--" 10 1)" = 303 ] && [ "$(mysql adcp_test -N -e 'select count(*) from users')" -ge 1 ] && ok "SQLi inoffensive" || ko "sqli"
slug=$(mysql adcp_test -N -e "select slug from projects where id=1")
B=$(curl -s $BASE/actions/$slug); echo "$B" | grep -q 'aria-valuenow="38"' && ok "progression 38%" || ko "progression"
echo "$B" | grep -q '<b>formes</b>' && ko "XSS indicateur" || ok "indicateur echappe"
IID=$(mysql adcp_test -N -e "select id from project_indicators order by id limit 1")
exp 404 "indicateur d'un autre projet" -b $J --form-string _csrf=$T --form-string label=zz --form-string target=1 $A/projets/2/indicateurs/$IID
echo "== Galerie"
T=$(tok $J $A/projets/1/galerie)
g(){ code -b $J --form-string _csrf=$T --form-string "caption=$2" -F "image=@$1" $A/projets/1/galerie; }
[ "$(g good.png 'Photo <u>1</u>')" = 303 ] && ok "image ajoutee" || ko "image"
n=$(mysql adcp_test -N -e "select count(*) from gallery_images"); g evil.jpg x >/dev/null; [ "$(mysql adcp_test -N -e 'select count(*) from gallery_images')" = "$n" ] && ok "faux jpg refuse" || ko "faux jpg"
ls $ROOT/uploads | grep -c -- '-t\.' | xargs -I{} echo "  vignettes: {}"
curl -s $BASE/actions/$slug | grep -q 'class="gallery"' && ok "galerie publique" || ko "galerie publique"
curl -s $BASE/actions/$slug | grep -q '<u>1</u>' && ko "XSS legende" || ok "legende echappee"
GID=$(mysql adcp_test -N -e "select id from gallery_images limit 1")
exp 404 "suppression via mauvais proprietaire" -b $J --form-string _csrf=$T -X POST $A/evenements/1/galerie/$GID/supprimer
exp 303 "suppression image" -b $J --form-string _csrf=$T $A/projets/1/galerie/$GID/supprimer
echo "== Equipe"
curl -s $BASE/a-propos | grep -q "Fadimata Wallet Abdallah" && ok "equipe depuis la base" || ko "equipe"
curl -s $BASE/a-propos | grep -q 'Photo/LaBlanche.jpeg' && ok "photo historique" || ko "photo"
T=$(tok $J $A/equipe/nouveau)
exp 303 "membre invalide (ordre abc)" -b $J --form-string _csrf=$T --form-string name=Test --form-string role=Chef --form-string sort_order=abc $A/equipe
echo "RESULTAT: $P ok, $F echecs"
