<?php
namespace Src\Core;

use RuntimeException;

class Upload
{
    public static function image(array $file, string $dir = 'uploads'): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Ошибка загрузки файла.');
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Файл слишком большой. Максимум 5 МБ.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Разрешены только JPG, PNG, GIF, WEBP.');
        }

        $baseDir = dirname(__DIR__, 2) . '/public/' . trim($dir, '/');

        if (!is_dir($baseDir) && !mkdir($baseDir, 0775, true) && !is_dir($baseDir)) {
            throw new RuntimeException('Не удалось создать директорию загрузки.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $target = $baseDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new RuntimeException('Не удалось сохранить файл.');
        }

        return '/public/' . trim($dir, '/') . '/' . $filename;
    }
}