<?php
defined('BNS_INIT') or die('Direct access not allowed.');

// Editable page blocks — every public page includes config.php, so block() is
// available everywhere without touching each template's require list.
require_once __DIR__ . '/blocks.php';

function get_setting(string $key, string $default = ''): string {
    static $settings = null;
    if ($settings === null) {
        try {
            $db = get_db();
            $rows = $db->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll();
            $settings = array_column($rows, 'setting_value', 'setting_key');
        } catch (Exception $e) {
            $settings = [];
        }
    }
    return $settings[$key] ?? $default;
}

function get_mail_setting(string $key, string $default = ''): string {
    static $mail_settings = null;
    if ($mail_settings === null) {
        try {
            $db = get_db();
            $rows = $db->query("SELECT setting_key, setting_value FROM mail_settings")->fetchAll();
            $mail_settings = array_column($rows, 'setting_value', 'setting_key');
        } catch (Exception $e) {
            $mail_settings = [];
        }
    }
    return $mail_settings[$key] ?? $default;
}

function get_page(string $slug): array {
    try {
        $db = get_db();
        $stmt = $db->prepare("SELECT * FROM site_pages WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: [];
    } catch (Exception $e) {
        return [];
    }
}

// Maintenance mode check (skip for admin paths)
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
if (!str_starts_with($request_uri, '/admin')) {
    try {
        if (get_setting('maintenance_mode') === '1') {
            http_response_code(503);
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Under Maintenance</title>
            <style>body{font-family:Inter,sans-serif;background:#0f2b48;color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;text-align:center;}
            .box{padding:3rem 2rem;}.box h1{font-size:2.5rem;margin-bottom:1rem;}p{opacity:.75;}</style></head>
            <body><div class="box"><h1>🔧 Under Maintenance</h1><p>We\'re improving our site. Please check back shortly.</p></div></body></html>';
            exit;
        }
    } catch (Exception $e) {}
}
