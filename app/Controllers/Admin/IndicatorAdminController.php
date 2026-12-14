<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Indicator;
use App\Models\Project;

/** Indicateurs de suivi-evaluation (valeur de depart, cible, valeur actuelle) d'un projet. */
final class IndicatorAdminController extends Controller
{
    private const RULES = [
        'label' => 'required|min:3|max:200', 'unit' => 'max:30', 'baseline' => 'decimal', 'target' => 'required|decimal',
        'current' => 'decimal', 'source' => 'max:150', 'sort_order' => 'int',
    ];
    private const LABELS = [
        'label' => 'Indicateur', 'unit' => 'Unité', 'baseline' => 'Valeur de départ', 'target' => 'Cible',
        'current' => 'Valeur actuelle', 'source' => 'Source de vérification', 'sort_order' => 'Ordre',
    ];

    public function index(Request $r, string $id): void
    {
        $project = Project::find((int) $id);
        if ($project === null) {
            View::renderError(404);
            return;
        }
        $this->view('admin/indicators', [
            'pageTitle' => 'Indicateurs', 'project' => $project, 'rows' => Indicator::forProject((int) $id),
            'errors' => Session::pullErrors(),
        ], 'layouts/admin');
        Session::clearOld();
    }

    public function store(Request $r, string $id): void
    {
        $project = Project::find((int) $id);
        if ($project === null) {
            View::renderError(404);
            return;
        }
        $data = $this->validated($r, (int) $id);
        $data['project_id'] = (int) $id;
        $new = Indicator::insert($data);
        Audit::log('create', 'indicateurs', $new);
        Session::flash('success', 'Indicateur ajouté.');
        $this->redirect('/admin/projets/' . (int) $id . '/indicateurs');
    }

    public function update(Request $r, string $id, string $iid): void
    {
        $ind = Indicator::find((int) $iid);
        if ($ind === null || (int) $ind['project_id'] !== (int) $id) {
            View::renderError(404);
            return;
        }
        $data = $this->validated($r, (int) $id);
        Indicator::update((int) $iid, $data);
        Audit::log('update', 'indicateurs', (int) $iid);
        Session::flash('success', 'Indicateur mis à jour.');
        $this->redirect('/admin/projets/' . (int) $id . '/indicateurs');
    }

    public function destroy(Request $r, string $id, string $iid): void
    {
        $ind = Indicator::find((int) $iid);
        if ($ind === null || (int) $ind['project_id'] !== (int) $id) {
            View::renderError(404);
            return;
        }
        Indicator::delete((int) $iid);
        Audit::log('delete', 'indicateurs', (int) $iid);
        Session::flash('success', 'Indicateur supprimé.');
        $this->redirect('/admin/projets/' . (int) $id . '/indicateurs');
    }

    private function validated(Request $r, int $projectId): array
    {
        [$data, $errors] = Validator::check($r->allPost(), self::RULES, self::LABELS);
        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/admin/projets/' . $projectId . '/indicateurs');
        }
        foreach (['baseline', 'target', 'current'] as $k) {
            $data[$k] = $data[$k] === null ? '0' : str_replace(',', '.', (string) $data[$k]);
        }
        $data['sort_order'] = $data['sort_order'] === null ? 0 : min(32000, (int) $data['sort_order']);
        return $data;
    }
}
