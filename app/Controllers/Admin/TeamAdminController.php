<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\TeamMember;

final class TeamAdminController extends ResourceController
{
    protected function config(): array
    {
        return [
            'key' => 'equipe', 'title' => 'Équipe', 'singular' => 'membre', 'model' => TeamMember::class,
            'columns' => ['name' => 'Nom', 'role' => 'Fonction', 'sort_order' => 'Ordre', 'is_published' => 'Affiché'],
            'fields' => [
                'name' => ['label' => 'Nom complet', 'type' => 'text', 'rules' => 'required|min:3|max:120'],
                'role' => ['label' => 'Fonction', 'type' => 'text', 'rules' => 'required|min:3|max:150'],
                'description' => ['label' => 'Courte présentation', 'type' => 'textarea', 'rows' => 3, 'rules' => 'max:400'],
                'contact' => ['label' => 'Contact public (facultatif)', 'type' => 'text', 'rules' => 'max:150', 'help' => 'Affiché sur le site : mettez seulement une adresse professionnelle.'],
                'role_en' => ['section' => 'Version anglaise (facultative : sans traduction, le français est affiché)', 'label' => 'Role (English)', 'type' => 'text', 'rules' => 'max:150'],
                'description_en' => ['label' => 'Short bio (English)', 'type' => 'textarea', 'rows' => 3, 'rules' => 'max:400'],
                'sort_order' => ['label' => "Ordre d'affichage (1 = en premier)", 'type' => 'number', 'rules' => 'required|int', 'min' => 0, 'max' => 999],
                'image' => ['label' => 'Photo (JPG, PNG ou WebP, 3 Mo max)', 'type' => 'image'],
                'is_published' => ['label' => 'Afficher sur la page « Qui sommes-nous ? »', 'type' => 'checkbox', 'rules' => 'bool'],
            ],
        ];
    }

    protected function defaults(): array
    {
        return ['is_published' => 1, 'sort_order' => 10];
    }
}
