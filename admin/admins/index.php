<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();
require_permission('manage_admins');
$db = get_db();

// Create / update admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_admin'])) {
    $aid      = (int)($_POST['admin_id'] ?? 0);
    $uname    = trim($_POST['username']  ?? '');
    $fname    = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email']     ?? '');
    $role_id  = (int)($_POST['role_id'] ?? 1);
    $password = trim($_POST['password'] ?? '');
    $active   = isset($_POST['is_active']) ? 1 : 0;
    if ($aid) {
        if ($password) {
            $db->prepare("UPDATE admin_users SET username=?,full_name=?,email=?,role_id=?,is_active=?,password_hash=? WHERE id=?")->execute([$uname,$fname,$email,$role_id,$active,password_hash($password,PASSWORD_DEFAULT),$aid]);
        } else {
            $db->prepare("UPDATE admin_users SET username=?,full_name=?,email=?,role_id=?,is_active=? WHERE id=?")->execute([$uname,$fname,$email,$role_id,$active,$aid]);
        }
        log_action('EditAdmin','admin_users',$aid,"Updated admin: $uname");
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $db->prepare("INSERT INTO admin_users(username,full_name,email,role_id,password_hash,is_active) VALUES(?,?,?,?,?,?)")->execute([$uname,$fname,$email,$role_id,$hash,$active]);
        log_action('CreateAdmin','admin_users',$db->lastInsertId(),"Created: $uname");
    }
    header('Location: /admin/admins/index.php?saved=1');
    exit;
}
// Toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_active'])) {
    $aid = (int)$_POST['admin_id'];
    if ($aid === (int)$_SESSION['admin_id']) { header('Location: /admin/admins/index.php?err=self'); exit; }
    $cur = $db->prepare("SELECT is_active FROM admin_users WHERE id=? LIMIT 1"); $cur->execute([$aid]); $new = $cur->fetchColumn() ? 0 : 1;
    $db->prepare("UPDATE admin_users SET is_active=? WHERE id=?")->execute([$new,$aid]);
    header('Location: /admin/admins/index.php');
    exit;
}

$edit_admin = null;
if (!empty($_GET['edit'])) { $s = $db->prepare("SELECT * FROM admin_users WHERE id=? LIMIT 1"); $s->execute([(int)$_GET['edit']]); $edit_admin = $s->fetch(); }
$admins = $db->query("SELECT au.*,ar.label AS role_label FROM admin_users au LEFT JOIN admin_roles ar ON au.role_id=ar.id ORDER BY au.id ASC")->fetchAll();
$roles  = $db->query("SELECT * FROM admin_roles ORDER BY id ASC")->fetchAll();
$admin_page_title = 'Admin Users';
include __DIR__ . '/../header.php';
?>
<?php if (!empty($_GET['saved'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Admin saved.</div><?php endif; ?>
<?php if (!empty($_GET['err'])): ?><div class="aalert aalert-error mb-2"><i class="fas fa-exclamation-circle"></i> Cannot deactivate your own account.</div><?php endif; ?>

<div class="grid-2a" style="align-items:start;">
  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-<?= $edit_admin ? 'edit' : 'user-plus' ?>"></i> <?= $edit_admin ? 'Edit Admin' : 'Create Admin' ?></h3>
      <?php if ($edit_admin): ?><a href="?" class="abtn abtn-outline abtn-sm"><i class="fas fa-plus"></i> New</a><?php endif; ?>
    </div>
    <div class="acard-body">
      <form method="POST">
        <input type="hidden" name="admin_id" value="<?= $edit_admin['id'] ?? 0 ?>">
        <div class="aform-row">
          <div class="aform-group"><label>Username <span class="req">*</span></label><input type="text" name="username" class="aform-control" value="<?= htmlspecialchars($edit_admin['username']??'') ?>" required></div>
          <div class="aform-group"><label>Full Name</label><input type="text" name="full_name" class="aform-control" value="<?= htmlspecialchars($edit_admin['full_name']??'') ?>"></div>
        </div>
        <div class="aform-group"><label>Email</label><input type="email" name="email" class="aform-control" value="<?= htmlspecialchars($edit_admin['email']??'') ?>"></div>
        <div class="aform-row">
          <div class="aform-group"><label>Role</label>
            <select name="role_id" class="aform-control">
              <?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= ($edit_admin['role_id']??1)==$r['id']?'selected':'' ?>><?= htmlspecialchars($r['label']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="aform-group"><label>Password <?= $edit_admin ? '(leave blank to keep)' : '<span class="req">*</span>' ?></label><input type="password" name="password" class="aform-control" <?= !$edit_admin ? 'required' : '' ?>></div>
        </div>
        <div class="aform-group" style="display:flex;align-items:center;gap:.6rem;">
          <input type="checkbox" name="is_active" id="aa" value="1" style="width:auto;" <?= ($edit_admin['is_active']??1)?'checked':'' ?>>
          <label for="aa" style="margin:0;font-weight:500;">Active Account</label>
        </div>
        <button name="save_admin" type="submit" class="abtn abtn-primary w-full"><i class="fas fa-save"></i> Save Admin</button>
      </form>
    </div>
  </div>

  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-users-cog"></i> All Admins</h3><span class="text-muted text-sm"><?= count($admins) ?> users</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Username</th><th>Full Name</th><th>Role</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($admins as $a): ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($a['username']) ?></td>
            <td class="text-sm"><?= htmlspecialchars($a['full_name'] ?: '—') ?></td>
            <td class="text-sm"><?= htmlspecialchars($a['role_label'] ?: '—') ?></td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="admin_id" value="<?= $a['id'] ?>">
                <button name="toggle_active" type="submit" class="abtn abtn-sm <?= $a['is_active'] ? 'abtn-success' : 'abtn-outline' ?>">
                  <?= $a['is_active'] ? '<i class="fas fa-check"></i> Active' : '<i class="fas fa-ban"></i> Inactive' ?>
                </button>
              </form>
            </td>
            <td class="text-muted text-sm"><?= $a['last_login'] ? date('M j, Y', strtotime($a['last_login'])) : 'Never' ?></td>
            <td><a href="?edit=<?= $a['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-edit"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
