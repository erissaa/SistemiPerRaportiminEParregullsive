<?php

namespace Application\Services;

use InvalidArgumentException;
use RuntimeException;

class PhotoUploadService
{
    private string $uploadDirectory;

    public function __construct(?string $uploadDirectory = null)
    {
        $configured = getenv('M1_UPLOAD_DIR');

        $this->uploadDirectory = $uploadDirectory
            ?? ($configured ?: sys_get_temp_dir() . '/m1_photos');
    }

    public function store(array $photo): string
    {
        if (($photo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(
                "Fotografia eshte e detyrueshme."
            );
        }

        $tmp = $photo['tmp_name'] ?? '';

        if (!is_string($tmp) || !is_uploaded_file($tmp)) {
            throw new InvalidArgumentException(
                "Skedari eshte i pavlefshem."
            );
        }

        $size = filesize($tmp);

        if ($size === false || $size <= 0 || $size > 5 * 1024 * 1024) {
            throw new InvalidArgumentException(
                "Fotografia nuk duhet te tejkaloje 5 MB."
            );
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmp);

        if (
            !isset($allowedTypes[$mimeType]) ||
            @getimagesize($tmp) === false
        ) {
            throw new InvalidArgumentException(
                "Formati i fotografise nuk lejohet."
            );
        }

        if (!is_dir($this->uploadDirectory)) {
            if (!mkdir($this->uploadDirectory, 0700, true)) {
                throw new RuntimeException(
                    "Dosja e fotografive nuk mund te krijohet."
                );
            }
        }

        $fileName = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        $destination = $this->uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException(
                "Fotografia nuk mund te ruhet."
            );
        }

        return $fileName;
    }

    public function getPath(string $fileName): ?string
    {
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $fileName)) {
            return null;
        }

        $path = $this->uploadDirectory . '/' . $fileName;

        return is_file($path) ? $path : null;
    }

    public function remove(string $fileName): void
    {
        $path = $this->getPath($fileName);

        if ($path !== null) {
            unlink($path);
        }
    }
}