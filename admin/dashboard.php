<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
admin_start_session();
admin_check_auth();

$db = get_db();

// Gather dashboard stats
$dubai_total   = $db->query("SELECT COUNT(*) FROM dubai_applications")->fetchColumn();
$dubai_new     = $db->query("SELECT COUNT(*) FROM dubai_applications WHERE status='new'")->fetchColumn();
$biz_total     = $db->query("SELECT COUNT(*) FROM business_applications")->fetchColumn();
$biz_new       = $db->query("SELECT COUNT(*) FROM business_applications WHERE status='new'")->fetchColumn();
$msgs_total    = $db->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn();
$msgs_unread   = $db->query("SELECT COUNT(*) FROM contact_submissions WHERE is_read=0")->fetchColumn();
$posts_total   = $db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
$events_total  = $db->query("SELECT COUNT(*) FROM events WHERE event_date >= NOW()")->fetchColumn();

// Recent applications
$recent_dubai = $db->query("SELECT id,full_name,nationality,phone,email,status,submitted_at FROM dubai_applications ORDER BY submitted_at DESC LIMIT 6")->fetchAll();
$recent_biz   = $db->query("SELECT id,destination,full_name,email,phone,status,submitted_at FROM business_applications ORDER BY submitted_at DESC LIMIT 6")->fetchAll();
$recent_msgs  = $db->query("SELECT id,name,email,subject,is_read,submitted_at FROM contact_submissions ORDER BY submitted_at DESC LIMIT 5")->fetchAll();

// Recent activity log
$recent_logs = $db->query("SELECT al.*,au.username FROM activity_log al LEFT JOIN admin_users au ON al.admin_id=au.id ORDER BY al.created_at DESC LIMIT 6")->fetchAll();

$admin_page_title = 'Dashboard';
$admin_page_sub   = 'Welcome back, ' . ($_SESSION['admin_name'] ?? 'Admin');
include __DIR__ . '/header.php';
?>

<!-- STAT CARDS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon teal"><i class="fas fa-city"></i></div>
    <div class="stat-body">
      <div class="stat-label">Dubai Applications</div>
      <div class="stat-value"><?= $dubai_total ?></div>
      <div class="stat-sub"><?= $dubai_new ?> new</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon gold"><i class="fas fa-globe-asia"></i></div>
    <div class="stat-body">
      <div class="stat-label">Business Trip Apps</div>
      <div class="stat-value"><?= $biz_total ?></div>
      <div class="stat-sub"><?= $biz_new ?> new</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon info"><i class="fas fa-envelope"></i></div>
    <div class="stat-body">
      <div class="stat-label">Messages</div>
      <div class="stat-value"><?= $msgs_total ?></div>
      <div class="stat-sub"><?= $msgs_unread ?> unread</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon success"><i class="fas fa-newspaper"></i></div>
    <div class="stat-body">
      <div class="stat-label">Blog Posts</div>
      <div class="stat-value"><?= $posts_total ?></div>
      <div class="stat-sub"><?= $events_total ?> upcoming events</div>
    </div>
  </div>
</div>

<!-- RECENT DUBAI APPLICATIONS -->
<div class="grid-2a" style="margin-bottom:1.5rem;">
  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-city"></i> Recent Dubai Applications</h3>
      <a href="/admin/applications/dubai.php" class="abtn abtn-outline abtn-sm">View All</a>
    </div>
    <?php if (empty($recent_dubai)): ?>
    <div class="empty-state"><i class="fas fa-city"></i><p>No applications yet.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Nationality</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recent_dubai as $app): ?>
          <tr>
            <td><div style="font-weight:600;"><?= htmlspecialchars($app['full_name']) ?></div><div class="text-muted text-sm"><?= htmlspecialchars($app['email']) ?></div></td>
            <td><?= htmlspecialchars($app['nationality']) ?></td>
            <td><span class="badge badge-<?= htmlspecialchars($app['status']) ?>"><?= ucfirst($app['status']) ?></span></td>
            <td class="text-muted text-sm"><?= date('M j, Y', strtotime($app['submitted_at'])) ?></td>
            <td><a href="/admin/applications/dubai.php?view=<?= $app['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-eye"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-globe-asia"></i> Recent Business Trip Apps</h3>
      <a href="/admin/applications/business.php" class="abtn abtn-outline abtn-sm">View All</a>
    </div>
    <?php if (empty($recent_biz)): ?>
    <div class="empty-state"><i class="fas fa-globe-asia"></i><p>No applications yet.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Destination</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recent_biz as $app): ?>
          <tr>
            <td><div style="font-weight:600;"><?= htmlspecialchars($app['full_name']) ?></div><div class="text-muted text-sm"><?= htmlspecialchars($app['email']) ?></div></td>
            <td><?= htmlspecialchars($app['destination']) ?></td>
            <td><span class="badge badge-<?= htmlspecialchars($app['status']) ?>"><?= ucfirst($app['status']) ?></span></td>
            <td class="text-muted text-sm"><?= date('M j, Y', strtotime($app['submitted_at'])) ?></td>
            <td><a href="/admin/applications/business.php?view=<?= $app['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-eye"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- MESSAGES + ACTIVITY LOG -->
<div class="grid-2a">
  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-envelope"></i> Recent Messages</h3>
      <a href="/admin/messages/index.php" class="abtn abtn-outline abtn-sm">View All</a>
    </div>
    <?php if (empty($recent_msgs)): ?>
    <div class="empty-state"><i class="fas fa-envelope"></i><p>No messages yet.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>From</th><th>Subject</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recent_msgs as $m): ?>
          <tr>
            <td><div style="font-weight:600;"><?= htmlspecialchars($m['name']) ?></div><div class="text-muted text-sm"><?= htmlspecialchars($m['email']) ?></div></td>
            <td class="text-sm"><?= htmlspecialchars($m['subject'] ?: '—') ?></td>
            <td><span class="badge badge-<?= $m['is_read'] ? 'read' : 'unread' ?>"><?= $m['is_read'] ? 'Read' : 'Unread' ?></span></td>
            <td class="text-muted text-sm"><?= date('M j', strtotime($m['submitted_at'])) ?></td>
            <td><a href="/admin/messages/index.php?view=<?= $m['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-eye"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-history"></i> Recent Activity</h3>
      <a href="/admin/activity-log/index.php" class="abtn abtn-outline abtn-sm">Full Log</a>
    </div>
    <?php if (empty($recent_logs)): ?>
    <div class="empty-state"><i class="fas fa-history"></i><p>No activity recorded yet.</p></div>
    <?php else: ?>
    <div style="padding:1rem 1.5rem;">
      <?php foreach ($recent_logs as $log): ?>
      <div style="display:flex;gap:.75rem;align-items:flex-start;padding:.6rem 0;border-bottom:1px solid var(--a-border);">
        <div style="width:32px;height:32px;border-radius:50%;background:rgba(0,206,209,.1);display:flex;align-items:center;justify-content:center;color:var(--a-teal);flex-shrink:0;font-size:.75rem;">
          <i class="fas fa-user"></i>
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:.82rem;font-weight:600;"><?= htmlspecialchars($log['action']) ?>
            <span class="text-muted" style="font-weight:400;"> — <?= htmlspecialchars($log['username'] ?? 'System') ?></span>
          </div>
          <?php if ($log['detail']): ?>
          <div class="text-muted text-sm" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($log['detail']) ?></div>
          <?php endif; ?>
        </div>
        <div class="text-muted text-sm" style="flex-shrink:0;"><?= date('M j, g:ia', strtotime($log['created_at'])) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
