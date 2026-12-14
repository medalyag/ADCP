<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Televersement de documents (PDF, Word, Excel).
 * Le type est lu dans le CONTENU du fichier ; le fichier est range hors du dossier public
 * (storage/documents, interdit par .htaccess) sous un nom aleatoire, et n'est servi que par
 * DocumentController avec un type fixe et en telechargement force : jamais execute ni affiche.
 */
final class DocumentUploader
{
    private const MAX_BYTES = 8 * 1024 * 1024;
    public const TYPES = [
        'application/pdf' => 'pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
    ];

    /** @return array{file:string,original_name:string,mime:string,size:int}|null */
    public static function save(?array $file): ?array
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (!is_int($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new UploadException($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
                ? 'Document trop volumineux (8 Mo maximum).' : 'Le téléversement a échoué.');
        }
        $tmp = (string) $file['tmp_name'];
        if (!is_uploaded_file($tmp) || filesize($tmp) > self::MAX_BYTES || filesize($tmp) < 10) {
            throw new UploadException('Document invalide ou trop volumineux (8 Mo maximum).');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset(self::TYPES[$mime])) {
            throw new UploadException('Format non accepté : PDF, Word (.docx) ou Excel (.xlsx) uniquement.');
        }
        $ext = self::TYPES[$mime];
        if ($ext === 'pdf' && file_get_contents($tmp, false, null, 0, 5) !== '%PDF-') {
            throw new UploadException('PDF invalide.');
        }
        $dir = STORAGE_PATH . '/documents';
        if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
            throw new UploadException("Impossible d'enregistrer le document.");
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($tmp, $dir . '/' . $name)) {
            throw new UploadException("Impossible d'enregistrer le document.");
        }
        @chmod($dir . '/' . $name, 0640);

        // Nom affiche : lettres, chiffres, espaces et . _ - uniquement
        $orig = preg_replace('/[^\p{L}\p{N} ._-]/u', '', pathinfo((string) ($file['name'] ?? 'document'), PATHINFO_FILENAME)) ?: 'document';
        return ['file' => $name, 'original_name' => mb_substr($orig, 0, 120) . '.' . $ext, 'mime' => $mime, 'size' => (int) filesize($dir . '/' . $name)];
    }

    public static function delete(?string $name): void
    {
        if ($name !== null && preg_match('/^[a-f0-9]{32}\.(pdf|docx|xlsx)$/', $name)) {
            @unlink(STORAGE_PATH . '/documents/' . $name);
        }
    }

    public static function path(string $name): ?string
    {
        if (!preg_match('/^[a-f0-9]{32}\.(pdf|docx|xlsx)$/', $name)) {
            return null;
        }
        $p = STORAGE_PATH . '/documents/' . $name;
        return is_file($p) ? $p : null;
    }
}
