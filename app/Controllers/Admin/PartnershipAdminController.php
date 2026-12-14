<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Csv;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Partnership;
use App\Models\Taxonomy;

final class PartnershipAdminController extends Controller
{
    public function index(Request $r): void
    {
        $status = (string) $r->query('statut', '');
        $status = array_key_exists($status, Taxonomy::PARTNER_STATUS) ? $status : null;
        $this->view('admin/partnerships/index', [
            'pageTitle' => 'Offres de partenariat', 'rows' => Partnership::all($status), 'status' => $status,
        ], 'layouts/admin');
    }

    public function export(Request $r): void
    {
        Audit::log('export', 'partenariats');
        Csv::send('partenariats-adcp-' . date('Y-m-d') . '.csv',
            ['Date', 'Organisation', 'Contact', 'Email', 'Téléphone', 'Site web', 'Type', 'Statut', 'Proposition', 'Note interne'],
            array_map(static fn($o) => [$o['created_at'], $o['organization'], $o['contact_name'], $o['email'], $o['phone'], $o['website'], $o['type'],
                Taxonomy::PARTNER_STATUS[$o['status']] ?? $o['status'], $o['proposal'], $o['admin_note']], Partnership::all()));
    }

    public function show(Request $r, string $id): void
    {
        $o = Partnership::find((int) $id);
        if ($o === null) {
            View::renderError(404);
            return;
        }
        $this->view('admin/partnerships/show', ['pageTitle' => 'Offre de partenariat', 'o' => $o, 'errors' => Session::pullErrors()], 'layouts/admin');
    }

    public function update(Request $r, string $id): void
    {
        if (Partnership::find((int) $id) === null) {
            View::renderError(404);
            return;
        }
        [$data, $errors] = Validator::check($r->allPost(), [
            'status' => 'required|in:' . Taxonomy::keys(Taxonomy::PARTNER_STATUS),
            'admin_note' => 'max:5000',
        ], ['status' => 'Le statut', 'admin_note' => 'La note']);
        if ($errors !== []) {
            Session::flashErrors($errors);
            $this->redirect('/admin/partenariats/' . (int) $id);
        }
        Partnership::updateStatus((int) $id, $data['status'], $data['admin_note']);
        Audit::log('update', 'partnership', (int) $id);
        Session::flash('success', 'Offre mise à jour.');
        $this->redirect('/admin/partenariats/' . (int) $id);
    }

    public function destroy(Request $r, string $id): void
    {
        if (Partnership::find((int) $id) === null) {
            View::renderError(404);
            return;
        }
        Partnership::delete((int) $id);
        Audit::log('delete', 'partnership', (int) $id);
        Session::flash('success', 'Offre supprimée.');
        $this->redirect('/admin/partenariats');
    }
}
