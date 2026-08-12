<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();

$db     = get_db();
$per_pg = 20;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_pg;
$search = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';
$view   = (int)($_GET['view'] ?? 0);

// Export to CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv' && can('export_applications')) {
    // Build query
    $where = '1=1';
    $params = [];
    if ($search) { $where .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR nationality LIKE ?)"; $params = array_fill(0, 4, "%$search%"); }
    if ($filter)  { $where .= " AND status = ?"; $params[] = $filter; }

    $stmt = $db->prepare("SELECT * FROM dubai_applications WHERE $where ORDER BY submitted_at DESC");
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=dubai_applications_' . date('Ymd_His') . '.csv');
    $output = fopen('php://output', 'w');
    if (!empty($rows)) {
        // Output headers
        fputcsv($output, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    log_action('ExportApplications', 'dubai_applications', 0, 'Exported Dubai applications to CSV.');
    exit;
}

// Status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && can('manage_applications')) {
    $db->prepare("UPDATE dubai_applications SET status=? WHERE id=?")->execute([$_POST['status'], $_POST['app_id']]);
    log_action('UpdateStatus', 'dubai_applications', (int)$_POST['app_id'], "Status set to {$_POST['status']}");
    header('Location: /admin/applications/dubai.php?updated=1');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_app']) && can('manage_applications')) {
    $db->prepare("DELETE FROM dubai_applications WHERE id=?")->execute([(int)$_POST['app_id']]);
    log_action('Delete', 'dubai_applications', (int)$_POST['app_id'], 'Deleted application.');
    header('Location: /admin/applications/dubai.php?deleted=1');
    exit;
}

// View single
$app = null;
if ($view) {
    $s = $db->prepare("SELECT * FROM dubai_applications WHERE id=? LIMIT 1");
    $s->execute([$view]);
    $app = $s->fetch();
}

// Build query
$where = '1=1';
$params = [];
if ($search) { $where .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR nationality LIKE ?)"; $params = array_fill(0, 4, "%$search%"); }
if ($filter)  { $where .= " AND status = ?"; $params[] = $filter; }

$total   = $db->prepare("SELECT COUNT(*) FROM dubai_applications WHERE $where"); $total->execute($params); $total = $total->fetchColumn();
$apps    = $db->prepare("SELECT id,full_name,dob,nationality,gender,phone,email,status,submitted_at FROM dubai_applications WHERE $where ORDER BY submitted_at DESC LIMIT $per_pg OFFSET $offset");
$apps->execute($params);
$apps    = $apps->fetchAll();
$pages   = ceil($total / $per_pg);

$admin_page_title = 'Dubai Applications';
$admin_page_sub   = "$total total application(s)";
include __DIR__ . '/../header.php';

$statuses = ['new','reviewed','approved','rejected'];
?>

