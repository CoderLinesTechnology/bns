<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
admin_start_session();
admin_check_auth();

$db     = get_db();
$view   = (int)($_GET['view'] ?? 0);
$per_pg = 20;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_pg;
$filter = $_GET['status'] ?? '';

// Mark as read on view
if ($view) {
    $db->prepare("UPDATE contact_submissions SET is_read=1 WHERE id=?")->execute([$view]);
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_msg'])) {
    $db->prepare("DELETE FROM contact_submissions WHERE id=?")->execute([(int)$_POST['msg_id']]);
    header('Location: /admin/messages/index.php');
    exit;
}

$where  = '1=1'; $params = [];
if ($filter === 'unread') { $where .= " AND is_read=0"; }
if ($filter === 'read')   { $where .= " AND is_read=1"; }

$total  = $db->prepare("SELECT COUNT(*) FROM contact_submissions WHERE $where"); $total->execute($params); $total = $total->fetchColumn();
$msgs   = $db->prepare("SELECT * FROM contact_submissions WHERE $where ORDER BY submitted_at DESC LIMIT $per_pg OFFSET $offset");
$msgs->execute($params); $msgs = $msgs->fetchAll();
$pages  = ceil($total / $per_pg);

$msg_detail = null;
if ($view) { $s = $db->prepare("SELECT * FROM contact_submissions WHERE id=? LIMIT 1"); $s->execute([$view]); $msg_detail = $s->fetch(); }

$admin_page_title = 'Contact Messages';
$admin_page_sub   = "$total message(s)";
include __DIR__ . '/../header.php';
?>

<div class="acard mb-3"><div class="acard-body" style="padding:.9rem 1.5rem;">
  <div style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
    <a href="?" class="abtn abtn-sm <?= !$filter ? 'abtn-primary' : 'abtn-outline' ?>">All</a>
    <a href="?status=unread" class="abtn abtn-sm <?= $filter==='unread' ? 'abtn-primary' : 'abtn-outline' ?>"><i class="fas fa-circle" style="font-size:.5rem;"></i> Unread</a>
    <a href="?status=read"   class="abtn abtn-sm <?= $filter==='read'   ? 'abtn-primary' : 'abtn-outline' ?>">Read</a>
  </div>
</div></div>

<?php if ($msg_detail): ?>
<div class="acard mb-3">
  <div class="acard-header">
    <h3><i class="fas fa-envelope-open"></i> Message from <?= htmlspecialchars($msg_detail['name']) ?></h3>
    <a href="?" class="abtn abtn-outline abtn-sm"><i class="fas fa-times"></i> Close</a>
  </div>
  <div class="acard-body">
    <div class="grid-2a mb-2" style="gap:.75rem;">
      <?php foreach (['From'=>'name','Email'=>'email','Phone'=>'phone','Subject'=>'subject'] as $l => $k): if (!empty($msg_detail[$k])): ?>
      <div style="font-size:.85rem;"><span class="text-muted"><?= $l ?>: </span><strong><?= htmlspecialchars($msg_detail[$k]) ?></strong></div>
      <?php endif; endforeach; ?>
      <div style="font-size:.85rem;"><span class="text-muted">Received: </span><strong><?= date('F j, Y g:i A', strtotime($msg_detail['submitted_at'])) ?></strong></div>
    </div>
    <div style="background:var(--a-body-bg);border-radius:var(--a-radius);padding:1.25rem;font-size:.9rem;line-height:1.8;border:1px solid var(--a-border);">
      <?= nl2br(htmlspecialchars($msg_detail['message'])) ?>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.75rem;">
      <a href="mailto:<?= htmlspecialchars($msg_detail['email']) ?>" class="abtn abtn-primary"><i class="fas fa-reply"></i> Reply by Email</a>
      <?php if (!empty($msg_detail['phone'])): ?>
      <a href="https://wa.me/<?= preg_replace('/\D/','',$msg_detail['phone']) ?>" class="abtn abtn-teal" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      <?php endif; ?>
      <form method="POST" onsubmit="return confirm('Delete message?')" style="margin-left:auto;">
        <input type="hidden" name="msg_id" value="<?= $msg_detail['id'] ?>">
        <button name="delete_msg" type="submit" class="abtn abtn-danger abtn-sm"><i class="fas fa-trash"></i> Delete</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-envelope"></i> All Messages</h3><span class="text-muted text-sm"><?= $total ?> total</span></div>
  <?php if (empty($msgs)): ?>
  <div class="empty-state"><i class="fas fa-inbox"></i><p>No messages found.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>From</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($msgs as $m): ?>
        <tr style="<?= !$m['is_read'] ? 'font-weight:600;' : '' ?>">
          <td><?= htmlspecialchars($m['name']) ?></td>
          <td class="text-sm"><?= htmlspecialchars($m['email']) ?></td>
          <td class="text-sm"><?= htmlspecialchars($m['subject'] ?: '—') ?></td>
          <td><span class="badge badge-<?= $m['is_read'] ? 'read' : 'unread' ?>"><?= $m['is_read'] ? 'Read' : 'Unread' ?></span></td>
          <td class="text-muted text-sm"><?= date('M j, Y', strtotime($m['submitted_at'])) ?></td>
          <td><div style="display:flex;gap:.4rem;">
            <a href="?view=<?= $m['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-eye"></i></a>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
              <input type="hidden" name="msg_id" value="<?= $m['id'] ?>">
              <button name="delete_msg" type="submit" class="abtn abtn-danger abtn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&status=<?= $filter ?>" class="page-link"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
    <?php for ($i=1;$i<=$pages;$i++): ?><a href="?page=<?=$i?>&status=<?= $filter ?>" class="page-link <?= $i===$page?'active':'' ?>"><?=$i?></a><?php endfor; ?>
    <?php if ($page < $pages): ?><a href="?page=<?= $page+1 ?>&status=<?= $filter ?>" class="page-link"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
