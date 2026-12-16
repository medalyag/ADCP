#!/usr/bin/env bash
# Tests LOCAUX des correctifs de l'audit de securite (voir docs/SECURITE.md).
# Prerequis : base adcp_test, serveur sur 127.0.0.1:8098, config locale avec 'require_2fa' => false.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BASE=http://127.0.0.1:8098; A=$BASE/gestion-k7q2m9x4vb; W=$(mktemp -d)
J=$W/admin; JE=$W/editor; JY=$W/admin2
P=0;F=0
ok(){ P=$((P+1)); echo "  OK   $1"; }; ko(){ F=$((F+1)); echo "  ECHEC $1"; }
code(){ curl -s -o /dev/null -w '%{http_code}' "$@"; }
exp(){ w=$1; l=$2; shift 2; g=$(code "$@"); [ "$g" = "$w" ] && ok "$l ($g)" || ko "$l: attendu $w, obtenu $g"; }
tok(){ curl -s -b $1 -c $1 "$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
PW='Test-Pass-2026x'; PW2='Autre-Pass-2026y'
login(){ T=$(tok $1 $A/login); curl -s -o /dev/null -b $1 -c $1 --form-string _csrf=$T --form-string email=$2 --form-string password="${3:-$PW}" $A/login; }
sql(){ mysql adcp_test -N -e "$1"; }
sql "delete from rate_limits"; touch $J $JE $JY
login $J admin@adcp.org; login $JE edith@adcp.org; login $JY admin@adcp.org

echo "== 3.1 Connexions en parallele"
sql "delete from rate_limits"; B=$(sql "select count(*) from audit_log where action='login_failed'")
T=$(tok $W/par $A/login)
for i in $(seq 1 30); do cp $W/par $W/par$i; done
seq 1 30 | xargs -P 30 -I{} curl -s -o /dev/null -b $W/par{} -c $W/par{} --form-string _csrf=$T --form-string email=admin@adcp.org --form-string password=mauvais-{} $A/login
N=$(( $(sql "select count(*) from audit_log where action='login_failed'") - B ))
[ "$N" -le 5 ] && ok "30 essais paralleles : seulement $N verifies (max 5)" || ko "$N mots de passe verifies en parallele"
sql "delete from rate_limits"

echo "== 4.2 Verrouillage cible (e-mail + IP)"
for i in 1 2 3 4 5 6; do T=$(tok $W/l $A/login); curl -s -o /dev/null -b $W/l -c $W/l --form-string _csrf=$T --form-string email=admin@adcp.org --form-string password=faux $A/login; done
T=$(tok $W/l $A/login); curl -s -L -b $W/l -c $W/l --form-string _csrf=$T --form-string email=admin@adcp.org --form-string password=$PW $A/login | grep -qi "trop de tentatives\|bloqu" && ok "bon mot de passe refuse pendant le verrouillage" || ko "verrouillage absent"
sql "delete from rate_limits"

echo "== 3.2 Editeur : pas d'acces aux donnees personnelles"
for p in messages partenariats messages/1 partenariats/1; do exp 403 "editeur GET $p" -b $JE $A/$p; done
TE=$(tok $JE $A/projets)
for p in messages/export partenariats/export messages/1/supprimer partenariats/1/supprimer messages/1/lu; do exp 403 "editeur POST $p" -b $JE -H "Origin: $BASE" --form-string _csrf=$TE $A/$p; done
exp 200 "editeur : tableau de bord" -b $JE $A
curl -s -b $JE $A | grep -qiE "messages non lus|partenariat" && ko "lien messages visible pour l'editeur" || ok "aucune trace des messages dans le tableau de bord editeur"
exp 200 "admin : messages" -b $J $A/messages
exp 200 "admin : partenariats" -b $J $A/partenariats

echo "== 3.2 2FA obligatoire pour tous les roles"
grep -q "Config::get('require_2fa'" $ROOT/app/Core/Auth.php && ok "controle 2FA sans condition de role" || ko "2FA encore limitee aux admins"
grep -q "role'\] === 'admin' && (int) (\$user\['totp" $ROOT/app/Core/Auth.php && ko "condition de role presente" || ok "pas de condition de role"

echo "== 3.3 Revocation des sessions"
exp 200 "session B ouverte avant" -b $JY $A
T=$(tok $J $A/compte)
curl -s -o /dev/null -b $J -c $J -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=$PW --form-string password=$PW2 --form-string password_confirm=$PW2 $A/compte/mot-de-passe
exp 200 "session courante reste valide" -b $J -c $J $A
exp 303 "autre session coupee apres changement de mot de passe" -b $JY $A
T=$(tok $J $A/compte)
curl -s -o /dev/null -b $J -c $J -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=$PW2 --form-string password=$PW --form-string password_confirm=$PW $A/compte/mot-de-passe
exp 200 "session courante apres retour au mot de passe initial" -b $J $A
login $JY admin@adcp.org
exp 200 "nouvelle connexion possible" -b $JY $A
# reinitialisation par un admin : la session de l'editeur est coupee
exp 200 "editeur connecte" -b $JE $A
EID=$(sql "select id from users where email='edith@adcp.org'")
T=$(tok $J $A/utilisateurs/$EID/modifier)
curl -s -o /dev/null -b $J -H "Origin: $BASE" --form-string _csrf=$T --form-string password=$PW --form-string password_confirm=$PW $A/utilisateurs/$EID/mot-de-passe
exp 303 "session editeur coupee apres reinitialisation par un admin" -b $JE $A
login $JE edith@adcp.org

echo "== 4.1 Re-authentification"
T=$(tok $J $A/sauvegarde)
G=$(curl -s -o /dev/null -w '%{http_code} %{content_type}' -b $J -H "Origin: $BASE" --form-string _csrf=$T $A/sauvegarde/telecharger)
echo "$G" | grep -q "sql" && ko "sauvegarde sans mot de passe : $G" || ok "sauvegarde refusee sans mot de passe ($G)"
G=$(curl -s -o /dev/null -w '%{http_code} %{content_type}' -b $J -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=faux $A/sauvegarde/telecharger)
echo "$G" | grep -q "sql" && ko "sauvegarde avec faux mot de passe" || ok "sauvegarde refusee avec un faux mot de passe"
G=$(curl -s -o /dev/null -w '%{http_code} %{content_type}' -b $J -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=$PW $A/sauvegarde/telecharger)
echo "$G" | grep -q "^200.*sql" && ok "sauvegarde acceptee avec le bon mot de passe" || ko "sauvegarde : $G"
sql "delete from rate_limits"
# Activer la 2FA : mot de passe obligatoire
T=$(tok $JE $A/compte); curl -s -o /dev/null -b $JE -c $JE -H "Origin: $BASE" --form-string _csrf=$T $A/compte/2fa/preparer
SEC=$(curl -s -b $JE $A/compte | grep -o '<code>[A-Z2-7 ]\{20,\}</code>' | head -1 | sed 's/<[^>]*>//g;s/ //g')
CODE=$(cd $ROOT && php -r 'require "app/bootstrap.php"; $s=$argv[1]; $m=new ReflectionMethod(App\Core\Totp::class,"code"); $m->setAccessible(true); echo $m->invoke(null, App\Core\Totp::base32Decode($s), intdiv(time(),30));' "$SEC" 2>/dev/null)
T=$(tok $JE $A/compte)
curl -s -o /dev/null -b $JE -c $JE -H "Origin: $BASE" --form-string _csrf=$T --form-string code=$CODE --form-string current_password=faux $A/compte/2fa/activer
[ "$(sql "select totp_enabled from users where email='edith@adcp.org'")" = 0 ] && ok "2FA non activee avec un faux mot de passe" || ko "2FA activee sans bon mot de passe"
T=$(tok $JE $A/compte)
curl -s -o /dev/null -b $JE -c $JE -H "Origin: $BASE" --form-string _csrf=$T --form-string code=$CODE --form-string current_password=$PW $A/compte/2fa/activer
[ "$(sql "select totp_enabled from users where email='edith@adcp.org'")" = 1 ] && ok "2FA activee avec mot de passe + code" || ko "activation 2FA impossible (secret='$SEC' code='$CODE')"
# Desactiver : mot de passe seul ne suffit plus
sql "delete from rate_limits"
T=$(tok $JE $A/compte)
curl -s -o /dev/null -b $JE -c $JE -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=$PW $A/compte/2fa/desactiver
[ "$(sql "select totp_enabled from users where email='edith@adcp.org'")" = 1 ] && ok "2FA non desactivee avec le mot de passe seul" || ko "2FA desactivee sans code"
sql "update users set totp_last_step=0 where email='edith@adcp.org'"
CODE=$(cd $ROOT && php -r 'require "app/bootstrap.php"; $m=new ReflectionMethod(App\Core\Totp::class,"code"); $m->setAccessible(true); echo $m->invoke(null, App\Core\Totp::base32Decode($argv[1]), intdiv(time(),30));' "$SEC" 2>/dev/null)
T=$(tok $JE $A/compte)
curl -s -o /dev/null -b $JE -c $JE -H "Origin: $BASE" --form-string _csrf=$T --form-string current_password=$PW --form-string code=$CODE $A/compte/2fa/desactiver
[ "$(sql "select totp_enabled from users where email='edith@adcp.org'")" = 0 ] && ok "2FA desactivee avec mot de passe + code" || ko "desactivation avec code impossible"
sql "delete from rate_limits"

echo "== 4.3 / 4.4 / 4.5"
cd $ROOT && php -r 'require "app/bootstrap.php"; App\Core\Config::load(["trusted_proxies"=>["10.0.0.1"]]); $r=App\Core\Request::capture();
$_SERVER["REMOTE_ADDR"]="203.0.113.9"; $_SERVER["HTTP_X_FORWARDED_FOR"]="1.2.3.4"; echo $r->ip()==="203.0.113.9" ? "ok1" : "ko1"; echo " ";
$_SERVER["REMOTE_ADDR"]="10.0.0.1"; $_SERVER["HTTP_X_FORWARDED_FOR"]="9.9.9.9, 198.51.100.7"; echo $r->ip()==="198.51.100.7" ? "ok2" : "ko2";' 2>&1 | grep -q "ok1 ok2" && ok "X-Forwarded-For ignore sauf proxy declare" || ko "trusted_proxies"
grep -q "setup_token" $ROOT/app/Core/Session.php && ok "flashOld retire setup_token" || ko "flashOld"
cd $ROOT && php -r 'require "app/bootstrap.php"; foreach (["login_failed","export","user_create","user_update","user_password_reset","setup_admin","login_locked"] as $a) if (!isset(App\Controllers\Admin\ActivityController::LABELS[$a])) { echo "manque $a"; exit(1);} echo "ok";' 2>&1 | grep -q '^ok' && ok "libelles du journal complets" || ko "libelles du journal"
[ "$(sql "select length(target_hash) from audit_log where action='login_failed' and target_hash is not null order by id desc limit 1")" = 16 ] && ok "echec de connexion journalise avec l'empreinte de l'e-mail (pas l'e-mail)" || ko "empreinte absente du journal"

sql "delete from rate_limits"; rm -rf $W
echo "RESULTAT: $P ok, $F echecs"
