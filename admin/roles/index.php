<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
admin_start_session();
admin_check_auth();
require_permission('manage_admins');
$db = get_db();
$roles = $db->query("SELECT ar.*,COUNT(au.id) as user_count FROM admin_roles ar LEFT JOIN admin_users au ON ar.id=au.role_id GROUP BY ar.id")->fetchAll();
$perms_all = $db->query("SELECT role_id, permission FROM admin_permissions ORDER BY role_id")->fetchAll();
$role_perms = [];
foreach ($perms_all as $p) $role_perms[$p['role_id']][] = $p['permission'];
$admin_page_title = 'Roles & Permissions';
include __DIR__ . '/../header.php';
?>
<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-shield-alt"></i> Roles &amp; Permissions</h3></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Role</th><th>Label</th><th>Users</th><th>Permissions</th></tr></thead>
      <tbody>
        <?php foreach ($roles as $r): ?>
        <tr>
          <td style="font-weight:600;"><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['label']) ?></td>
          <td><?= $r['user_count'] ?></td>
          <td style="font-size:.78rem;color:var(--a-muted);">
            <?php foreach ($role_perms[$r['id']] ?? [] as $p): ?>
            <span style="background:rgba(0,206,209,.08);color:var(--a-teal);border-radius:4px;padding:.1rem .45rem;margin:.1rem;display:inline-block;"><?= htmlspecialchars($p) ?></span>
            <?php endforeach; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
