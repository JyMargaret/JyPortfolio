<?php
/**
 * Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output for safety
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Set or get a flash message
 */
function setFlash($key, $message, $type = 'success') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type'    => $type
    ];
}

function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

/**
 * Handle secure image/file upload
 * Returns relative path from project root (e.g. "assets/uploads/filename.png"),
 * or a base64 data URI for images when the filesystem is read-only (e.g. Vercel serverless),
 * or false on invalid file / upload error.
 */
function uploadFile($file, $targetSubfolder = 'assets/uploads/', $allowedExtensions = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
        return false;
    }

    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    if ($allowedExtensions === null) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    }

    $fileInfo  = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension'] ?? '');

    if (!in_array($extension, $allowedExtensions, true) || !isset($mimeMap[$extension])) {
        return false;
    }

    $projectRoot = dirname(__DIR__);
    $uploadDir   = $projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $targetSubfolder);

    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }

    if (is_dir($uploadDir) && is_writable($uploadDir)) {
        $baseName    = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileInfo['filename']);
        $newFileName = $baseName . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $destination = $uploadDir . DIRECTORY_SEPARATOR . $newFileName;

        if (@move_uploaded_file($file['tmp_name'], $destination)) {
            return rtrim($targetSubfolder, '/\\') . '/' . $newFileName;
        }
    }

    // Fallback for read-only serverless filesystems (images only)
    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'], true)) {
        $rawData = @file_get_contents($file['tmp_name']);
        if ($rawData !== false && $rawData !== '') {
            return 'data:' . $mimeMap[$extension] . ';base64,' . base64_encode($rawData);
        }
    }

    return false;
}

/**
 * Convenience wrapper for image uploads
 */
function uploadImage($file, $targetSubfolder = 'assets/uploads/') {
    return uploadFile($file, $targetSubfolder, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
}

/**
 * Resolve an asset path or data/external URL for src/href
 */
function assetUrl($path, $prefix = '') {
    $path = (string)$path;
    if ($path === '') {
        return '';
    }
    if (preg_match('#^(data:|https?://|/)#i', $path)) {
        return $path;
    }
    return $prefix . $path;
}

/**
 * Ensure a table column can hold long values (e.g. base64 data URIs)
 */
function ensureTextColumn($db, $table, $column) {
    try {
        $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'pgsql') {
            $db->exec("ALTER TABLE {$table} ALTER COLUMN {$column} TYPE TEXT");
        } else {
            $db->exec("ALTER TABLE {$table} MODIFY COLUMN {$column} LONGTEXT");
        }
    } catch (Exception $e) {
        // Ignore if already wide enough or permissions disallow ALTER
    }
}

/**
 * Get initials for project cover fallback
 */
function projectInitials($title) {
    $words = preg_split('/\s+/', trim((string)$title));
    $initials = '';
    foreach (array_slice($words, 0, 2) as $word) {
        if ($word !== '') {
            $initials .= strtoupper(mb_substr($word, 0, 1));
        }
    }
    return $initials ?: 'PR';
}

/**
 * Swap sort_order between current item and adjacent item (up or down)
 */
function moveRecordOrder($db, $table, $id, $direction) {
    $allowedTables = ['portfolio_sections', 'skills', 'education', 'experience', 'projects', 'social_links'];
    if (!in_array($table, $allowedTables, true)) {
        return false;
    }

    $currStmt = $db->prepare("SELECT id, sort_order FROM {$table} WHERE id = ?");
    $currStmt->execute([(int)$id]);
    $curr = $currStmt->fetch();
    if (!$curr) {
        return false;
    }

    if ($direction === 'up') {
        $adjStmt = $db->prepare("SELECT id, sort_order FROM {$table} WHERE sort_order < ? ORDER BY sort_order DESC, id DESC LIMIT 1");
    } else {
        $adjStmt = $db->prepare("SELECT id, sort_order FROM {$table} WHERE sort_order > ? ORDER BY sort_order ASC, id ASC LIMIT 1");
    }
    $adjStmt->execute([(int)$curr['sort_order']]);
    $adj = $adjStmt->fetch();

    if (!$adj) {
        return false;
    }

    $upd = $db->prepare("UPDATE {$table} SET sort_order = ? WHERE id = ?");
    $upd->execute([(int)$adj['sort_order'], (int)$curr['id']]);
    $upd->execute([(int)$curr['sort_order'], (int)$adj['id']]);
    return true;
}
