<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Article;
use App\Models\Event;
use App\Models\Project;

final class PageController extends Controller
{
    public function home(Request $r): void
    {
        $this->view('pages/home', [
            'pageTitle' => 'Accueil',
            'projects' => Project::latest(2),
            'articles' => Article::latest(3),
            'events' => Event::upcoming(3),
        ]);
    }

    public function about(Request $r): void
    {
        $grouped = [];
        foreach (\App\Models\Document::published() as $d) {
            $grouped[$d['category']][] = $d;
        }
        $this->view('pages/about', ['pageTitle' => 'Qui sommes-nous ?', 'docGroups' => $grouped]);
    }
}
