<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\DocumentUploader;
use App\Core\Request;
use App\Core\Session;
use App\Core\UploadException;
use App\Core\Validator;
use App\Core\View;
use App\Models\Document;

final class DocumentAdminController extends Controller
{
    private const RULES = [
        'title' => 'required|min:3|max:200',
        'description' => 'max:400',
        'category' => 'required',
        'year' => 'int',
        'is_published' => 'bool',
        'title_en' => 'max:200',
        'description_en' => 'max:400',
    ];
    private const LABELS = ['title' => 'Titre', 'description' => 'Description', 'category' => 'Catégorie', 'year' => 'Année', 'is_published' => 'Publié', 'title_en' => 'Title (English)', 'description_en' => 'Description (English)'];

    public function index(Request $r): void
    {
        $this->view('admin/documents/index', ['pageTitle' => 'Documents', 'rows' => Document::adminList()], 'layouts/admin');
    }

    public function create(Request $r): void
    {
        $this->form(null, ['is_published' => 1, 'year' => date('Y')]);
    }

    public function edit(Request $r, string $id): void
    {
        $row = Document::find((int) $id);
        if ($row === null) {
            View::renderError(404);
            return;
        }
        $this->form($row, $row);
    }

    private function form(?array $row, array $values): void
    {
        $this->view('admin/documents/form', [
            'pageTitle' => $row ? 'Modifier le document' : 'Nouveau document', 'row' => $row, 'values' => $values,
            'errors' => Session::pullErrors(),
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

    private function save(Request $r, ?int $id): void
    {
        $existing = null;
        if ($id !== null && ($existing = Document::find($id)) === null) {
            View::renderError(404);
            return;
        }
        [$data, $errors] = Validator::check($r->allPost(), self::RULES, self::LABELS);
        if (!isset($errors['category']) && !isset(Document::CATEGORIES[(string) $data['category']])) {
            $errors['category'] = 'Catégorie non autorisée.';
        }
        if (!isset($errors['year']) && $data['year'] !== null && ((int) $data['year'] < 1990 || (int) $data['year'] > 2100)) {
            $errors['year'] = 'Année non valide.';
        }
        $upload = null;
        try {
            $upload = DocumentUploader::save($r->files['document'] ?? null);
        } catch (UploadException $e) {
            $errors['document'] = $e->getMessage();
        }
        if ($upload === null && $existing === null && !isset($errors['document'])) {
            $errors['document'] = 'Choisissez un fichier.';
        }
        $back = $id === null ? '/admin/documents/nouveau' : '/admin/documents/' . $id . '/modifier';
        if ($errors !== []) {
            if ($upload) {
                DocumentUploader::delete($upload['file']);
            }
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect($back);
        }
        if ($upload) {
            $data += ['file' => $upload['file'], 'original_name' => $upload['original_name'], 'mime' => $upload['mime'], 'size' => $upload['size']];
        }
        if ($id === null) {
            $data['created_by'] = Auth::id();
            $id = Document::insert($data);
            Audit::log('create', 'documents', $id);
        } else {
            Document::update($id, $data);
            if ($upload) {
                DocumentUploader::delete($existing['file']);
            }
            Audit::log('update', 'documents', $id);
        }
        Session::clearOld();
        Session::flash('success', 'Document enregistré.');
        $this->redirect('/admin/documents');
    }

    public function destroy(Request $r, string $id): void
    {
        $row = Document::find((int) $id);
        if ($row === null) {
            View::renderError(404);
            return;
        }
        Document::delete((int) $id);
        DocumentUploader::delete($row['file']);
        Audit::log('delete', 'documents', (int) $id);
        Session::flash('success', 'Document supprimé.');
        $this->redirect('/admin/documents');
    }
}
