<?php
declare(strict_types=1);

use App\Controllers\Admin\AccountController;
use App\Controllers\Admin\ArticleAdminController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\EventAdminController;
use App\Controllers\Admin\MessageAdminController;
use App\Controllers\Admin\PartnershipAdminController;
use App\Controllers\Admin\ProjectAdminController;
use App\Controllers\Admin\StatsController;
use App\Controllers\Admin\BackupController;
use App\Controllers\Admin\ActivityController;
use App\Controllers\Admin\UserAdminController;
use App\Controllers\ArticleController;
use App\Controllers\ContactController;
use App\Controllers\EventController;
use App\Controllers\PageController;
use App\Controllers\PartnershipController;
use App\Controllers\SeoController;
use App\Controllers\ProjectController;
use App\Controllers\DocumentController;
use App\Controllers\SupportController;
use App\Controllers\Admin\DocumentAdminController;
use App\Controllers\Admin\GalleryAdminController;
use App\Controllers\Admin\IndicatorAdminController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\PreviewController;
use App\Controllers\Admin\EditorController;
use App\Controllers\Admin\TeamAdminController;

/** @var App\Core\Router $router */

// ---------------------------------------------------------------- Site public
$router->get('/', [PageController::class, 'home']);
$router->get('/a-propos', [PageController::class, 'about']);

$router->get('/actions', [ProjectController::class, 'index']);
$router->get('/actions/{slug}', [ProjectController::class, 'show']);

$router->get('/actualites', [ArticleController::class, 'index']);
$router->get('/actualites/{slug}', [ArticleController::class, 'show']);

$router->get('/evenements', [EventController::class, 'index']);
$router->get('/evenements/{slug}', [EventController::class, 'show']);

$router->get('/documents', [DocumentController::class, 'index']);
$router->get('/documents/{id}/telecharger', [DocumentController::class, 'download']);
$router->get('/soutenir', [SupportController::class, 'index']);

$router->get('/contact', [ContactController::class, 'show']);
$router->post('/contact', [ContactController::class, 'send']);

$router->get('/partenariat', [PartnershipController::class, 'show']);
$router->post('/partenariat', [PartnershipController::class, 'send']);

// ------------------------------------------------------------ Administration
$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->get('/robots.txt', [SeoController::class, 'robots']);
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/admin/verification', [AuthController::class, 'showSecondFactor']);
$router->post('/admin/verification', [AuthController::class, 'secondFactor']);
$router->get('/admin/setup', [AuthController::class, 'showSetup']);
$router->post('/admin/setup', [AuthController::class, 'setup']);
$router->post('/admin/logout', [AuthController::class, 'logout'], ['auth']);

$router->get('/admin', [DashboardController::class, 'index'], ['auth']);
$router->get('/admin/sauvegarde', [BackupController::class, 'index'], ['role:admin']);
$router->post('/admin/sauvegarde/telecharger', [BackupController::class, 'download'], ['role:admin']);
$router->get('/admin/activite', [ActivityController::class, 'index'], ['role:admin']);
$router->get('/admin/statistiques', [StatsController::class, 'index'], ['auth']);
$router->get('/admin/compte', [AccountController::class, 'show'], ['auth']);
$router->post('/admin/compte/mot-de-passe', [AccountController::class, 'changePassword'], ['auth']);
$router->post('/admin/compte/2fa/preparer', [AccountController::class, 'prepareTwoFactor'], ['auth']);
$router->post('/admin/compte/2fa/activer', [AccountController::class, 'enableTwoFactor'], ['auth']);
$router->post('/admin/compte/2fa/desactiver', [AccountController::class, 'disableTwoFactor'], ['auth']);

// Contenus : projets, evenements, actualites (editeurs et administrateurs)
foreach ([
    'projets' => ProjectAdminController::class,
    'evenements' => EventAdminController::class,
    'actualites' => ArticleAdminController::class,
    'documents' => DocumentAdminController::class,
    'equipe' => TeamAdminController::class,
] as $key => $controller) {
    $router->get("/admin/$key", [$controller, 'index'], ['auth']);
    $router->get("/admin/$key/nouveau", [$controller, 'create'], ['auth']);
    $router->post("/admin/$key", [$controller, 'store'], ['auth']);
    $router->get("/admin/$key/{id}/modifier", [$controller, 'edit'], ['auth']);
    $router->post("/admin/$key/{id}", [$controller, 'update'], ['auth']);
    $router->post("/admin/$key/{id}/supprimer", [$controller, 'destroy'], ['auth']);
}

