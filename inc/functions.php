<?php
// inc/functions.php
session_start();

// flash messages
function flash($key = null, $message = null) {
    if ($key === null) {
        return $_SESSION['flash'] ?? [];
    }
    if ($message === null) {
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    $_SESSION['flash'][$key] = $message;
}

// CSRF token
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_check($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

// sanitize output
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// redirect helper
function redirect($url) {
    header("Location: $url");
    exit;
}

// avatar upload
function handle_avatar_upload(array $file, $oldFilename = null) {
    if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $oldFilename; // оставляем старый если есть
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Ошибка при загрузке файла.');
    }

    // проверки
    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('Файл слишком большой. Максимум 2MB.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!array_key_exists($mime, $allowed)) {
        throw new RuntimeException('Неподдерживаемый формат. Разрешено: JPG, PNG, WEBP.');
    }

    $ext = $allowed[$mime];
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $targetDir = __DIR__ . '/../uploads';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $targetPath = $targetDir . '/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Не удалось сохранить файл.');
    }

    // удалить старый файл (если передан и существует)
    if ($oldFilename) {
        $oldPath = $targetDir . '/' . basename($oldFilename);
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return $name;
}

