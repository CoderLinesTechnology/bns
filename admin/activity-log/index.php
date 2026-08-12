<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
admin_start_session();
admin_check_auth();
require_permission('view_activity_log');
$db = get_db();
$per_pg = 30; $page = max(1,(int)($_GET['page']??1)); $offset = ($page-1)*$per_pg;
$total = $db->query("SELECT COUNT(*) FROM activity_log")->fetchColumn();
$logs  = $db->query("SELECT al.*,au.username,au.full_name FROM activity_log al LEFT JOIN admin_users au ON al.admin_id=au.id ORDER BY al.created_at DESC LIMIT $per_pg OFFSET $offset")->fetchAll();
$pages = ceil($total / $per_pg);
$admin_page_title = 'Activity Log';
include __DIR__ . '/../header.php';
?>
<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-history"></i> Activity Log</h3><span class="text-muted text-sm"><?= $total ?> entries</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Admin</th><th>Action</th><th>Entity</th><th>Description</th><th>IP</th><th>Time</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l): ?>
        <tr>
          <td class="text-muted text-sm"><?= $l['id'] ?></td>
          <td class="text-sm"><?= htmlspecialchars($l['full_name'] ?: $l['username'] ?: 'System') ?></td>
          <td><span class="badge badge-new"><?= htmlspecialchars($l['action']) ?></span></td>
          <td class="text-sm text-muted"><?= htmlspecialchars($l['entity_type'] ?? '') ?> <?= $l['entity_id'] ? '#'.$l['entity_id'] : '' ?></td>
          <td class="text-sm" style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($l['description'] ?? '') ?></td>
          <td class="text-muted text-sm"><?= htmlspecialchars($l['ip_address'] ?? '') ?></td>
          <td class="text-muted text-sm"><?= date('M j, Y g:ia', strtotime($l['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
  <div class="pagination">
    <?php if ($page>1): ?><a href="?page=<?= $page-1 ?>" class="page-link"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
    <?php for($i=1;$i<=$pages;$i++): ?><a href="?page=<?=$i?>" class="page-link <?= $i===$page?'active':'' ?>"><?=$i?></a><?php endfor; ?>
    <?php if ($page<$pages): ?><a href="?page=<?= $page+1 ?>" class="page-link"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
