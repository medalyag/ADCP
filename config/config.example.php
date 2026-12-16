<?php
/**
 * Copiez ce fichier en config/config.php et remplissez les valeurs.
 * config/config.php est ignore par Git : ne le publiez JAMAIS.
 */
return [
    // 'production' : aucune erreur affichee. 'development' : erreurs visibles (en local seulement).
    'env' => 'production',

    // Adresse SECRETE de l'administration : 10 a 60 caracteres (minuscules, chiffres, tirets).
    // Exemple : "gestion-k7q2m9x4vb". /admin ne fonctionnera plus (404). Ne la partagez qu'aux membres.
    'admin_path' => 'CHANGER-par-un-secret-aleatoire',

    // Adresse publique du site (sans / final) : sert au plan du site (sitemap.xml) pour Google.
    'site_url' => 'https://VOTRE-SITE.example',

    // Si le site est dans un sous-dossier (ex: /adcp), mettez '/adcp'. Sinon ''.
    'base_path' => '',

    // Forcer HTTPS (activez-le quand le certificat SSL est actif)
    'force_https' => true,

    // 2FA obligatoire pour TOUS les comptes (admins et editeurs). Ne mettez false qu'en test local.
    'require_2fa' => true,

    // Adresses IP des proxys de confiance (ex: ['10.0.0.1']). Laissez vide si le site n'est pas derriere un proxy :
    // l'en-tete X-Forwarded-For n'est alors jamais lu. Sur InfinityFree, laissez vide (voir docs/DEPLOIEMENT.md).
    'trusted_proxies' => [],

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
