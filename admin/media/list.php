<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/media.php';
admin_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['items' => [], 'error' => 'Not signed in.']);
    exit;
}
if (!can('manage_media') && !can('edit_pages') && !can('manage_blog')) {
    http_response_code(403);
    echo json_encode(['items' => [], 'error' => 'Not allowed.']);
    exit;
}

echo json_encode(['items' => media_list()]);
