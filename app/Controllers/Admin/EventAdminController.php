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
                'description' => ['label' => 'Description détaillée', 'type' => 'textarea', 'rows' => 8, 'rules' => 'max:20000', 'help' => 'Séparez les paragraphes par une ligne vide. Mise en forme : **gras**, *italique*, ## Titre, liste avec « - », lien [texte](https://…). Le HTML n’est pas interprété.'],
                'location' => ['label' => 'Lieu', 'type' => 'text', 'rules' => 'max:150'],
                'starts_at' => ['label' => 'Début', 'type' => 'datetime', 'rules' => 'required|datetime'],
                'ends_at' => ['label' => 'Fin (facultatif)', 'type' => 'datetime', 'rules' => 'datetime'],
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
