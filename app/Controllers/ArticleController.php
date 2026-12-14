<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\View;
use App\Models\Article;
use App\Models\Taxonomy;

final class ArticleController extends Controller
{
    public function index(Request $r): void
    {
        $category = (string) $r->query('categorie', '');
        $category = array_key_exists($category, Taxonomy::ARTICLE_CATEGORIES) ? $category : null;
        $q = $r->query('q', '');
        $q = is_string($q) ? mb_substr(trim($q), 0, 80) : '';
        $page = (int) $r->query('page', 1);

        $result = Article::paginate($category, $q, $page);
        $this->view('pages/news', [
            'pageTitle' => 'Actualités',
            'result' => $result,
            'category' => $category,
            'q' => $q,
            'counts' => Article::countsByCategory(),
        ]);
    }

    public function show(Request $r, string $slug): void
    {
        $article = Article::findPublished($slug);
        if ($article === null) {
            View::renderError(404);
            return;
        }
        $this->view('pages/article', ['pageTitle' => $article['title'], 'article' => $article, 'metaDescription' => mb_substr((string) $article['excerpt'], 0, 200), 'ogImage' => og_image($article['image'] ?? null)]);
    }
}
