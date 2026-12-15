<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Article;
use App\Models\Taxonomy;

final class ArticleAdminController extends ResourceController
{
    protected function config(): array
    {
        $cats = array_map(fn($c) => $c['label'], Taxonomy::ARTICLE_CATEGORIES);
        return [
            'extra_actions' => ['apercu' => 'Aperçu'], 'key' => 'actualites', 'title' => 'Actualités', 'singular' => 'actualité', 'model' => Article::class,
            'columns' => ['title' => 'Titre', 'category' => ['Catégorie', Taxonomy::ARTICLE_CATEGORIES, 'label'], 'published_at' => ['Date', 'datetime'], 'is_published' => 'Publié'],
            'fields' => [
                'title' => ['label' => 'Titre', 'type' => 'text', 'rules' => 'required|min:3|max:200'],
                'excerpt' => ['label' => 'Extrait (affiché dans la liste)', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|min:10|max:500'],
                'body' => ['label' => "Contenu de l'article", 'type' => 'richtext', 'rules' => 'max:300000'],
                'category' => ['label' => 'Catégorie', 'type' => 'select', 'options' => $cats, 'rules' => 'required|in:' . Taxonomy::keys(Taxonomy::ARTICLE_CATEGORIES)],
                'author' => ['label' => 'Auteur', 'type' => 'text', 'rules' => 'max:120'],
                'location' => ['label' => 'Lieu', 'type' => 'text', 'rules' => 'max:150'],
                'read_minutes' => ['label' => 'Temps de lecture (minutes)', 'type' => 'number', 'rules' => 'required|int'],
                'published_at' => ['label' => 'Date de publication (une date future programme la parution)', 'type' => 'datetime', 'rules' => 'required|datetime'],
                'title_en' => ['section' => 'Version anglaise (facultative : sans traduction, le français est affiché)', 'label' => 'Title (English)', 'type' => 'text', 'rules' => 'max:200'],
                'excerpt_en' => ['label' => 'Excerpt (English)', 'type' => 'textarea', 'rows' => 3, 'rules' => 'max:500'],
                'body_en' => ['label' => 'Article content (English)', 'type' => 'richtext', 'rules' => 'max:300000'],
                'location_en' => ['label' => 'Location (English)', 'type' => 'text', 'rules' => 'max:150'],
                'image' => ['label' => 'Image (JPG, PNG ou WebP, 3 Mo max)', 'type' => 'image'],
                'is_featured' => ['label' => 'Article à la une (un seul à la fois)', 'type' => 'checkbox', 'rules' => 'bool'],
                'is_published' => ['label' => 'Publié sur le site', 'type' => 'checkbox', 'rules' => 'bool'],
            ],
        ];
    }

    protected function defaults(): array
    {
        return ['is_published' => 1, 'read_minutes' => 3, 'published_at' => date('Y-m-d\TH:i')];
    }

    protected function extraValidate(array $data, array $errors): array
    {
        if (!isset($errors['read_minutes']) && ((int) $data['read_minutes'] < 1 || (int) $data['read_minutes'] > 120)) {
            return ['read_minutes' => 'Le temps de lecture doit être entre 1 et 120 minutes.'];
        }
        return [];
    }

    protected function afterSave(int $id, array $data): void
    {
        if (!empty($data['is_featured'])) {
            Article::clearFeatured($id);
        }
    }
}
