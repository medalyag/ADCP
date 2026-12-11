<?php
/**
 * Copiez ce fichier en config/config.php et remplissez les valeurs.
 * config/config.php est ignore par Git : ne le publiez JAMAIS.
 */
return [
    // 'production' : aucune erreur affichee. 'development' : erreurs visibles (en local seulement).
    'env' => 'production',

    // Si le site est dans un sous-dossier (ex: /adcp), mettez '/adcp'. Sinon ''.
    'base_path' => '',

    // Forcer HTTPS (activez-le quand le certificat SSL est actif)
    'force_https' => true,

    'db' => [
        'host'     => 'sqlXXX.infinityfree.com',
        'name'     => 'if0_XXXXXXXX_adcp',
        'user'     => 'if0_XXXXXXXX',
        'password' => 'CHANGER_MOI',
        'charset'  => 'utf8mb4',
    ],

    // Jeton d'installation : sert UNE FOIS a creer le premier administrateur
    // (page /admin/setup). Mettez une longue valeur aleatoire (40+ caracteres).
    'setup_token' => 'CHANGER_MOI_VALEUR_ALEATOIRE_LONGUE',

    // Cle secrete pour hacher les IP (anti-spam sans stocker l'IP en clair)
    'app_key' => 'CHANGER_MOI_AUTRE_VALEUR_ALEATOIRE_LONGUE',

    // Email affiche dans l'admin comme destinataire de reference (information seulement)
    'contact_email' => 'contact@exemple.org',
];
