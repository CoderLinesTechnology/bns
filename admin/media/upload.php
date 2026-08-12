<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
require_once __DIR__ . '/../../includes/media.php';
admin_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['uploaded' => 0, 'errors' => ['Your session has expired — sign in again.']]);
    exit;
}
if (!can('manage_media') && !can('edit_pages') && !can('manage_blog')) {
    http_response_code(403);
    echo json_encode(['uploaded' => 0, 'errors' => ['You do not have permission to upload media.']]);
    exit;
}
if (!csrf_verify()) {
    http_response_code(400);
    echo json_encode(['uploaded' => 0, 'errors' => ['Security check failed — reload the page and try again.']]);
    exit;
}

$files  = $_FILES['images'] ?? null;
$saved  = [];
$errors = [];

if ($files && is_array($files['name'])) {
    $count = count($files['name']);
    for ($i = 0; $i < $count; $i++) {
        $res = media_store([
            'name'     => $files['name'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ], (int)$_SESSION['admin_id']);

        if ($res['ok']) $saved[] = $res['path'];
        else            $errors[] = $res['error'];
    }
} else {
    $errors[] = 'No file was received.';
}

if ($saved) {
    log_action('UploadMedia', 'media', 0, count($saved) . ' file(s): ' . implode(', ', $saved));
}

echo json_encode(['uploaded' => count($saved), 'paths' => $saved, 'errors' => $errors]);
