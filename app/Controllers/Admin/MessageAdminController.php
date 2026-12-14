<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Core\Csv;
use App\Core\Validator;
use App\Models\Message;
use App\Models\Taxonomy;

final class MessageAdminController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('admin/messages/index', ['pageTitle' => 'Messages de contact', 'rows' => Message::all()], 'layouts/admin');
    }

    public function show(Request $r, string $id): void
    {
        $m = Message::find((int) $id);
        if ($m === null) {
            View::renderError(404);
            return;
        }
        if (!(int) $m['is_read']) {
            Message::markRead((int) $id);
        }
        $this->view('admin/messages/show', ['pageTitle' => 'Message', 'm' => $m], 'layouts/admin');
    }

    public function toggle(Request $r, string $id): void
    {
        $m = Message::find((int) $id);
        if ($m === null) {
            View::renderError(404);
            return;
        }
        Message::markRead((int) $id, !(int) $m['is_read']);
        $this->redirect('/admin/messages');
    }

    public function followUp(Request $r, string $id): void
    {
        if (Message::find((int) $id) === null) {
            View::renderError(404);
            return;
        }
        [$d, $errors] = Validator::check($r->allPost(), ['status' => 'required|in:' . Taxonomy::keys(Taxonomy::MESSAGE_STATUS), 'admin_note' => 'max:2000'], ['status' => 'Statut', 'admin_note' => 'Note']);
        if ($errors !== []) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect('/admin/messages/' . (int) $id);
        }
        Message::setFollowUp((int) $id, $d['status'], $d['admin_note']);
        Audit::log('update', 'message', (int) $id);
        Session::flash('success', 'Suivi enregistré.');
        $this->redirect('/admin/messages/' . (int) $id);
    }

    public function export(Request $r): void
    {
        Audit::log('export', 'messages');
        Csv::send('messages-adcp-' . date('Y-m-d') . '.csv',
            ['Date', 'Nom', 'Email', 'Téléphone', 'Sujet', 'Région', 'Statut', 'Message', 'Note interne'],
            array_map(static fn($m) => [$m['created_at'], $m['name'], $m['email'], $m['phone'], Taxonomy::CONTACT_SUBJECTS[$m['subject']] ?? $m['subject'],
                Taxonomy::REGIONS[$m['region']] ?? $m['region'], Taxonomy::MESSAGE_STATUS[$m['status']] ?? $m['status'], $m['message'], $m['admin_note']], Message::all()));
    }

    public function destroy(Request $r, string $id): void
    {
        if (Message::find((int) $id) === null) {
            View::renderError(404);
            return;
        }
        Message::delete((int) $id);
        Audit::log('delete', 'message', (int) $id);
        Session::flash('success', 'Message supprimé.');
        $this->redirect('/admin/messages');
    }
}
