<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;

/** Echappement HTML : a utiliser pour TOUTE donnee affichee. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL interne (prend en compte un eventuel sous-dossier). */
function url(string $path = ''): string
{
    $path = App\Core\AdminPath::toPublic('/' . ltrim($path, '/'));
    return rtrim((string) Config::get('base_path', ''), '/') . '/' . ltrim($path, '/');
}

/** URL d'un fichier statique (assets/...). */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** URL d'une image televersee. Valide le nom pour eviter toute surprise. */
/** Miniature si elle existe (images recentes), sinon image d'origine. */
function upload_thumb_url(?string $file): string
{
    if ($file !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file)) {
        $thumb = preg_replace('/\.(jpg|png|webp)$/', '-t.$1', $file);
        if (is_file(UPLOAD_PATH . '/' . $thumb)) {
            return url('uploads/' . $thumb);
        }
    }
    return upload_url($file);
}

function upload_url(?string $file): string
{
    if ($file === null || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file)) {
        return asset('img/placeholder.svg');
    }
    return url('uploads/' . $file);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

/** Retourne et efface un message flash. */
function flash(string $key): ?string
{
    return Session::pullFlash($key);
}

/** Ancienne valeur d'un champ apres erreur de validation. */
function old(string $key, mixed $default = ''): string
{
    return e(Session::peekOld($key, $default));
}

/** Date lisible en francais : 09 decembre 2025 */
function fr_date(?string $date, bool $withTime = false): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return '';
    }
    $months = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $out = date('d', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    return $withTime ? $out . ' à ' . date('H\hi', $ts) : $out;
}

function fr_month_short(string $date): string
{
    $m = ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Août','Sep','Oct','Nov','Déc'];
    return $m[(int) date('n', strtotime($date)) - 1];
}

/** Texte brut -> HTML sur (paragraphes). Aucun HTML utilisateur n'est jamais interprete. */
function text_to_html(string $text): string
{
    $paragraphs = preg_split('/\R{2,}/', trim($text)) ?: [];
    $html = '';
    foreach ($paragraphs as $p) {
        $html .= '<p>' . nl2br(e($p), false) . '</p>';
    }
    return $html;
}

function is_active(string $prefix, string $current): string
{
    if ($prefix === '/') {
        return $current === '/' ? 'active' : '';
    }
    return str_starts_with($current, $prefix) ? 'active' : '';
}

function page_script(string $path): void
{
    App\Core\View::addScript($path);
}

function current_path(): string
{
    return App\Core\Request::currentPath();
}
