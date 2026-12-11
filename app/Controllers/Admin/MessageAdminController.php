<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Models\Message;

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
