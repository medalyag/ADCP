<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Nettoyeur HTML en LISTE BLANCHE pour le texte riche de l'administration.
 * Le HTML recu est analyse puis RECONSTRUIT balise par balise : seules les balises et
 * attributs ci-dessous existent en sortie. Tout le reste (script, style, iframe, on*=,
 * javascript:, data:, svg...) disparait, quel que soit le navigateur ou l'astuce d'ecriture.
 * Applique a l'enregistrement ET a l'affichage (double protection).
 */
final class HtmlSanitizer
{
    private const BLOCK = ['p', 'h2', 'h3', 'h4', 'blockquote', 'li'];
    private const ALIGN = ['left', 'center', 'right', 'justify'];
    private const DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'noscript', 'form', 'textarea', 'select', 'button', 'head', 'title', 'meta', 'link', 'base'];
    private const IMG_RE = '#(?:^|/)uploads/([a-f0-9]{32}\.(?:jpg|png|webp))$#';

    public static function clean(string $html, int $maxBytes = 400000): string
    {
        $html = str_replace("\0", '', $html);
        if (strlen($html) > $maxBytes || trim($html) === '') {
            return strlen($html) > $maxBytes ? '' : '';
        }
        $prev = libxml_use_internal_errors(true);
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        $body = $doc->getElementsByTagName('body')->item(0);
        if ($body === null) {
            return '';
        }
        $out = self::children($body);
        // Texte nu au premier niveau : on l'enveloppe dans un paragraphe
        if ($out !== '' && !preg_match('#^\s*<(p|h[2-4]|ul|ol|blockquote|figure|div|hr)\b#', $out)) {
            $out = '<p>' . $out . '</p>';
        }
        $out = preg_replace('#<p>(\s|&nbsp;|<br>)*</p>#u', '', $out) ?? $out;
        return trim($out);
    }

    private static function children(\DOMNode $node): string
    {
        $s = '';
        foreach ($node->childNodes as $c) {
            $s .= self::node($c);
        }
        return $s;
    }

    private static function node(\DOMNode $n): string
    {
        if ($n instanceof \DOMText) {
            return htmlspecialchars(str_replace("\xC2\xA0", ' ', $n->nodeValue ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        if (!$n instanceof \DOMElement) {
            return '';
        }
        $tag = strtolower($n->tagName);
        if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
            return '';
        }
        $inner = self::children($n);
        switch ($tag) {
            case 'p': case 'h2': case 'h3': case 'h4': case 'blockquote': case 'li':
                return $inner === '' && $tag !== 'li' ? '' : '<' . $tag . self::alignAttr($n) . '>' . $inner . '</' . $tag . '>';
            case 'h1': case 'h5': case 'h6':
                return $inner === '' ? '' : '<h2' . self::alignAttr($n) . '>' . $inner . '</h2>';
            case 'ul': case 'ol':
                return $inner === '' ? '' : '<' . $tag . '>' . $inner . '</' . $tag . '>';
            case 'strong': case 'b':
                return $inner === '' ? '' : '<strong>' . $inner . '</strong>';
            case 'em': case 'i':
                return $inner === '' ? '' : '<em>' . $inner . '</em>';
            case 'u':
                return $inner === '' ? '' : '<u>' . $inner . '</u>';
            case 'br':
                return '<br>';
            case 'hr':
                return '<hr>';
            case 'a':
                $href = self::safeHref((string) $n->getAttribute('href'));
                if ($href === null) {
                    return $inner;
                }
                $ext = preg_match('#^https?://#i', $href) === 1;
                return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"' . ($ext ? ' target="_blank" rel="noopener noreferrer nofollow"' : '') . '>' . $inner . '</a>';
            case 'img':
                $file = self::imageFile((string) $n->getAttribute('src'));
                if ($file === null) {
                    return '';
                }
                $alt = mb_substr(trim((string) $n->getAttribute('alt')), 0, 200);
                return '<img src="uploads/' . $file . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '">';
            case 'figure':
                return $inner === '' ? '' : '<figure>' . $inner . '</figure>';
            case 'figcaption':
                return $inner === '' ? '' : '<figcaption>' . $inner . '</figcaption>';
            case 'div':
                if (preg_match('/(^|\s)callout(\s|$)/', (string) $n->getAttribute('class'))) {
                    return $inner === '' ? '' : '<div class="callout">' . $inner . '</div>';
                }
                // div ordinaire (produit par certains navigateurs) => paragraphe, sauf s'il contient des blocs
                if (preg_match('#<(p|h[2-4]|ul|ol|blockquote|figure|div)\b#', $inner)) {
                    return $inner;
                }
                return $inner === '' ? '' : '<p' . self::alignAttr($n) . '>' . $inner . '</p>';
            default: // span, font, table... : on garde le texte, on jette la balise
                return $inner;
        }
    }

    private static function alignAttr(\DOMElement $n): string
    {
        $a = strtolower(trim((string) $n->getAttribute('align')));
        if (preg_match('/text-align\s*:\s*(left|center|right|justify)/i', (string) $n->getAttribute('style'), $m)) {
            $a = strtolower($m[1]);
        } elseif (preg_match('/(?:^|\s)align-(left|center|right|justify)(?:\s|$)/', (string) $n->getAttribute('class'), $m)) {
            $a = $m[1];
        }
        return in_array($a, self::ALIGN, true) && $a !== 'left' ? ' class="align-' . $a . '"' : '';
    }

    private static function safeHref(string $href): ?string
    {
        $href = trim(preg_replace('/[\x00-\x20\x7f]+/u', '', $href) ?? '');
        if ($href === '' || strlen($href) > 500) {
            return null;
        }
        if (preg_match('#^(https?://[^\s<>"\']+|mailto:[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}|tel:\+?[0-9]{6,20})$#i', $href)) {
            return $href;
        }
        if ($href[0] === '/' && !str_starts_with($href, '//') && !str_contains($href, '\\')) {
            return $href;
        }
        if ($href[0] === '#' && preg_match('/^#[A-Za-z0-9_-]{1,60}$/', $href)) {
            return $href;
        }
        return null;
    }

    private static function imageFile(string $src): ?string
    {
        $path = (string) parse_url(trim($src), PHP_URL_PATH);
        return preg_match(self::IMG_RE, $path, $m) ? $m[1] : null;
    }

    /** Le texte stocke est-il du HTML riche (nouveau format) ou du texte brut (anciens contenus) ? */
    public static function isRich(string $s): bool
    {
        return (bool) preg_match('#^\s*<(p|h[2-4]|ul|ol|blockquote|figure|div|hr)\b#i', $s);
    }
}
