<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Config;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(Request $r): void
    {
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');
        if (Auth::user() !== null) {
            $this->redirect('/admin');
        }
        $this->view('admin/login', ['pageTitle' => 'Connexion', 'error' => Session::pullFlash('error')], 'layouts/auth');
    }

    public function login(Request $r): void
    {
        $email = $r->post('email');
        $password = $r->post('password');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $password = is_string($password) ? $password : '';

        if ($email === '' || $password === '' || strlen($password) > 1024 || strlen($email) > 190) {
            Session::flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('/admin/login');
        }

        $result = Auth::attempt($email, $password, $r->ip());
        if ($result === 'locked') {
            Session::flash('error', 'Trop de tentatives. Réessayez dans 15 minutes.');
            $this->redirect('/admin/login');
        }
        if ($result === 'totp') {
            $this->redirect('/admin/verification');
        }
        if ($result !== true) {
            Session::flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('/admin/login');
        }
        $this->redirect('/admin');
    }

    public function showSecondFactor(Request $r): void
    {
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');
        if (Auth::pending2fa() === null) {
            $this->redirect('/admin/login');
        }
        $this->view('admin/verification', ['pageTitle' => 'Vérification', 'error' => Session::pullFlash('error')], 'layouts/auth');
    }

    public function secondFactor(Request $r): void
    {
        $code = $r->post('code');
        $code = is_string($code) ? substr(trim($code), 0, 20) : '';
        $result = Auth::verifySecondFactor($code, $r->ip());
        if ($result === true) {
            $this->redirect('/admin');
        }
        if ($result === 'locked') {
            Session::flash('error', 'Trop de tentatives. Réessayez dans 15 minutes.');
            $this->redirect('/admin/login');
        }
        if (Auth::pending2fa() === null) {
            Session::flash('error', 'La vérification a expiré. Reconnectez-vous.');
            $this->redirect('/admin/login');
        }
        Session::flash('error', 'Code incorrect ou expiré.');
        $this->redirect('/admin/verification');
    }

    public function logout(Request $r): void
    {
        Audit::log('logout', 'user', Auth::id());
        Auth::logout();
        $this->redirect('/admin/login');
    }

    /** Creation du tout premier administrateur : possible UNIQUEMENT si aucun compte n'existe ET avec le jeton de config. */
    public function showSetup(Request $r): void
    {
        if (!$this->setupAllowed()) {
            View::renderError(404);
            return;
        }
        $this->view('admin/setup', ['pageTitle' => 'Installation', 'errors' => Session::pullErrors()], 'layouts/auth');
        Session::clearOld();
    }

    public function setup(Request $r): void
    {
        if (!$this->setupAllowed()) {
            View::renderError(404);
            return;
        }
        $token = (string) $r->post('setup_token', '');
        $expected = (string) Config::get('setup_token', '');
        $errors = [];
        if ($expected === '' || str_starts_with($expected, 'CHANGER') || strlen($expected) < 30) {
            $errors['setup_token'] = "Le jeton d'installation n'est pas configuré dans config/config.php (40 caractères aléatoires minimum).";
        } elseif (!hash_equals($expected, $token)) {
            $errors['setup_token'] = "Jeton d'installation incorrect.";
        }
        $name = trim((string) $r->post('name', ''));
        $email = strtolower(trim((string) $r->post('email', '')));
        $password = (string) $r->post('password', '');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors['name'] = 'Le nom est obligatoire.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $errors['email'] = "L'email n'est pas valide.";
        }
        $pwError = PasswordRules::check($password, (string) $r->post('password_confirm', ''), $email);
        if ($pwError !== null) {
            $errors['password'] = $pwError;
        }
        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/admin/setup');
        }
        $id = User::create($name, $email, Auth::hash($password), 'admin');
        Audit::log('setup_admin', 'user', $id, $id);
        Session::flash('error', 'Compte administrateur créé. Connectez-vous.');
        $this->redirect('/admin/login');
    }

    private function setupAllowed(): bool
    {
        return User::count() === 0;
    }
}
