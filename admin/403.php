<?php
defined('BNS_INIT') or die('Direct access not allowed.');
$admin_page_title = '403 – Access Denied';
include __DIR__ . '/header.php';
?>
<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:55vh;text-align:center;gap:1.25rem;">
  <div style="font-size:5rem;line-height:1;">🔒</div>
  <h1 style="font-size:2rem;font-weight:700;color:var(--a-danger);">403 – Access Denied</h1>
  <p style="color:var(--a-muted);max-width:420px;">You don't have permission to view this page. Contact a Super Admin if you believe this is an error.</p>
  <a href="/admin/dashboard.php" class="abtn abtn-primary"><i class="fas fa-home"></i> Back to Dashboard</a>
</div>
<?php include __DIR__ . '/footer.php'; ?>
