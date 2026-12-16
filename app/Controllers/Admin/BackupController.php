<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Controller;
use App\Core\Request;
use App\Core\SqlDump;

/** Sauvegarde de la base telechargeable (administrateurs uniquement, en POST + CSRF). */
final class BackupController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('admin/backup', ['pageTitle' => 'Sauvegarde'], 'layouts/admin');
    }

    public function download(Request $r): void
    {
        $err = Auth::reauthenticate((int) Auth::id(), (string) $r->post('current_password', ''));
        if ($err !== null) {
            Audit::log('backup_denied', 'database');
            Session::flash('error', $err);
            $this->redirect('/admin/sauvegarde');
        }
        Audit::log('backup_download', 'database');
        @set_time_limit(120);
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="sauvegarde-adcp-' . date('Y-m-d-His') . '.sql"');
        header('Cache-Control: no-store, no-cache, must-revalidate, private');
        header('X-Content-Type-Options: nosniff');
        SqlDump::stream();
    }
}