// Indicateurs de suivi-evaluation et galeries photo
$router->get('/admin/projets/{id}/indicateurs', [IndicatorAdminController::class, 'index'], ['auth']);
$router->post('/admin/projets/{id}/indicateurs', [IndicatorAdminController::class, 'store'], ['auth']);
$router->post('/admin/projets/{id}/indicateurs/{iid}', [IndicatorAdminController::class, 'update'], ['auth']);
$router->post('/admin/projets/{id}/indicateurs/{iid}/supprimer', [IndicatorAdminController::class, 'destroy'], ['auth']);
$router->post('/admin/editeur/image', [EditorController::class, 'image'], ['auth']);
$router->post('/admin/apercu/{type}', [PreviewController::class, 'draft'], ['auth']);
$router->post('/admin/apercu/{type}/{id}', [PreviewController::class, 'draft'], ['auth']);
$router->get('/admin/{type}/{id}/apercu', [PreviewController::class, 'show'], ['auth']);
$router->get('/admin/{type}/{id}/galerie', [GalleryAdminController::class, 'index'], ['auth']);
$router->post('/admin/{type}/{id}/galerie', [GalleryAdminController::class, 'store'], ['auth']);
$router->post('/admin/{type}/{id}/galerie/{imageId}/supprimer', [GalleryAdminController::class, 'destroy'], ['auth']);

$router->get('/admin/parametres', [SettingsController::class, 'index'], ['role:admin']);
$router->post('/admin/parametres', [SettingsController::class, 'update'], ['role:admin']);

// Messages et offres de partenariat
$router->get('/admin/messages', [MessageAdminController::class, 'index'], ['role:admin']);
$router->post('/admin/messages/export', [MessageAdminController::class, 'export'], ['role:admin']);
$router->get('/admin/messages/{id}', [MessageAdminController::class, 'show'], ['role:admin']);
$router->post('/admin/messages/{id}/suivi', [MessageAdminController::class, 'followUp'], ['role:admin']);
$router->post('/admin/messages/{id}/lu', [MessageAdminController::class, 'toggle'], ['role:admin']);
$router->post('/admin/messages/{id}/supprimer', [MessageAdminController::class, 'destroy'], ['role:admin']);

$router->get('/admin/partenariats', [PartnershipAdminController::class, 'index'], ['role:admin']);
$router->post('/admin/partenariats/export', [PartnershipAdminController::class, 'export'], ['role:admin']);
$router->get('/admin/partenariats/{id}', [PartnershipAdminController::class, 'show'], ['role:admin']);
$router->post('/admin/partenariats/{id}', [PartnershipAdminController::class, 'update'], ['role:admin']);
$router->post('/admin/partenariats/{id}/supprimer', [PartnershipAdminController::class, 'destroy'], ['role:admin']);

// Comptes utilisateurs : administrateurs uniquement
$router->get('/admin/utilisateurs', [UserAdminController::class, 'index'], ['role:admin']);
$router->get('/admin/utilisateurs/nouveau', [UserAdminController::class, 'create'], ['role:admin']);
$router->post('/admin/utilisateurs', [UserAdminController::class, 'store'], ['role:admin']);
$router->get('/admin/utilisateurs/{id}/modifier', [UserAdminController::class, 'edit'], ['role:admin']);
$router->post('/admin/utilisateurs/{id}', [UserAdminController::class, 'update'], ['role:admin']);
$router->post('/admin/utilisateurs/{id}/mot-de-passe', [UserAdminController::class, 'resetPassword'], ['role:admin']);
$router->post('/admin/utilisateurs/{id}/2fa-reinitialiser', [UserAdminController::class, 'resetTwoFactor'], ['role:admin']);
