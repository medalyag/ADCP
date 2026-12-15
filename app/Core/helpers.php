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
/**
 * Champ de contenu dans la langue courante. En anglais : la version _en si elle existe,
 * sinon le francais (et la page affiche alors un avis "disponible en francais").
 */
function tr(array $row, string $field): string
{
    $fr = (string) ($row[$field] ?? '');
    if (!App\Core\Lang::isEn()) {
        return $fr;
    }
    $en = trim((string) ($row[$field . '_en'] ?? ''));
    if ($en !== '') {
        return $en;
    }
    if ($fr !== '') {
        App\Core\Lang::markFallback();
    }
    return $fr;
}

/** Traduit un texte d'interface (voir app/lang/en.php). */
function t(string $fr): string
{
    return App\Core\Lang::t($fr);
}

function url(string $path = ''): string
{
    $path = App\Core\Lang::prefix('/' . ltrim($path, '/'));
    $path = App\Core\AdminPath::toPublic($path);
    return rtrim((string) Config::get('base_path', ''), '/') . '/' . ltrim($path, '/');
}

/** URL d'un fichier statique (assets/...). */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** URL absolue d'une image pour les apercus (Open Graph) ; null si le site_url n'est pas configure. */
function og_image(?string $file): ?string
{
    $site = rtrim((string) Config::get('site_url', ''), '/');
    return ($site !== '' && $file) ? $site . upload_url($file) : null;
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
    if (App\Core\Lang::isEn()) {
        $out = date('j F Y', $ts);
        return $withTime ? $out . ' at ' . date('H:i', $ts) : $out;
    }
    $months = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $out = date('d', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    return $withTime ? $out . ' à ' . date('H\hi', $ts) : $out;
}

function fr_month_short(string $date): string
{
    if (App\Core\Lang::isEn()) {
        return date('M', strtotime($date));
    }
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

/**
 * Texte redige par l'EQUIPE -> HTML sur, avec mise en forme simple :
 * **gras**, *italique*, "## Titre", listes "- element", liens [texte](https://...).
 * Tout est echappe AVANT la mise en forme : aucun HTML saisi n'est interprete,
 * et seuls les liens http(s) sont acceptes. NE PAS utiliser pour du texte venant des visiteurs.
 */
function rich_text(string $text): string
{
    $inline = static function (string $s): string {
        $s = e($s);
        $s = preg_replace('/\[([^\]\n]{1,100})\]\((https?:\/\/[^\s()<>]{1,300})\)/u', '<a href="$2" target="_blank" rel="noopener noreferrer nofollow">$1</a>', $s) ?? $s;
        $s = preg_replace('/\*\*([^*\n]{1,200})\*\*/u', '<strong>$1</strong>', $s) ?? $s;
        $s = preg_replace('/(?<![*\w])\*([^*\n]{1,200})\*(?![*\w])/u', '<em>$1</em>', $s) ?? $s;
        return $s;
    };
    $html = '';
    foreach (preg_split('/\R{2,}/', trim($text)) ?: [] as $block) {
        $lines = preg_split('/\R/', $block) ?: [];
        if (count($lines) === count(array_filter($lines, static fn($l) => str_starts_with(ltrim($l), '- ')))) {
            $html .= '<ul>' . implode('', array_map(static fn($l) => '<li>' . $inline(substr(ltrim($l), 2)) . '</li>', $lines)) . '</ul>';
        } elseif (str_starts_with($block, '## ') && count($lines) === 1) {
            $html .= '<h3>' . $inline(substr($block, 3)) . '</h3>';
        } else {
            $html .= '<p>' . implode('<br>', array_map($inline, $lines)) . '</p>';
        }
    }
    return $html;
}

/**
 * Contenu redige dans l'editeur : HTML re-nettoye a l'affichage, images ramenees a des URLs locales.
 * Les anciens contenus (texte brut) restent affiches correctement.
 */
function content_html(string $stored): string
{
    if (!App\Core\HtmlSanitizer::isRich($stored)) {
        return rich_text($stored);
    }
    $clean = App\Core\HtmlSanitizer::clean($stored);
    return preg_replace_callback('#<img src="uploads/([a-f0-9]{32}\.(?:jpg|png|webp))"#', static fn($m) => '<img loading="lazy" src="' . e(upload_url($m[1])) . '"', $clean) ?? $clean;
}

/** HTML nettoye prepare pour l'editeur (anciens textes bruts convertis, images en URL complete). */
function editor_html(?string $stored): string
{
    $stored = (string) $stored;
    if ($stored === '') {
        return '';
    }
    return content_html($stored);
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
