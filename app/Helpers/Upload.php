<?php

declare(strict_types=1);

namespace App\Helpers;

class Upload
{
    private static array $config = [
        'max_size' => 52428800, // 50MB
        'allowed_images' => ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'],
        'allowed_videos' => ['mp4', 'webm'],
        'allowed_documents' => ['pdf'],
        'upload_path' => '/public/assets/uploads/',
    ];

    public static function upload(array $file, string $category = 'general'): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($file['size'] > self::$config['max_size']) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!self::isAllowed($extension)) {
            return null;
        }

        $categoryPath = self::$config['upload_path'] . $category . '/';
        $fullPath = ROOT_PATH . $categoryPath;

        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0755, true);
        }

        $filename = self::generateFilename($extension);
        $destination = $fullPath . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $categoryPath . $filename;
        }

        return null;
    }

    public static function delete(string $path): bool
    {
        $fullPath = ROOT_PATH . $path;

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    private static function isAllowed(string $extension): bool
    {
        $allAllowed = array_merge(
            self::$config['allowed_images'],
            self::$config['allowed_videos'],
            self::$config['allowed_documents']
        );

        return in_array($extension, $allAllowed);
    }

    private static function generateFilename(string $extension): string
    {
        return date('Ymd_His') . '_' . Str::random(8) . '.' . $extension;
    }

    public static function getInfo(string $path): ?array
    {
        $fullPath = ROOT_PATH . $path;

        if (!file_exists($fullPath)) {
            return null;
        }

        return [
            'path' => $path,
            'size' => filesize($fullPath),
            'type' => mime_content_type($fullPath),
            'extension' => strtolower(pathinfo($path, PATHINFO_EXTENSION)),
            'modified' => filemtime($fullPath),
        ];
    }

    public static function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
