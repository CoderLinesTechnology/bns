<?php
defined('BNS_INIT') or die('Direct access not allowed.');
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$admin_role = $_SESSION['admin_role_label'] ?? 'Admin';
$initials   = implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $admin_name)));
$initials   = substr($initials, 0, 2);

// Active path detection
$curr = '/' . ltrim(str_replace($_SERVER['DOCUMENT_ROOT'] ?? '', '', $_SERVER['SCRIPT_FILENAME']), '/');
function ais(string $prefix): string {
    global $curr;
    return str_starts_with($curr, "/admin/$prefix") ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">
  <title><?= htmlspecialchars($admin_page_title ?? 'Dashboard') ?> — BNS Admin</title>
  <link rel="icon" href="/assets/images/logo.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/assets/css/admin.css">
  <?php if (isset($admin_extra_css)) echo $admin_extra_css; ?>
</head>
<body>
<div class="admin-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
      <img src="/assets/images/logo.png" alt="BNS Logo">
      <div class="sidebar-brand-text">
        <span class="bname">BNS</span>
        <span class="bsub">Admin Panel</span>
      </div>
    </div>

    <!-- Admin user -->
    <div class="sidebar-admin">
      <div class="admin-avatar"><?= htmlspecialchars($initials) ?></div>
      <div class="admin-info">
        <div class="admin-name"><?= htmlspecialchars($admin_name) ?></div>
        <div class="admin-role"><?= htmlspecialchars($admin_role) ?></div>
      </div>
    </div>

    <!-- Nav -->
    <nav class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <a href="/admin/dashboard.php" class="nav-item <?= ais('dashboard') ?>">
        <i class="fas fa-chart-pie"></i> Dashboard
      </a>

      <div class="nav-section-label">Applications</div>
      <a href="/admin/applications/dubai.php" class="nav-item <?= ais('applications/dubai') ?>">
        <i class="fas fa-city"></i> Dubai Applications
      </a>
      <a href="/admin/applications/business.php" class="nav-item <?= ais('applications/business') ?>">
        <i class="fas fa-globe-asia"></i> Business Trip Apps
      </a>

      <div class="nav-section-label">Communication</div>
      <a href="/admin/messages/index.php" class="nav-item <?= ais('messages') ?>">
        <i class="fas fa-envelope"></i> Messages
        <?php
        try {
          $uc = get_db()->query("SELECT COUNT(*) FROM contact_submissions WHERE is_read=0")->fetchColumn();
          if ($uc > 0) echo "<span style='margin-left:auto;background:var(--a-danger);color:#fff;font-size:.65rem;font-weight:700;padding:.1rem .45rem;border-radius:999px;'>$uc</span>";
        } catch(Exception $e){}
        ?>
      </a>

      <div class="nav-section-label">Content</div>
      <a href="/admin/pages/index.php" class="nav-item <?= ais('pages') ?>">
        <i class="fas fa-file-alt"></i> Pages
      </a>
      <a href="/admin/blog/index.php" class="nav-item <?= ais('blog') ?>">
        <i class="fas fa-newspaper"></i> Blog Posts
      </a>
      <a href="/admin/events/index.php" class="nav-item <?= ais('events') ?>">
        <i class="fas fa-calendar-alt"></i> Events
      </a>
      <?php if (can('manage_media') || can('edit_pages')): ?>
      <a href="/admin/media/index.php" class="nav-item <?= ais('media') ?>">
        <i class="fas fa-images"></i> Media Library
      </a>
      <?php endif; ?>

      <?php if (can('manage_admins') || can('configure_mail') || can('edit_settings') || can('view_activity_log')): ?>
      <div class="nav-section-label">System</div>
      <?php if (can('manage_admins')): ?>
      <a href="/admin/admins/index.php" class="nav-item <?= ais('admins') ?>">
        <i class="fas fa-users-cog"></i> Admin Users
      </a>
      <a href="/admin/roles/index.php" class="nav-item <?= ais('roles') ?>">
        <i class="fas fa-shield-alt"></i> Roles &amp; Permissions
      </a>
      <?php endif; ?>
      <?php if (can('configure_mail')): ?>
      <a href="/admin/mail/index.php" class="nav-item <?= ais('mail') ?>">
        <i class="fas fa-cog"></i> Mail Settings
      </a>
      <?php endif; ?>
      <?php if (can('edit_settings')): ?>
      <a href="/admin/settings/index.php" class="nav-item <?= ais('settings') ?>">
        <i class="fas fa-sliders-h"></i> Site Settings
      </a>
      <?php endif; ?>
      <?php if (can('view_activity_log')): ?>
      <a href="/admin/activity-log/index.php" class="nav-item <?= ais('activity-log') ?>">
        <i class="fas fa-history"></i> Activity Log
      </a>
      <?php endif; ?>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <a href="/admin/logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <div class="admin-topbar">
      <div class="topbar-title">
        <h2><?= htmlspecialchars($admin_page_title ?? 'Dashboard') ?></h2>
        <?php if (isset($admin_page_sub)): ?>
        <p><?= htmlspecialchars($admin_page_sub) ?></p>
        <?php endif; ?>
      </div>
      <div class="topbar-actions">
        <a href="/" target="_blank" class="abtn abtn-outline abtn-sm">
          <i class="fas fa-external-link-alt"></i> View Site
        </a>
        <a href="/admin/logout.php" class="abtn abtn-outline abtn-sm" style="color:var(--a-danger);border-color:var(--a-danger);">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
    <div class="admin-content">
