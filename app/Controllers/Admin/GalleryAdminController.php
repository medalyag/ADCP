<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\UploadException;
use App\Core\Uploader;
use App\Core\Validator;
use App\Core\View;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Project;

/** Galerie photo d'un projet ou d'un evenement. Le type est valide contre une liste blanche. */
final class GalleryAdminController extends Controller
{
    private function owner(string $type, string $id): ?array
    {
        if (!in_array($type, Gallery::OWNERS, true)) {
            return null;
        }
        return ($type === 'projets' ? Project::find((int) $id) : Event::find((int) $id));
    }

    public function index(Request $r, string $type, string $id): void
    {
        $owner = $this->owner($type, $id);
        if ($owner === null) {
            View::renderError(404);
            return;
        }
        $this->view('admin/gallery', [
            'pageTitle' => 'Galerie', 'type' => $type, 'owner' => $owner, 'images' => Gallery::for($type, (int) $id),
            'errors' => Session::pullErrors(),
        ], 'layouts/admin');
    }

    public function store(Request $r, string $type, string $id): void
    {
        if ($this->owner($type, $id) === null) {
            View::renderError(404);
            return;
        }
        $back = '/admin/' . $type . '/' . (int) $id . '/galerie';
        [$data, $errors] = Validator::check($r->allPost(), ['caption' => 'max:200'], ['caption' => 'Légende']);
        $name = null;
        try {
            $name = Uploader::saveImage($r->files['image'] ?? null);
            if ($name === null) {
                $errors['image'] = 'Choisissez une image.';
            }
        } catch (UploadException $e) {
            $errors['image'] = $e->getMessage();
        }
        if ($errors !== []) {
            Uploader::delete($name);
            Session::flashErrors($errors);
            $this->redirect($back);
        }
        $new = Gallery::insert(['owner_type' => $type, 'owner_id' => (int) $id, 'image' => $name, 'caption' => $data['caption']]);
        Audit::log('create', 'galerie', $new);
        Session::flash('success', 'Photo ajoutée.');
        $this->redirect($back);
    }

    public function destroy(Request $r, string $type, string $id, string $imageId): void
    {
        $img = in_array($type, Gallery::OWNERS, true) ? Gallery::find((int) $imageId) : null;
        if ($img === null || $img['owner_type'] !== $type || (int) $img['owner_id'] !== (int) $id) {
            View::renderError(404);
            return;
        }
        Gallery::delete((int) $imageId);
        Uploader::delete($img['image']);
        Audit::log('delete', 'galerie', (int) $imageId);
        Session::flash('success', 'Photo supprimée.');
        $this->redirect('/admin/' . $type . '/' . (int) $id . '/galerie');
    }
}
