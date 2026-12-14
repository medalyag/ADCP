#!/usr/bin/env bash
# Tests LOCAUX : apercu, programmation, mise en forme, export CSV, suivi des messages. Voir features-local.sh pour les prerequis.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BASE=http://127.0.0.1:8098; A=$BASE/gestion-k7q2m9x4vb; J=$(mktemp); JE=$(mktemp)
P=0;F=0
ok(){ P=$((P+1)); echo "  OK   $1"; }; ko(){ F=$((F+1)); echo "  ECHEC $1"; }
code(){ curl -s -o /dev/null -w '%{http_code}' "$@"; }
exp(){ w=$1; l=$2; shift 2; g=$(code "$@"); [ "$g" = "$w" ] && ok "$l ($g)" || ko "$l: attendu $w, obtenu $g"; }
tok(){ curl -s -b $1 -c $1 "$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
login(){ T=$(tok $1 $A/login); curl -s -o /dev/null -b $1 -c $1 --form-string _csrf=$T --form-string email=$2 --form-string password='Test-Pass-2026x' $A/login; }
login $J admin@adcp.org; login $JE edith@adcp.org
T=$(tok $J $A/projets)
echo "== Apercu"
mysql adcp_test -e "update projects set is_published=0 where id=1"
slug=$(mysql adcp_test -N -e "select slug from projects where id=1")
exp 404 "brouillon invisible au public" $BASE/actions/$slug
exp 200 "apercu admin du brouillon" -b $J $A/projets/1/apercu
curl -s -b $J $A/projets/1/apercu | grep -q "preview-banner" && ok "bandeau apercu" || ko "bandeau"
curl -s -D - -o /dev/null -b $J $A/projets/1/apercu | grep -qi "x-robots-tag: noindex" && ok "apercu noindex" || ko "noindex"
exp 303 "apercu sans session" $A/projets/1/apercu
exp 404 "apercu type invalide" -b $J $A/utilisateurs/1/apercu
exp 404 "apercu id inexistant" -b $J $A/actualites/99999/apercu
exp 200 "apercu actualite" -b $J $A/actualites/1/apercu
exp 200 "apercu evenement" -b $J $A/evenements/1/apercu
mysql adcp_test -e "update projects set is_published=1 where id=1"
echo "== Programmation"
mysql adcp_test -e "update articles set published_at = NOW() + INTERVAL 5 DAY where id=1"
aslug=$(mysql adcp_test -N -e "select slug from articles where id=1")
exp 404 "article futur invisible" $BASE/actualites/$aslug
curl -s -b $J $A/actualites | grep -q "Programmé" && ok "etiquette Programmé" || ko "etiquette"
mysql adcp_test -e "update articles set published_at = NOW() - INTERVAL 1 DAY where id=1"
exp 200 "article passe visible" $BASE/actualites/$aslug
echo "== Mise en forme"
cat > /tmp/rt.php <<PHP
<?php require '$ROOT/app/Core/helpers.php';
\$in = "## Titre <b>x</b>\n\nTexte **gras** et *ital* [site](https://ong-adcp.org/a?x=1&y=2) <script>alert(1)</script>\n\n- un\n- **deux**\n\n[evil](javascript:alert(1)) [x](https://a.b\" onmouseover=\"alert(1))";
echo rich_text(\$in);
PHP
O=$(php /tmp/rt.php); echo "$O" | grep -q '<script' && ko "script non echappe" || ok "script echappe"
echo "$O" | grep -q '<strong>gras</strong>' && echo "$O" | grep -q '<em>ital</em>' && echo "$O" | grep -q '<li><strong>deux</strong></li>' && echo "$O" | grep -q '<h3>Titre &lt;b&gt;x&lt;/b&gt;</h3>' && ok "gras/italique/liste/titre" || ko "formatage"
echo "$O" | grep -q 'href="javascript' && ko "lien javascript" || ok "lien javascript refuse"
echo "$O" | grep -q 'href="https://ong-adcp.org/a?x=1&amp;y=2" target="_blank" rel="noopener noreferrer nofollow"' && ok "lien https ok" || ko "lien https"
echo "$O" | grep -q '" onmouseover' && ko "injection attribut" || ok "injection d'attribut impossible"
echo "$O" | grep -oE '<a [^>]*>' | grep -c onmouseover | grep -q '^0$' && ok "pas d'attribut onmouseover" || ko "onmouseover dans <a>"
echo "== CSV"
T=$(tok $J $A/messages)
mysql adcp_test -e "insert into messages (name,email,subject,message,created_at) values ('=HYPERLINK(\"http://evil\")','a@b.co','autre','+cmd|calc',NOW())"
H=$(curl -s -D /tmp/h.txt -b $J --form-string _csrf=$T -X POST $A/messages/export)
grep -qi "content-disposition: attachment" /tmp/h.txt && grep -qi "text/csv" /tmp/h.txt && ok "CSV en telechargement" || ko "entetes CSV"
echo "$H" | grep -q "'=HYPERLINK" && echo "$H" | grep -q "'+cmd" && ok "injection de formule neutralisee" || ko "formule CSV non neutralisee"
exp 405 "export en GET interdit" -b $J $A/messages/export
exp 419 "export sans CSRF" -b $J -X POST $A/messages/export
exp 419 "export sans session ni CSRF (refuse)" -X POST $A/messages/export
T=$(tok $J $A/partenariats); exp 200 "export partenariats" -b $J --form-string _csrf=$T -X POST $A/partenariats/export
echo "== Suivi message"
MID=$(mysql adcp_test -N -e "select max(id) from messages")
T=$(tok $J $A/messages/$MID)
exp 303 "suivi enregistre" -b $J --form-string _csrf=$T --form-string status=done --form-string 'admin_note=Rappelé <i>ok</i>' $A/messages/$MID/suivi
[ "$(mysql adcp_test -N -e "select status from messages where id=$MID")" = done ] && ok "statut en base" || ko "statut"
curl -s -b $J $A/messages/$MID | grep -q 'Rappelé &lt;i&gt;ok' && ok "note echappee" || ko "note"
exp 303 "statut invalide refuse" -b $J --form-string _csrf=$T --form-string status=hack $A/messages/$MID/suivi
[ "$(mysql adcp_test -N -e "select status from messages where id=$MID")" = done ] && ok "statut inchange" || ko "statut modifie"
mysql adcp_test -e "delete from messages where id=$MID"
echo "RESULTAT: $P ok, $F echecs"
