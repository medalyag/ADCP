<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\HtmlSanitizer;
use App\Core\Lang;
use App\Core\Request;
use App\Core\View;
use App\Models\Article;
use App\Models\Event;
use App\Models\Project;
use App\Models\Taxonomy;

/** Apercu d'un contenu tel qu'il apparaitra sur le site, meme s'il est en brouillon ou programme. Reserve au personnel connecte. */
final class PreviewController extends Controller
{
    public function show(Request $r, string $type, string $id): void
    {
        $map = ['projets' => [Project::class, 'pages/project', 'project'], 'evenements' => [Event::class, 'pages/event', 'event'], 'actualites' => [Article::class, 'pages/article', 'article']];
        if (!isset($map[$type]) || ($row = $map[$type][0]::find((int) $id)) === null) {
            View::renderError(404);
            return;
        }
        header('Cache-Control: no-store, private');
        header('X-Robots-Tag: noindex, nofollow');
        $this->view($map[$type][1], ['pageTitle' => 'Aperçu : ' . $row['title'], $map[$type][2] => $row, 'preview' => true]);
    }

    private const FIELDS = [
        'projets' => ['text' => ['title' => 200, 'summary' => 400, 'location' => 150, 'period_label' => 100, 'extra_label' => 150, 'title_en' => 200, 'summary_en' => 400, 'location_en' => 150, 'period_label_en' => 100, 'extra_label_en' => 150],
                      'rich' => ['description', 'description_en']],
        'evenements' => ['text' => ['title' => 200, 'summary' => 400, 'location' => 150, 'title_en' => 200, 'summary_en' => 400, 'location_en' => 150],
                         'rich' => ['description', 'description_en']],
        'actualites' => ['text' => ['title' => 200, 'excerpt' => 500, 'author' => 120, 'location' => 150, 'title_en' => 200, 'excerpt_en' => 500, 'location_en' => 150],
                         'rich' => ['body', 'body_en']],
    ];

    /**
     * Apercu du formulaire TEL QUEL (sans rien enregistrer) : meme page publique, memes styles.
     * Les donnees postees sont nettoyees comme a l'enregistrement.
     */
    public function draft(Request $r, string $type, string $id = ''): void
    {
        $map = ['projets' => [Project::class, 'pages/project', 'project'], 'evenements' => [Event::class, 'pages/event', 'event'], 'actualites' => [Article::class, 'pages/article', 'article']];
        if (!isset($map[$type]) || ($id !== '' && !ctype_digit($id))) {
            View::renderError(404);
            return;
        }
        $row = $id !== '' ? $map[$type][0]::find((int) $id) : [];
        if ($row === null) {
            View::renderError(404);
            return;
        }
        $row += ['id' => 0, 'slug' => 'apercu', 'image' => null, 'title' => '', 'summary' => '', 'excerpt' => '', 'description' => '', 'body' => '', 'location' => '', 'author' => '', 'period_label' => '', 'extra_label' => '', 'read_minutes' => 3];
        foreach (self::FIELDS[$type]['text'] as $f => $max) {
            $v = $r->post($f);
            $row[$f] = is_string($v) ? mb_substr(trim(str_replace("\0", '', $v)), 0, $max) : ($row[$f] ?? '');
        }
        foreach (self::FIELDS[$type]['rich'] as $f) {
            $v = $r->post($f);
            $row[$f] = is_string($v) ? HtmlSanitizer::clean($v) : ($row[$f] ?? '');
        }
        $dt = static function ($v): ?string {
            $d = is_string($v) ? \DateTime::createFromFormat('Y-m-d\TH:i', $v) : false;
            return $d ? $d->format('Y-m-d H:i:s') : null;
        };
        if ($type === 'projets') {
            $row['domain'] = array_key_exists((string) $r->post('domain'), Taxonomy::DOMAINS) ? $r->post('domain') : ($row['domain'] ?? 'developpement');
            $row['status'] = array_key_exists((string) $r->post('status'), Taxonomy::PROJECT_STATUS) ? $r->post('status') : ($row['status'] ?? 'ongoing');
        } elseif ($type === 'actualites') {
            $row['category'] = array_key_exists((string) $r->post('category'), Taxonomy::ARTICLE_CATEGORIES) ? $r->post('category') : ($row['category'] ?? 'projet');
            $row['published_at'] = $dt($r->post('published_at')) ?? ($row['published_at'] ?? date('Y-m-d H:i:s'));
            $row['read_minutes'] = max(1, min(120, (int) $r->post('read_minutes', $row['read_minutes'])));
        } else {
            $row['starts_at'] = $dt($r->post('starts_at')) ?? ($row['starts_at'] ?? date('Y-m-d H:i:s'));
            $row['ends_at'] = $dt($r->post('ends_at')) ?: null;
        }
        Lang::force($r->post('preview_lang') === 'en' ? 'en' : 'fr');
        header('Cache-Control: no-store, private');
        header('X-Robots-Tag: noindex, nofollow');
        $this->view($map[$type][1], ['pageTitle' => 'Aperçu : ' . tr($row, 'title'), $map[$type][2] => $row, 'preview' => true]);
    }
}
