<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/logger.php';
admin_start_session();
if (!empty($_SESSION['admin_id'])) {
    log_action('Logout','admin_user',$_SESSION['admin_id'],'Logged out.');
}
session_destroy();
header('Location: /admin/index.php?msg=logged_out');
exit;
