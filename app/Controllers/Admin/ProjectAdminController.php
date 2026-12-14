<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Project;
use App\Models\Taxonomy;

final class ProjectAdminController extends ResourceController
{
    protected function config(): array
    {
        return [
            'key' => 'projets', 'title' => 'Projets', 'extra_actions' => ['apercu' => 'Aperçu', 'indicateurs' => 'Indicateurs', 'galerie' => 'Galerie'],
            'singular' => 'projet', 'model' => Project::class,
            'columns' => ['title' => 'Titre', 'domain' => ['Domaine', Taxonomy::DOMAINS, 'label'], 'status' => ['Statut', Taxonomy::PROJECT_STATUS], 'is_published' => 'Publié'],
            'fields' => [
                'title' => ['label' => 'Titre', 'type' => 'text', 'rules' => 'required|min:3|max:200'],
                'summary' => ['label' => 'Résumé (affiché sur les cartes)', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|min:10|max:400'],
                'description' => ['label' => 'Description détaillée', 'type' => 'textarea', 'rows' => 10, 'rules' => 'max:20000', 'help' => 'Séparez les paragraphes par une ligne vide. Mise en forme : **gras**, *italique*, ## Titre, liste avec « - », lien [texte](https://…). Le HTML n’est pas interprété.'],
                'domain' => ['label' => "Domaine d'action", 'type' => 'select', 'options' => array_map(fn($d) => $d['label'], Taxonomy::DOMAINS), 'rules' => 'required|in:' . Taxonomy::keys(Taxonomy::DOMAINS)],
                'status' => ['label' => 'Statut', 'type' => 'select', 'options' => Taxonomy::PROJECT_STATUS, 'rules' => 'required|in:' . Taxonomy::keys(Taxonomy::PROJECT_STATUS)],
                'location' => ['label' => 'Lieu', 'type' => 'text', 'rules' => 'max:150'],
                'period_label' => ['label' => 'Période (texte libre, ex. Oct 2025 - Déc 2025)', 'type' => 'text', 'rules' => 'max:100'],
                'extra_label' => ['label' => 'Information complémentaire (ex. 25 jeunes participants)', 'type' => 'text', 'rules' => 'max:150'],
                'image' => ['label' => 'Image (JPG, PNG ou WebP, 3 Mo max)', 'type' => 'image'],
                'is_published' => ['label' => 'Publié sur le site', 'type' => 'checkbox', 'rules' => 'bool'],
            ],
        ];
    }

    protected function afterDelete(int $id): void
    {
        \App\Models\Gallery::deleteAllFor('projets', $id);
    }

    protected function defaults(): array
    {
        return ['is_published' => 1, 'status' => 'ongoing'];
    }
}
