<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Setting;

final class SettingsController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('admin/settings', [
            'pageTitle' => 'Paramètres', 'schema' => Setting::SCHEMA, 'values' => Setting::all(), 'errors' => Session::pullErrors(),
        ], 'layouts/admin');
    }

    public function update(Request $r): void
    {
        $errors = [];
        $clean = [];
        foreach (Setting::SCHEMA as $key => [$label, $type, $max]) {
            $raw = $r->post($key, '');
            $v = is_string($raw) ? trim(str_replace("\0", '', $raw)) : '';
            $v = str_replace("\r\n", "\n", $v);
            if ($type === 'number' && $v !== '' && !preg_match('/^\d{1,' . (int) $max . '}$/', $v)) {
                $errors[$key] = "$label : nombre entier attendu.";
            } elseif ($type === 'phone' && $v !== '' && !preg_match('/^\d{8,15}$/', $v)) {
                $errors[$key] = "$label : 8 à 15 chiffres, sans espace ni « + ».";
            } elseif (in_array($type, ['text', 'textarea'], true) && mb_strlen($v) > (int) $max) {
                $errors[$key] = "$label : $max caractères maximum.";
            }
            $clean[$key] = $v;
        }
        if ($errors !== []) {
            Session::flashErrors($errors);
            $this->redirect('/admin/parametres');
        }
        foreach ($clean as $k => $v) {
            Setting::set($k, $v);
        }
        Audit::log('update', 'parametres');
        Session::flash('success', 'Paramètres enregistrés.');
        $this->redirect('/admin/parametres');
    }
}
