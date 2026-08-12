<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();
require_permission('edit_pages');
$db = get_db();

// Save page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $pid     = (int)($_POST['page_id'] ?? 0);
    $title   = trim($_POST['title']   ?? '');
    $meta    = trim($_POST['meta_desc'] ?? '');
    $content = $_POST['content'] ?? '';
    if ($pid) {
        $db->prepare("UPDATE site_pages SET title=?,meta_desc=?,content=? WHERE id=?")->execute([$title,$meta,$content,$pid]);
        log_action('EditPage','site_pages',$pid,"Updated: $title");
    } else {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/','-',$title));
        $db->prepare("INSERT INTO site_pages(title,slug,meta_desc,content) VALUES(?,?,?,?)")->execute([$title,$slug,$meta,$content]);
        log_action('NewPage','site_pages',$db->lastInsertId(),"Created: $title");
    }
    header('Location: /admin/pages/index.php?saved=1');
    exit;
}

$edit_page = null;
if (!empty($_GET['edit'])) { $s = $db->prepare("SELECT * FROM site_pages WHERE id=? LIMIT 1"); $s->execute([(int)$_GET['edit']]); $edit_page = $s->fetch(); }
$pages_list = $db->query("SELECT id,title,slug,updated_at FROM site_pages ORDER BY id ASC")->fetchAll();
$admin_page_title = 'Pages';
include __DIR__ . '/../header.php';
?>
<?php if (!empty($_GET['saved'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Page saved.</div><?php endif; ?>

<div class="grid-2a" style="align-items:start;">
  <div class="acard">
    <div class="acard-header">
      <h3><i class="fas fa-<?= $edit_page ? 'edit' : 'plus' ?>"></i> <?= $edit_page ? 'Edit Page' : 'New Page' ?></h3>
      <?php if ($edit_page): ?><a href="?" class="abtn abtn-outline abtn-sm"><i class="fas fa-plus"></i> New</a><?php endif; ?>
    </div>
    <div class="acard-body">
      <form method="POST">
        <input type="hidden" name="page_id" value="<?= $edit_page['id'] ?? 0 ?>">
        <div class="aform-group"><label>Page Title <span class="req">*</span></label><input type="text" name="title" class="aform-control" value="<?= htmlspecialchars($edit_page['title']??'') ?>" required></div>
        <div class="aform-group"><label>Meta Description</label><input type="text" name="meta_desc" class="aform-control" placeholder="For SEO — keep under 160 characters" value="<?= htmlspecialchars($edit_page['meta_desc']??'') ?>"></div>
        <div class="aform-group"><label>Content</label><textarea name="content" class="aform-control" rows="10"><?= htmlspecialchars($edit_page['content']??'') ?></textarea></div>
        <button name="save_page" type="submit" class="abtn abtn-primary w-full"><i class="fas fa-save"></i> Save Page</button>
      </form>
    </div>
  </div>

  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-file-alt"></i> All Pages</h3></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Slug</th><th>Last Updated</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($pages_list as $pg): ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($pg['title']) ?></td>
            <td class="text-muted text-sm"><?= htmlspecialchars($pg['slug']) ?></td>
            <td class="text-muted text-sm"><?= $pg['updated_at'] ? date('M j, Y', strtotime($pg['updated_at'])) : '—' ?></td>
            <td><a href="?edit=<?= $pg['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-edit"></i> Edit</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
