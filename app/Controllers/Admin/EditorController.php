<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\UploadException;
use App\Core\Uploader;

/** Envoi d'une image depuis l'editeur de texte : meme controles que tout televersement d'image (contenu reel, re-encodage GD). */
final class EditorController extends Controller
{
    public function image(Request $r): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
        try {
            $name = Uploader::saveImage($r->files['image'] ?? null);
        } catch (UploadException $e) {
            http_response_code(422);
            echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
            return;
        }
        if ($name === null) {
            http_response_code(422);
            echo json_encode(['error' => 'Aucune image reçue.'], JSON_UNESCAPED_UNICODE);
            return;
        }
        Audit::log('create', 'image_editeur');
        echo json_encode(['url' => upload_url($name)], JSON_UNESCAPED_UNICODE);
    }
}
