<?php

class Upload {
    private const MAX_SIZE = 5 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    public static function image(string $field, string $subdir, string $prefix = 'img'): ?string {
        if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $f = $_FILES[$field];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(__('upload_error'));
        }
        if ($f['size'] > self::MAX_SIZE) {
            throw new RuntimeException(__('upload_too_large'));
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = self::TYPES[$mime] ?? null;
        if ($ext === null) {
            throw new RuntimeException(__('upload_bad_type'));
        }

        $dir = __DIR__ . '/../assets/images/' . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
            throw new RuntimeException(__('upload_error'));
        }
        $name = $prefix . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
            throw new RuntimeException(__('upload_error'));
        }
        return 'assets/images/' . $subdir . '/' . $name;
    }

    public static function deleteLocal(?string $path, string $subdir): bool {
        if ($path === null || !preg_match('#^assets/images/' . preg_quote($subdir, '#') . '/[a-z]+_\d{14}_[0-9a-f]{8}\.(jpg|png|webp|gif)$#', $path)) {
            return false;
        }
        $file = __DIR__ . '/../' . $path;
        return is_file($file) && @unlink($file);
    }
}
