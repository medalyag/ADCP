<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Televersement d'images securise :
 *  - taille et type verifies sur le CONTENU reel (pas sur le nom ni le type declare)
 *  - l'image est RE-ENCODEE avec GD : tout code cache ou metadonnee est supprime
 *  - nom de fichier aleatoire, extension imposee par le serveur
 */
final class Uploader
{
    private const MAX_BYTES = 3 * 1024 * 1024;
    private const MAX_DIM = 6000;
    private const MAX_WIDTH = 1600;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public static function saveImage(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (!is_int($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new UploadException(match ($file['error'] ?? 0) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Image trop volumineuse (3 Mo maximum).',
                default => "Le téléversement de l'image a échoué.",
            });
        }
        $tmp = (string) $file['tmp_name'];
        if (!is_uploaded_file($tmp)) {
            throw new UploadException('Fichier invalide.');
        }
        if (filesize($tmp) > self::MAX_BYTES) {
            throw new UploadException('Image trop volumineuse (3 Mo maximum).');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset(self::TYPES[$mime])) {
            throw new UploadException('Format non accepté : utilisez JPG, PNG ou WebP.');
        }
        $info = @getimagesize($tmp);
        if ($info === false || $info[0] < 1 || $info[1] < 1 || $info[0] > self::MAX_DIM || $info[1] > self::MAX_DIM) {
            throw new UploadException('Image invalide ou trop grande (6000 px maximum).');
        }

        $src = @imagecreatefromstring((string) file_get_contents($tmp));
        if ($src === false) {
            throw new UploadException('Image illisible.');
        }

        // Redimensionnement (reduit aussi le poids sur un hebergement gratuit)
        [$w, $h] = [$info[0], $info[1]];
        if ($w > self::MAX_WIDTH) {
            $newH = (int) round($h * self::MAX_WIDTH / $w);
            $dst = imagecreatetruecolor(self::MAX_WIDTH, $newH);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, self::MAX_WIDTH, $newH, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        $ext = self::TYPES[$mime];
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $target = UPLOAD_PATH . '/' . $name;
        $ok = match ($ext) {
            'jpg' => imagejpeg($src, $target, 85),
            'png' => imagepng($src, $target, 6),
            'webp' => function_exists('imagewebp') && imagewebp($src, $target, 82),
        };
        imagedestroy($src);
        if (!$ok) {
            throw new UploadException("Impossible d'enregistrer l'image.");
        }
        @chmod($target, 0644);
        return $name;
    }

    public static function delete(?string $name): void
    {
        if ($name !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
            @unlink(UPLOAD_PATH . '/' . $name);
        }
    }
}
