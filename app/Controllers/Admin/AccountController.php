<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;

final class AccountController extends Controller
{
    public function show(Request $r): void
    {
        $this->view('admin/account', ['pageTitle' => 'Mon compte', 'errors' => Session::pullErrors()], 'layouts/admin');
    }

    public function changePassword(Request $r): void
    {
        $id = (int) Auth::id();
        $user = Auth::user();
        $hash = User::passwordHash($id);
        $current = (string) $r->post('current_password', '');
        $new = (string) $r->post('password', '');

        $error = null;
        if ($hash === null || !password_verify($current, $hash)) {
            $error = 'Le mot de passe actuel est incorrect.';
            Audit::log('password_change_failed', 'user', $id);
        } else {
            $error = PasswordRules::check($new, (string) $r->post('password_confirm', ''), (string) $user['email']);
        }
        if ($error !== null) {
            Session::flashErrors(['password' => $error]);
            $this->redirect('/admin/compte');
        }
        User::setPassword($id, Auth::hash($new));
        Session::regenerate();
        Audit::log('password_change', 'user', $id);
        Session::flash('success', 'Mot de passe modifié.');
        $this->redirect('/admin/compte');
    }
}
