<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();

$db  = get_db();
$msg = '';

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post'])) {
    $db->prepare("DELETE FROM blog_posts WHERE id=?")->execute([(int)$_POST['post_id']]);
    log_action('Delete','blog_posts',(int)$_POST['post_id'],'Blog post deleted.');
    header('Location: /admin/blog/index.php?deleted=1');
    exit;
}
// Toggle publish
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_publish'])) {
    $cur = $db->prepare("SELECT is_published FROM blog_posts WHERE id=? LIMIT 1");
    $cur->execute([(int)$_POST['post_id']]);
    $new = $cur->fetchColumn() ? 0 : 1;
    $db->prepare("UPDATE blog_posts SET is_published=? WHERE id=?")->execute([$new, (int)$_POST['post_id']]);
    header('Location: /admin/blog/index.php');
    exit;
}

$posts = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();

$admin_page_title = 'Blog Posts';
include __DIR__ . '/../header.php';
?>

<?php if (!empty($_GET['deleted'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Post deleted.</div><?php endif; ?>
<?php if (!empty($_GET['saved'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Post saved successfully.</div><?php endif; ?>

<div class="flex-between mb-3">
  <div></div>
  <a href="/admin/blog/edit.php" class="abtn abtn-primary"><i class="fas fa-plus"></i> New Post</a>
</div>

<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-newspaper"></i> All Blog Posts</h3><span class="text-muted text-sm"><?= count($posts) ?> posts</span></div>
  <?php if (empty($posts)): ?>
  <div class="empty-state"><i class="fas fa-newspaper"></i><p>No blog posts yet. Create your first post.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Author</th><th>Published</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
        <tr>
          <td class="text-muted text-sm"><?= $p['id'] ?></td>
          <td style="font-weight:600;max-width:280px;"><?= htmlspecialchars($p['title']) ?></td>
          <td class="text-sm"><?= htmlspecialchars($p['category']) ?></td>
          <td class="text-sm"><?= htmlspecialchars($p['author']) ?></td>
          <td>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
              <button name="toggle_publish" type="submit" class="abtn abtn-sm <?= $p['is_published'] ? 'abtn-success' : 'abtn-outline' ?>">
                <?= $p['is_published'] ? '<i class="fas fa-eye"></i> Live' : '<i class="fas fa-eye-slash"></i> Draft' ?>
              </button>
            </form>
          </td>
          <td class="text-muted text-sm"><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
          <td><div style="display:flex;gap:.4rem;">
            <a href="/admin/blog/edit.php?id=<?= $p['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-edit"></i></a>
            <a href="/blog-post.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" class="abtn abtn-outline abtn-sm"><i class="fas fa-external-link-alt"></i></a>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete post?')">
              <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
              <button name="delete_post" type="submit" class="abtn abtn-danger abtn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
