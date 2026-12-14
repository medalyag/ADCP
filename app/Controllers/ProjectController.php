<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\View;
use App\Models\Project;

final class ProjectController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('pages/actions', [
            'pageTitle' => 'Nos Actions',
            'byDomain' => Project::publishedByDomain(),
        ]);
    }

    public function show(Request $r, string $slug): void
    {
        $project = Project::findPublished($slug);
        if ($project === null) {
            View::renderError(404);
            return;
        }
        $this->view('pages/project', ['pageTitle' => $project['title'], 'project' => $project, 'metaDescription' => mb_substr((string) $project['summary'], 0, 200), 'ogImage' => og_image($project['image'] ?? null)]);
    }
}
