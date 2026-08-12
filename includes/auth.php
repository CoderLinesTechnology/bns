<?php
defined('BNS_INIT') or die('Direct access not allowed.');

define('ADMIN_SESSION_TIMEOUT', 3600); // 60 minutes

function admin_start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('bns_admin_sess');
        session_start();
    }
}

function admin_check_auth(): void {
    admin_start_session();
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/index.php?msg=login_required');
        exit;
    }
    // Session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > ADMIN_SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        header('Location: /admin/index.php?msg=session_expired');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function can(string $permission): bool {
    return in_array($permission, $_SESSION['permissions'] ?? [], true);
}

function require_permission(string $permission): void {
    if (!can($permission)) {
        http_response_code(403);
        include __DIR__ . '/../admin/403.php';
        exit;
    }
}

function load_admin_permissions(int $role_id): void {
    try {
        $db = get_db();
        $stmt = $db->prepare("SELECT permission FROM admin_permissions WHERE role_id = ?");
        $stmt->execute([$role_id]);
        $_SESSION['permissions'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        $_SESSION['permissions'] = [];
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function csrf_verify(): bool {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token']);
}
