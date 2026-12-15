<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\HtmlSanitizer;
use App\Core\Request;
use App\Core\Session;
use App\Core\UploadException;
use App\Core\Uploader;
use App\Core\Validator;
use App\Core\View;

/**
 * CRUD generique piloté par une configuration (projets, evenements, actualites).
 * Toute la logique sensible (validation serveur, upload, journal) est ecrite UNE seule fois ici.
 */
abstract class ResourceController extends Controller
{
    /** @return array{key:string,title:string,singular:string,model:class-string,fields:array,columns:array} */
    abstract protected function config(): array;

    protected function extraValidate(array $data, array $errors): array
    {
        return [];
    }

    protected function afterSave(int $id, array $data): void
    {
    }

    protected function afterDelete(int $id): void
    {
    }

    protected function defaults(): array
    {
        return [];
    }

    public function index(Request $r): void
    {
        $c = $this->config();
        $this->view('admin/resource/index', [
            'pageTitle' => $c['title'], 'c' => $c, 'rows' => ($c['model'])::adminList(),
        ], 'layouts/admin');
    }

    public function create(Request $r): void
    {
        $c = $this->config();
        $this->view('admin/resource/form', [
            'pageTitle' => 'Nouveau : ' . $c['singular'], 'c' => $c, 'row' => null,
            'values' => $this->defaults(), 'errors' => Session::pullErrors(),
        ], 'layouts/admin');
        Session::clearOld();
    }

    public function edit(Request $r, string $id): void
    {
        $c = $this->config();
        $row = ($c['model'])::find((int) $id);
        if ($row === null) {
            View::renderError(404);
            return;
        }
        $this->view('admin/resource/form', [
            'pageTitle' => 'Modifier : ' . $c['singular'], 'c' => $c, 'row' => $row,
            'values' => $this->formValues($c, $row), 'errors' => Session::pullErrors(),
        ], 'layouts/admin');
        Session::clearOld();
    }

    public function store(Request $r): void
    {
        $this->save($r, null);
    }

    public function update(Request $r, string $id): void
    {
        $this->save($r, (int) $id);
    }

    public function destroy(Request $r, string $id): void
    {
        $c = $this->config();
        $model = $c['model'];
        $row = $model::find((int) $id);
        if ($row === null) {
            View::renderError(404);
            return;
        }
        $model::delete((int) $id);
        Uploader::delete($row['image'] ?? null);
        $this->afterDelete((int) $id);
        Audit::log('delete', $c['key'], (int) $id);
        Session::flash('success', ucfirst($c['singular']) . ' supprimé.');
        $this->redirect('/admin/' . $c['key']);
    }

    private function save(Request $r, ?int $id): void
    {
        $c = $this->config();
        $model = $c['model'];
        $existing = null;
        if ($id !== null) {
            $existing = $model::find($id);
            if ($existing === null) {
                View::renderError(404);
                return;
            }
        }

        $rules = [];
        $labels = [];
        foreach ($c['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'image') {
                continue;
            }
            $rules[$name] = $f['rules'];
            $labels[$name] = $f['label'];
        }
        [$data, $errors] = Validator::check($r->allPost(), $rules, $labels);
        foreach ($c['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'richtext') {
                $raw = $r->post($name);
                $data[$name] = is_string($raw) ? (HtmlSanitizer::clean($raw) ?: null) : null; // jamais de HTML brut en base
            }
        }
        $errors += $this->extraValidate($data, $errors);

        $newImage = null;
        if (isset($c['fields']['image'])) {
            try {
                $newImage = Uploader::saveImage($r->files['image'] ?? null);
            } catch (UploadException $e) {
                $errors['image'] = $e->getMessage();
            }
        }

        $back = $id === null ? '/admin/' . $c['key'] . '/nouveau' : '/admin/' . $c['key'] . '/' . $id . '/modifier';
        if ($errors !== []) {
            Uploader::delete($newImage);
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect($back);
        }

        if (isset($c['fields']['image'])) {
            $old = $existing['image'] ?? null;
            if ($newImage !== null) {
                $data['image'] = $newImage;
            } elseif ($r->post('remove_image') === '1') {
                $data['image'] = null;
            } else {
                $data['image'] = $old;
            }
        }

        if ($id === null) {
            if (in_array('slug', $model::fillable(), true)) {
                $data['slug'] = $model::uniqueSlug($data['title']);
            }
            $data['created_by'] = Auth::id();
            $id = $model::insert($data);
            Audit::log('create', $c['key'], $id);
            $msg = ucfirst($c['singular']) . ' créé.';
        } else {
            $model::update($id, $data);
            if (($existing['image'] ?? null) !== ($data['image'] ?? null)) {
                Uploader::delete($existing['image'] ?? null);
            }
            Audit::log('update', $c['key'], $id);
            $msg = ucfirst($c['singular']) . ' mis à jour.';
        }
        $this->afterSave($id, $data);
        Session::clearOld();
        Session::flash('success', $msg);
        $this->redirect('/admin/' . $c['key']);
    }

    private function formValues(array $c, array $row): array
    {
        $values = $row;
        foreach ($c['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'datetime' && !empty($row[$name])) {
                $values[$name] = date('Y-m-d\TH:i', strtotime((string) $row[$name]));
            }
        }
        return $values;
    }
}
