<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\TwoFactor;
use App\Core\Validator;
use App\Core\View;
use App\Models\Taxonomy;
use App\Models\User;

/** Gestion des comptes : reservee au role admin (verifie par le routeur). Pas de suppression : on desactive. */
final class UserAdminController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('admin/users/index', ['pageTitle' => 'Utilisateurs', 'rows' => User::all()], 'layouts/admin');
    }

    public function create(Request $r): void
    {
        $this->view('admin/users/form', ['pageTitle' => 'Nouvel utilisateur', 'u' => null, 'errors' => Session::pullErrors()], 'layouts/admin');
        Session::clearOld();
    }

    public function store(Request $r): void
    {
        [$data, $errors] = $this->validate($r, null);
        $password = (string) $r->post('password', '');
        $pwError = PasswordRules::check($password, (string) $r->post('password_confirm', ''), (string) ($data['email'] ?? ''));
        if ($pwError !== null) {
            $errors['password'] = $pwError;
        }
        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/admin/utilisateurs/nouveau');
        }
        $id = User::create($data['name'], $data['email'], Auth::hash($password), $data['role']);
        Audit::log('user_create', 'user', $id);
        Session::flash('success', 'Utilisateur créé.');
        $this->redirect('/admin/utilisateurs');
    }

    public function edit(Request $r, string $id): void
    {
        $u = User::find((int) $id);
        if ($u === null) {
            View::renderError(404);
            return;
        }
        $this->view('admin/users/form', ['pageTitle' => 'Modifier un utilisateur', 'u' => $u, 'errors' => Session::pullErrors()], 'layouts/admin');
        Session::clearOld();
    }

    public function update(Request $r, string $id): void
    {
        $id = (int) $id;
        $u = User::find($id);
        if ($u === null) {
            View::renderError(404);
            return;
        }
        [$data, $errors] = $this->validate($r, $id);

        $isSelf = $id === Auth::id();
        // Garde-fous : on ne peut pas se retirer ses propres droits ni supprimer le dernier admin actif
        if ($isSelf && ($data['role'] !== 'admin' || (int) $data['active'] !== 1)) {
            $errors['role'] = 'Vous ne pouvez pas retirer vos propres droits ni désactiver votre compte.';
        }
        $wasActiveAdmin = $u['role'] === 'admin' && (int) $u['active'] === 1;
        $staysActiveAdmin = ($data['role'] ?? '') === 'admin' && (int) ($data['active'] ?? 0) === 1;
        if ($wasActiveAdmin && !$staysActiveAdmin && User::activeAdminCount() <= 1) {
            $errors['role'] = 'Il doit rester au moins un administrateur actif.';
        }
        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/admin/utilisateurs/' . $id . '/modifier');
        }
        User::update($id, $data['name'], $data['email'], $data['role'], (int) $data['active']);
        Audit::log('user_update', 'user', $id);
        Session::flash('success', 'Utilisateur mis à jour.');
        $this->redirect('/admin/utilisateurs');
    }

    public function resetPassword(Request $r, string $id): void
    {
        $id = (int) $id;
        $u = User::find($id);
        if ($u === null) {
            View::renderError(404);
            return;
        }
        $password = (string) $r->post('password', '');
        $err = PasswordRules::check($password, (string) $r->post('password_confirm', ''), $u['email']);
        if ($err !== null) {
            Session::flashErrors(['password' => $err]);
            $this->redirect('/admin/utilisateurs/' . $id . '/modifier');
        }
        User::setPassword($id, Auth::hash($password));
        if ($id === Auth::id()) {
            Auth::refreshSessionEpoch();
        }
        Audit::log('user_password_reset', 'user', $id);
        Session::flash('success', 'Mot de passe modifié.');
        $this->redirect('/admin/utilisateurs');
    }

    /** Un admin peut retirer la 2FA d'un collegue qui a perdu son telephone ET ses codes de secours. */
    public function resetTwoFactor(Request $r, string $id): void
    {
        $id = (int) $id;
        if (User::find($id) === null) {
            View::renderError(404);
            return;
        }
        TwoFactor::disable($id);
        if ($id === Auth::id()) {
            Auth::refreshSessionEpoch();
        }
        Audit::log('2fa_reset_by_admin', 'user', $id);
        Session::flash('success', 'Double authentification retirée pour cet utilisateur.');
        $this->redirect('/admin/utilisateurs/' . $id . '/modifier');
    }

    private function validate(Request $r, ?int $id): array
    {
        $in = $r->allPost();
        $in['email'] = strtolower((string) ($in['email'] ?? ''));
        [$data, $errors] = Validator::check($in, [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email',
            'role' => 'required|in:' . Taxonomy::keys(Taxonomy::ROLES),
            'active' => 'bool',
        ], ['name' => 'Le nom', 'email' => "L'email", 'role' => 'Le rôle']);
        if ($id === null) {
            $data['active'] = 1;
        }
        if (!isset($errors['email']) && User::emailTaken($data['email'], $id ?? 0)) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }
        return [$data, $errors];
    }
}
