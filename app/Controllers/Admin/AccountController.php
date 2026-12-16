<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Totp;
use App\Core\TwoFactor;
use App\Models\User;

final class AccountController extends Controller
{
    public function show(Request $r): void
    {
        $id = (int) Auth::id();
        $pending = Session::get('totp_setup');
        $this->view('admin/account', [
            'pageTitle' => 'Mon compte',
            'errors' => Session::pullErrors(),
            'twoFactorOn' => TwoFactor::isEnabled($id),
            'recoveryLeft' => TwoFactor::remainingRecoveryCodes($id),
            'setupSecret' => is_string($pending) ? $pending : null,
            'setupUri' => is_string($pending) ? Totp::uri($pending, (string) Auth::user()['email']) : null,
            'newCodes' => Session::pullFlash('recovery_codes'),
        ], 'layouts/admin');
    }

    /** Etape 1 : genere une cle (gardee en session, pas encore en base). */
    public function prepareTwoFactor(Request $r): void
    {
        if (TwoFactor::isEnabled((int) Auth::id())) {
            $this->redirect('/admin/compte');
        }
        try {
            Totp::encrypt('test'); // verifie que openssl et app_key sont utilisables AVANT de montrer une cle
        } catch (\Throwable $e) {
            error_log('2FA indisponible : ' . $e->getMessage());
            Session::flashErrors(['twofactor' => "La double authentification n'est pas disponible : vérifiez app_key dans config/config.php."]);
            $this->redirect('/admin/compte');
        }
        Session::set('totp_setup', Totp::generateSecret());
        $this->redirect('/admin/compte');
    }

    /** Etape 2 : l'utilisateur prouve qu'il a bien enregistre la cle en saisissant un code. */
    public function enableTwoFactor(Request $r): void
    {
        $id = (int) Auth::id();
        $secret = Session::get('totp_setup');
        if (!is_string($secret)) {
            $this->redirect('/admin/compte');
        }
        $err = Auth::reauthenticate($id, (string) $r->post('current_password', ''));
        if ($err !== null) {
            Session::flashErrors(['twofactor' => $err]);
            $this->redirect('/admin/compte');
        }
        $step = Totp::verify($secret, (string) $r->post('code', ''));
        if ($step === null) {
            Session::flashErrors(['twofactor' => 'Code incorrect. Vérifiez l\'heure de votre téléphone et réessayez.']);
            $this->redirect('/admin/compte');
        }
        $codes = TwoFactor::enable($id, $secret, $step);
        Session::forget('totp_setup');
        Session::regenerate();
        Audit::log('2fa_enable', 'user', $id);
        Session::flash('recovery_codes', implode(' ', $codes));
        Session::flash('success', 'Double authentification activée.');
        $this->redirect('/admin/compte');
    }

    public function disableTwoFactor(Request $r): void
    {
        $id = (int) Auth::id();
        $err = Auth::reauthenticate($id, (string) $r->post('current_password', ''), (string) $r->post('code', ''));
        if ($err !== null) {
            Audit::log('2fa_disable_failed', 'user', $id);
            Session::flashErrors(['twofactor' => $err]);
            $this->redirect('/admin/compte');
        }
        TwoFactor::disable($id);
        Auth::refreshSessionEpoch();
        Session::forget('totp_setup');
        Audit::log('2fa_disable', 'user', $id);
        Session::flash('success', 'Double authentification désactivée.');
        $this->redirect('/admin/compte');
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
        User::setPassword($id, Auth::hash($new)); // coupe aussi toutes les autres sessions de ce compte
        Session::regenerate();
        Auth::refreshSessionEpoch();
        Audit::log('password_change', 'user', $id);
        Session::flash('success', 'Mot de passe modifié.');
        $this->redirect('/admin/compte');
    }
}