<?php if (!empty($_GET['updated'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Status updated successfully.</div><?php endif; ?>
<?php if (!empty($_GET['deleted'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Application deleted.</div><?php endif; ?>

<!-- FILTER BAR -->
<div class="acard mb-3">
  <div class="acard-body" style="padding:1rem 1.5rem;">
    <form method="GET" style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
      <div class="search-bar" style="flex:1;min-width:220px;">
        <i class="fas fa-search"></i>
        <input type="text" name="q" placeholder="Search name, email, phone..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <select name="status" class="aform-control" style="width:auto;">
        <option value="">All Statuses</option>
        <?php foreach ($statuses as $s): ?>
        <option value="<?=$s?>" <?= $filter===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="abtn abtn-primary"><i class="fas fa-filter"></i> Filter</button>
      <a href="?" class="abtn abtn-outline">Clear</a>
      <?php if (can('export_applications')): ?>
      <a href="?export=csv&q=<?= urlencode($search) ?>&status=<?= urlencode($filter) ?>" class="abtn abtn-teal" style="margin-left:auto;"><i class="fas fa-file-export"></i> Export CSV</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- VIEW MODAL -->
<?php if ($app): ?>
<div style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;display:flex;align-items:flex-start;justify-content:center;padding:2rem;overflow-y:auto;" id="viewModal">
  <div style="background:var(--a-white);border-radius:var(--a-radius-lg);width:100%;max-width:700px;box-shadow:0 24px 64px rgba(0,0,0,.2);">
    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--a-border);display:flex;align-items:center;justify-content:space-between;">
      <h3 style="font-family:var(--a-font-head);font-weight:700;display:flex;align-items:center;gap:.5rem;"><i class="fas fa-city" style="color:var(--a-teal);"></i> Dubai Application #<?= $app['id'] ?></h3>
      <a href="?" class="abtn abtn-outline abtn-sm"><i class="fas fa-times"></i></a>
    </div>
    <div style="padding:1.5rem;display:grid;grid-template-columns:1fr 1fr;gap:.6rem .75rem;">
      <?php
      $fields = ['Full Name'=>'full_name','Date of Birth'=>'dob','Place of Birth'=>'place_of_birth','Nationality'=>'nationality','Gender'=>'gender','Marital Status'=>'marital_status','Religion'=>'religion','Phone'=>'phone','Email'=>'email','Address'=>'address','Spouse'=>'spouse_name','Children'=>'children_info','Father'=>'father_name','Mother'=>'mother_name','Company'=>'company','Position'=>'position','Emp. Start'=>'emp_start','Salary'=>'salary','Institution'=>'institution','Study Period'=>'study_period','Travel History'=>'travel_history','Emergency Name'=>'emergency_contact_name','Emergency Phone'=>'emergency_contact_phone'];
      foreach ($fields as $label => $key):
        if (empty($app[$key])) continue;
      ?>
      <div style="font-size:.82rem;border-bottom:1px solid var(--a-border);padding:.4rem 0;">
        <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;"><?= $label ?></div>
        <div style="font-weight:600;margin-top:.15rem;"><?= htmlspecialchars($app[$key]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (can('manage_applications')): ?>
    <div style="padding:1.25rem 1.5rem;border-top:1px solid var(--a-border);display:flex;gap:.75rem;flex-wrap:wrap;">
      <form method="POST" style="display:flex;gap:.75rem;align-items:center;flex:1;">
        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
        <select name="status" class="aform-control" style="width:auto;flex:1;">
          <?php foreach ($statuses as $s): ?><option value="<?=$s?>" <?= $app['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select>
        <button name="update_status" type="submit" class="abtn abtn-primary"><i class="fas fa-check"></i> Update</button>
      </form>
      <form method="POST" onsubmit="return confirm('Delete this application?')">
        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
        <button name="delete_app" type="submit" class="abtn abtn-danger"><i class="fas fa-trash"></i> Delete</button>
      </form>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<!-- TABLE -->
<div class="acard">
  <div class="acard-header">
    <h3><i class="fas fa-city"></i> All Dubai Applications</h3>
    <span class="text-muted text-sm"><?= $total ?> total</span>
  </div>
  <?php if (empty($apps)): ?>
  <div class="empty-state"><i class="fas fa-city"></i><p>No applications found.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Full Name</th><th>Nationality</th><th>Gender</th><th>Phone</th><th>Email</th><th>Status</th><th>Date</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($apps as $a): ?>
        <tr>
          <td class="text-muted text-sm"><?= $a['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($a['full_name']) ?></td>
          <td><?= htmlspecialchars($a['nationality']) ?></td>
          <td><?= htmlspecialchars($a['gender']) ?></td>
          <td><?= htmlspecialchars($a['phone']) ?></td>
          <td class="text-sm"><?= htmlspecialchars($a['email']) ?></td>
          <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
          <td class="text-muted text-sm"><?= date('M j, Y', strtotime($a['submitted_at'])) ?></td>
          <td>
            <div style="display:flex;gap:.4rem;">
              <a href="?view=<?= $a['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-eye"></i></a>
              <?php if (can('manage_applications')): ?>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                <button name="delete_app" type="submit" class="abtn abtn-danger abtn-sm"><i class="fas fa-trash"></i></button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <!-- PAGINATION -->
  <?php if ($pages > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&q=<?= urlencode($search) ?>&status=<?= $filter ?>" class="page-link"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
    <?php for ($i=1;$i<=$pages;$i++): ?><a href="?page=<?=$i?>&q=<?= urlencode($search) ?>&status=<?= $filter ?>" class="page-link <?= $i===$page?'active':'' ?>"><?=$i?></a><?php endfor; ?>
    <?php if ($page < $pages): ?><a href="?page=<?= $page+1 ?>&q=<?= urlencode($search) ?>&status=<?= $filter ?>" class="page-link"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
