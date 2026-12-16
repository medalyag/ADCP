<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;

/** Lecture du journal d'activite (administrateurs uniquement). */
final class ActivityController extends Controller
{
    public const LABELS = [
        'login' => 'Connexion', 'logout' => 'Déconnexion', '2fa_failed' => 'Code 2FA refusé', '2fa_enable' => '2FA activée',
        '2fa_disable' => '2FA désactivée', '2fa_disable_failed' => 'Désactivation 2FA refusée', '2fa_reset_by_admin' => '2FA retirée par un admin',
        'create' => 'Création', 'update' => 'Modification', 'delete' => 'Suppression', 'backup_download' => 'Sauvegarde téléchargée',
        'password_change' => 'Mot de passe changé', 'password_reset' => 'Mot de passe réinitialisé',
        'login_failed' => 'Connexion refusée', 'login_locked' => 'Connexion bloquée (trop d\'essais)', 'password_change_failed' => 'Changement de mot de passe refusé',
        'export' => 'Export de données', 'user_create' => 'Compte créé', 'user_update' => 'Compte modifié', 'user_password_reset' => 'Mot de passe réinitialisé par un admin',
        'setup_admin' => 'Premier administrateur créé', 'backup_denied' => 'Sauvegarde refusée', 'reauth_failed' => 'Ré-authentification refusée',
        'reauth_locked' => 'Ré-authentification bloquée',
    ];
    private const PER_PAGE = 50;

    public function index(Request $r): void
    {
        $actions = array_column(Database::all('SELECT DISTINCT action FROM audit_log ORDER BY action'), 'action');
        $filter = (string) $r->query('action', '');
        if (!in_array($filter, $actions, true)) {
            $filter = '';
        }
        $page = max(1, (int) $r->query('page', 1));
        $where = $filter !== '' ? 'WHERE a.action = ?' : '';
        $params = $filter !== '' ? [$filter] : [];
        $total = (int) Database::value("SELECT COUNT(*) FROM audit_log a $where", $params);
        $rows = Database::all(
            "SELECT a.created_at, a.action, a.entity, a.entity_id, u.name FROM audit_log a LEFT JOIN users u ON u.id = a.user_id $where
             ORDER BY a.id DESC LIMIT " . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            $params
        );
        $this->view('admin/activity', [
            'pageTitle' => 'Activité', 'rows' => $rows, 'actions' => $actions, 'filter' => $filter,
            'page' => $page, 'pages' => max(1, (int) ceil($total / self::PER_PAGE)), 'labels' => self::LABELS,
        ], 'layouts/admin');
    }
}
