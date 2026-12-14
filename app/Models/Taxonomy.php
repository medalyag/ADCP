<?php
declare(strict_types=1);

namespace App\Models;

/** Listes fermees (domaines, categories...) : toute valeur hors liste est refusee. */
final class Taxonomy
{
    public const DOMAINS = [
        'securite'      => ['label' => 'Sécurité & Paix', 'title' => 'Sécurité & Consolidation de la Paix', 'subtitle' => 'Renforcement des capacités en gestion des risques sécuritaires', 'icon' => 'fa-shield-alt'],
        'developpement' => ['label' => 'Développement Local', 'title' => 'Développement Local & Décentralisation', 'subtitle' => 'Renforcement des capacités des acteurs du développement local', 'icon' => 'fa-users'],
        'femmes'        => ['label' => 'Autonomisation des Femmes', 'title' => 'Autonomisation des Femmes & Lutte contre les VBG', 'subtitle' => 'Promotion des droits des femmes et développement local', 'icon' => 'fa-female'],
        'hydraulique'   => ['label' => 'Hydraulique & Eau', 'title' => "Hydraulique & Accès à l'Eau", 'subtitle' => "Accès durable à l'eau potable pour les communautés", 'icon' => 'fa-tint'],
        'education'     => ['label' => 'Éducation & Formation', 'title' => 'Éducation & Formation Professionnelle', 'subtitle' => "Accès à l'éducation et développement des compétences", 'icon' => 'fa-graduation-cap'],
    ];

    public const ARTICLE_CATEGORIES = [
        'securite'    => ['label' => 'Sécurité & Paix', 'icon' => 'fa-shield-alt'],
        'projet'      => ['label' => 'Projets', 'icon' => 'fa-project-diagram'],
        'temoignage'  => ['label' => 'Témoignages', 'icon' => 'fa-comment'],
        'rapport'     => ['label' => 'Rapports', 'icon' => 'fa-file-alt'],
        'partenariat' => ['label' => 'Partenariats', 'icon' => 'fa-handshake'],
    ];

    public const PROJECT_STATUS = [
        'planned'   => 'Planifié',
        'ongoing'   => 'En cours',
        'completed' => 'Terminé',
    ];

    public const CONTACT_SUBJECTS = [
        'information' => "Information sur l'ADCP",
        'partnership' => 'Proposition de partenariat',
        'project'     => 'Projet de développement',
        'reporting'   => 'Suivi et évaluation',
        'volunteer'   => 'Volontariat / Stage',
        'press'       => 'Presse & Médias',
        'other'       => 'Autre',
    ];

    public const REGIONS = [
        'segou'    => 'Région de Ségou',
        'sebougou' => 'Sébougou',
        'mopti'    => 'Région de Mopti',
        'bamako'   => 'District de Bamako',
        'kayes'    => 'Région de Kayes',
        'other'    => 'Autre région',
    ];

    public const PARTNER_TYPES = [
        'institutionnel' => 'Partenariat institutionnel (État, collectivités)',
        'ong'            => 'ONG nationale ou internationale',
        'societe_civile' => 'Société civile / association',
        'financier'      => 'Financement / bailleur',
        'technique'      => 'Appui technique / expertise',
        'autre'          => 'Autre',
    ];

    public const MESSAGE_STATUS = ['new' => 'À traiter', 'in_progress' => 'En cours', 'done' => 'Traité'];

    public const PARTNER_STATUS = [
        'new'       => 'Nouvelle',
        'reviewing' => 'En étude',
        'accepted'  => 'Acceptée',
        'declined'  => 'Déclinée',
    ];

    public const ROLES = [
        'admin'  => 'Administrateur (tout gérer, y compris les comptes)',
        'editor' => 'Éditeur (contenus, messages et offres)',
    ];

    public static function keys(array $list): string
    {
        return implode(',', array_keys($list));
    }
}
