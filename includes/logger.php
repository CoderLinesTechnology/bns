<?php
defined('BNS_INIT') or die('Direct access not allowed.');

function log_action(string $action, string $target_type = '', int $target_id = 0, string $detail = ''): void {
    try {
        $db = get_db();
        $admin_id   = $_SESSION['admin_id']   ?? null;
        $admin_name = $_SESSION['admin_name'] ?? 'System';
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
        $stmt = $db->prepare("INSERT INTO activity_log (admin_id, admin_name, action, target_type, target_id, detail, ip_address) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$admin_id, $admin_name, $action, $target_type ?: null, $target_id ?: null, $detail ?: null, $ip]);
    } catch (Exception $e) {
        error_log('Logger error: ' . $e->getMessage());
    }
}
