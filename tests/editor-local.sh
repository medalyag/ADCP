#!/usr/bin/env bash
# Tests LOCAUX de l'editeur riche, de l'apercu et de la version anglaise (voir features-local.sh pour les prerequis).
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BASE=http://127.0.0.1:8098; A=$BASE/gestion-k7q2m9x4vb; J=$(mktemp)
P=0;F=0
ok(){ P=$((P+1)); echo "  OK   $1"; }; ko(){ F=$((F+1)); echo "  ECHEC $1"; }
code(){ curl -s -o /dev/null -w '%{http_code}' "$@"; }
exp(){ w=$1; l=$2; shift 2; g=$(code "$@"); [ "$g" = "$w" ] && ok "$l ($g)" || ko "$l: attendu $w, obtenu $g"; }
tok(){ curl -s -b $1 -c $1 "$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
T=$(tok $J $A/login); curl -s -o /dev/null -b $J -c $J --form-string _csrf=$T --form-string email=admin@adcp.org --form-string password='Test-Pass-2026x' $A/login
W="$(mktemp -d)"; cp "$ROOT"/tests/fixtures/* "$W"/

echo "== Nettoyeur HTML (liste blanche)"
cat > $W/s.php <<PHP
<?php require '$ROOT/app/bootstrap.php';
use App\Core\HtmlSanitizer as H;
\$cases = [
 'script'   => '<p>a</p><script>alert(1)</script>',
 'onerror'  => '<img src="uploads/aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.jpg" onerror="alert(1)">',
 'imgext'   => '<img src="https://evil.example/x.png">',
 'imgjs'    => '<img src="javascript:alert(1)">',
 'jslink'   => '<a href="javascript:alert(1)">x</a>',
 'jslink2'  => '<a href=" jAvA&#x09;script:alert(1)">x</a>',
 'datalink' => '<a href="data:text/html;base64,PHNjcmlwdD4=">x</a>',
 'iframe'   => '<iframe src="https://evil.example"></iframe><p>ok</p>',
 'style'    => '<p style="background:url(javascript:alert(1))" onclick="x()">t</p>',
 'svg'      => '<svg onload=alert(1)><circle/></svg>',
 'form'     => '<form action="https://evil.example"><input name=p></form>',
 'nested'   => '<scr<script>ipt>alert(1)</scr</script>ipt>',
 'comment'  => '<!-- x --><p>a</p><?php echo 1; ?>',
 'meta'     => '<meta http-equiv="refresh" content="0;url=https://evil.example"><p>a</p>',
 'classevil'=> '<div class="callout evil" id="x" data-x="1">c</div>',
 'protocolrel'=> '<a href="//evil.example">x</a>',
 'ok'       => '<h2>T</h2><p style="text-align:center"><b>g</b> <i>i</i> <u>u</u> <a href="https://ong-adcp.org">l</a></p><ul><li>a</li></ul><blockquote>q</blockquote><img src="uploads/0123456789abcdef0123456789abcdef.png" alt="x">',
];
foreach (\$cases as \$k => \$h) echo \$k, "\t", str_replace("\n", '', H::clean(\$h)), "\n";
PHP
php $W/s.php > $W/out.txt
g(){ grep -P "^$1\t" $W/out.txt | cut -f2-; }
for bad in script onerror imgext imgjs jslink jslink2 datalink iframe style svg form nested comment meta protocolrel; do
  o="$(g $bad)"; echo "$o" | grep -qiE '<script|<iframe|<svg|<form|<meta|onerror|onclick|onload|javascript:|data:|evil\.example|<input|style=|<\?php' && ko "$bad non neutralise: $o" || ok "$bad neutralise"
done
g classevil | grep -q '^<div class="callout">c</div>$' && ok "classes/ids/data-* retires" || ko "classevil: $(g classevil)"
g ok | grep -q '<h2>T</h2><p class="align-center"><strong>g</strong> <em>i</em> <u>u</u> <a href="https://ong-adcp.org" target="_blank" rel="noopener noreferrer nofollow">l</a></p><ul><li>a</li></ul><blockquote>q</blockquote><img src="uploads/0123456789abcdef0123456789abcdef.png" alt="x">' && ok "mise en forme legitime conservee" || ko "legitime: $(g ok)"

echo "== Enregistrement d'un article riche"
T=$(tok $J $A/actualites/nouveau)
BODY='<h2>Titre</h2><p>Texte <b>gras</b> <script>alert(1)</script> <a href="javascript:alert(1)">piege</a></p><div class="callout">Important</div>'
R=$(curl -s -o /dev/null -w '%{http_code}' -b $J -c $J --form-string _csrf=$T --form-string 'title=Article riche test' --form-string 'excerpt=Un extrait suffisamment long' --form-string "body=$BODY" --form-string category=projet --form-string read_minutes=3 --form-string published_at=2026-01-01T10:00 --form-string is_published=1 $A/actualites)
[ "$R" = 303 ] && ok "article enregistre" || ko "enregistrement ($R)"
mysql adcp_test -N -e "select body from articles where title='Article riche test'" | grep -qiE 'script|javascript' && ko "HTML dangereux en base" || ok "base : HTML nettoye"
SL=$(mysql adcp_test -N -e "select slug from articles where title='Article riche test'")
curl -s $BASE/actualites/$SL | grep -q '<div class="callout">Important</div>' && ok "rendu public fidele (bloc)" || ko "rendu public"
curl -s $BASE/actualites/$SL | grep -q 'alert(1)' && ko "script dans la page publique" || ok "aucun script dans la page publique"
# plus de champs anglais dans l'admin : on injecte la traduction en base pour tester l'affichage public
mysql adcp_test -e "update articles set title_en='Rich test article', excerpt_en='An excerpt in English', body_en='<p>English <i>body</i></p>' where title='Article riche test'"
curl -s $BASE/en/actualites/$SL | grep -q 'English <em>body</em>' && ok "version anglaise affichee" || ko "version anglaise"
curl -s $BASE/en/actualites/$SL | grep -q 'Rich test article' && ok "titre anglais" || ko "titre anglais"
echo "== Repli francais"
mysql adcp_test -e "update articles set title_en=NULL, excerpt_en=NULL, body_en=NULL where title='Article riche test'"
curl -s $BASE/en/actualites/$SL | grep -q 'only available in French' && ok "avis de repli affiche" || ko "avis de repli"
echo "== Apercu non enregistre"
T=$(tok $J $A/actualites/nouveau)
O=$(curl -s -b $J --form-string _csrf=$T --form-string 'title=Titre APERCU' --form-string 'excerpt=Extrait apercu' --form-string 'body=<p>Corps <script>x()</script><b>fort</b></p>' --form-string category=projet --form-string preview_lang=fr $A/apercu/actualites)
echo "$O" | grep -q 'Titre APERCU' && echo "$O" | grep -q '<strong>fort</strong>' && ok "apercu du brouillon rendu" || ko "apercu brouillon"
echo "$O" | grep -q '<script>x()' && ko "script dans l'apercu" || ok "apercu nettoye"
[ "$(mysql adcp_test -N -e "select count(*) from articles where title='Titre APERCU'")" = 0 ] && ok "rien n'est enregistre" || ko "apercu enregistre !"
exp 419 "apercu sans CSRF" -b $J -X POST $A/apercu/actualites
exp 404 "apercu type inconnu" -b $J --form-string _csrf=$T $A/apercu/utilisateurs
exp 404 "apercu id non numerique" -b $J --form-string _csrf=$T $A/apercu/actualites/abc
exp 419 "apercu sans session ni CSRF (refuse)" -X POST $A/apercu/actualites
echo "== Images de l'editeur"
up(){ curl -s -w ' [%{http_code}]' -b $J --form-string _csrf=$T -F "image=@$W/$1" $A/editeur/image; }
O=$(up good.png); echo "$O" | grep -q '"url":"[^"]*uploads' && echo "$O" | grep -q '\[200\]' && ok "image valide acceptee" || ko "image valide: $O"
O=$(up evil.jpg); echo "$O" | grep -q '\[422\]' && ok "faux jpg refuse" || ko "faux jpg: $O"
exp 419 "envoi sans CSRF" -b $J -X POST -F "image=@$W/good.png" $A/editeur/image
exp 419 "envoi sans session ni CSRF (refuse)" -X POST -F "image=@$W/good.png" $A/editeur/image
echo "== Navigation et langues"
curl -s $BASE/ | grep -c 'nav-link' | grep -q '^6$' && ok "6 liens de navigation" || ko "nombre de liens"
curl -s $BASE/ | grep -q 'href="/documents"' && ko "Documents encore dans le menu" || ok "Documents retire du menu"
curl -s $BASE/en/contact | grep -E 'Send message|Your name' >/dev/null && ok "formulaire en anglais" || ko "formulaire EN"
T2=$(tok $J $BASE/en/contact); sleep 4
curl -s -b $J -c $J -L -H "Origin: $BASE" --form-string _csrf=$T2 --form-string name=A --form-string email=bad --form-string subject=other --form-string message=short $BASE/en/contact | grep -q 'is not valid\|must contain at least' && ok "erreurs de validation en anglais" || ko "erreurs EN"
curl -s $BASE/contact | grep -q 'Votre nom' && ok "francais par defaut" || ko "FR par defaut"
curl -s $BASE/en | grep -qE '>(Accueil|Actualités|Nos Actions)<' && ko "francais dans la nav EN" || ok "navigation EN sans francais"
echo "== Apres nettoyage"
mysql adcp_test -e "delete from articles where title='Article riche test'"
echo "RESULTAT: $P ok, $F echecs"
