<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DocumentUploader;
use App\Core\Request;
use App\Core\View;
use App\Models\Document;

final class DocumentController extends Controller
{
    public function index(Request $r): void
    {
        // Les documents sont desormais dans « Qui sommes-nous ? » (ancienne adresse conservee)
        header('Location: ' . url('/a-propos') . '#documents', true, 301);
        exit;
    }

    public function download(Request $r, string $id): void
    {
        $doc = Document::findPublished((int) $id);
        $path = $doc ? DocumentUploader::path($doc['file']) : null;
        if ($doc === null || $path === null) {
            View::renderError(404);
            return;
        }
        // Type impose par le serveur, jamais interprete par le navigateur
        header('Content-Type: ' . (isset(DocumentUploader::TYPES[$doc['mime']]) ? $doc['mime'] : 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $doc['original_name']) ?: 'document') . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'none'; sandbox");
        readfile($path);
    }
}
