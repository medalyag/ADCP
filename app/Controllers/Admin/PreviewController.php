<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\View;
use App\Models\Article;
use App\Models\Event;
use App\Models\Project;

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
}
