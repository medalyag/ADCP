<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Event;

final class EventAdminController extends ResourceController
{
    protected function config(): array
    {
        return [
            'key' => 'evenements', 'title' => 'Événements', 'extra_actions' => ['apercu' => 'Aperçu', 'galerie' => 'Galerie'],
            'singular' => 'événement', 'model' => Event::class,
            'columns' => ['title' => 'Titre', 'location' => 'Lieu', 'starts_at' => ['Début', 'datetime'], 'is_published' => 'Publié'],
            'fields' => [
                'title' => ['label' => 'Titre', 'type' => 'text', 'rules' => 'required|min:3|max:200'],
                'summary' => ['label' => 'Résumé', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|min:10|max:400'],
                'description' => ['label' => 'Description détaillée', 'type' => 'richtext', 'rules' => 'max:300000'],
                'location' => ['label' => 'Lieu', 'type' => 'text', 'rules' => 'max:150'],
                'starts_at' => ['label' => 'Début', 'type' => 'datetime', 'rules' => 'required|datetime'],
                'ends_at' => ['label' => 'Fin (facultatif)', 'type' => 'datetime', 'rules' => 'datetime'],
                'title_en' => ['section' => 'Version anglaise (facultative : sans traduction, le français est affiché)', 'label' => 'Title (English)', 'type' => 'text', 'rules' => 'max:200'],
                'summary_en' => ['label' => 'Summary (English)', 'type' => 'textarea', 'rows' => 3, 'rules' => 'max:400'],
                'description_en' => ['label' => 'Detailed description (English)', 'type' => 'richtext', 'rules' => 'max:300000'],
                'location_en' => ['label' => 'Venue (English)', 'type' => 'text', 'rules' => 'max:150'],
                'image' => ['label' => 'Image (JPG, PNG ou WebP, 3 Mo max)', 'type' => 'image'],
                'is_published' => ['label' => 'Publié sur le site', 'type' => 'checkbox', 'rules' => 'bool'],
            ],
        ];
    }

    protected function afterDelete(int $id): void
    {
        \App\Models\Gallery::deleteAllFor('evenements', $id);
    }

    protected function defaults(): array
    {
        return ['is_published' => 1];
    }

    protected function extraValidate(array $data, array $errors): array
    {
        if (!isset($errors['starts_at']) && !isset($errors['ends_at']) && !empty($data['ends_at']) && $data['ends_at'] < $data['starts_at']) {
            return ['ends_at' => 'La fin doit être après le début.'];
        }
        return [];
    }
}
