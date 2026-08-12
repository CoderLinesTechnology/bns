<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
require_once __DIR__ . '/../../includes/blocks.php';
admin_start_session();
admin_check_auth();
require_permission('manage_blog');

$db     = get_db();
$id     = (int)($_GET['id'] ?? 0);
$post   = $id ? $db->prepare("SELECT * FROM blog_posts WHERE id=? LIMIT 1") && false : null;
if ($id) { $s = $db->prepare("SELECT * FROM blog_posts WHERE id=? LIMIT 1"); $s->execute([$id]); $post = $s->fetch(); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $slug    = trim($_POST['slug']    ?? '');
    $cat     = trim($_POST['category']?? '');
    $author  = trim($_POST['author']  ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    // The post body is echoed raw on blog-post.php, so run it through the same
    // tag/attribute allowlist the page editor uses before it reaches the database.
    $content = sanitize_rich_html($_POST['content'] ?? '');
    $pub     = isset($_POST['is_published']) ? 1 : 0;
    if (!$slug) $slug = strtolower(preg_replace('/[^a-z0-9]+/','-',$title));
    if (!$title) $errors[] = 'Title is required.';
    if (!$content) $errors[] = 'Content is required.';
    if (!csrf_verify()) $errors[] = 'Security check failed — please try again.';
    if (empty($errors)) {
        if ($id) {
            $db->prepare("UPDATE blog_posts SET title=?,slug=?,category=?,author=?,excerpt=?,content=?,is_published=?,published_at=? WHERE id=?")
               ->execute([$title,$slug,$cat,$author,$excerpt,$content,$pub,$pub?date('Y-m-d H:i:s'):null,$id]);
            log_action('EditPost','blog_posts',$id,"Updated: $title");
        } else {
            $db->prepare("INSERT INTO blog_posts(title,slug,category,author,excerpt,content,is_published,published_at,created_at) VALUES(?,?,?,?,?,?,?,?,NOW())")
               ->execute([$title,$slug,$cat,$author,$excerpt,$content,$pub,$pub?date('Y-m-d H:i:s'):null]);
            log_action('NewPost','blog_posts',$db->lastInsertId(),"Created: $title");
        }
        header('Location: /admin/blog/index.php?saved=1');
        exit;
    }
}

$admin_page_title = $id ? 'Edit Blog Post' : 'New Blog Post';
$admin_extra_css  = '<link rel="stylesheet" href="/assets/css/editor.css">';
$admin_extra_js   = '<script src="/assets/js/editor.js"></script>';
include __DIR__ . '/../header.php';
?>
<?php if (!empty($errors)): ?><div class="aalert aalert-error mb-2"><i class="fas fa-exclamation-circle"></i><?= implode('<br>',$errors) ?></div><?php endif; ?>
<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-<?= $id ? 'edit' : 'plus' ?>"></i> <?= $admin_page_title ?></h3>
    <a href="/admin/blog/index.php" class="abtn abtn-outline abtn-sm"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
  <div class="acard-body">
    <form method="POST">
      <?= csrf_field() ?>
      <div class="aform-row">
        <div class="aform-group"><label>Title <span class="req">*</span></label><input type="text" name="title" class="aform-control" value="<?= htmlspecialchars($post['title']??$_POST['title']??'') ?>" required></div>
        <div class="aform-group"><label>Slug</label><input type="text" name="slug" class="aform-control" value="<?= htmlspecialchars($post['slug']??$_POST['slug']??'') ?>" placeholder="auto-generated"></div>
      </div>
      <div class="aform-row">
        <div class="aform-group"><label>Category</label><input type="text" name="category" class="aform-control" value="<?= htmlspecialchars($post['category']??$_POST['category']??'') ?>" placeholder="Visa, Travel, News..."></div>
        <div class="aform-group"><label>Author</label><input type="text" name="author" class="aform-control" value="<?= htmlspecialchars($post['author']??$_POST['author']??($_SESSION['admin_name']??'BNS Team')) ?>"></div>
      </div>
      <div class="aform-group"><label>Excerpt</label><textarea name="excerpt" class="aform-control" rows="2" placeholder="Short summary shown in listings..."><?= htmlspecialchars($post['excerpt']??$_POST['excerpt']??'') ?></textarea></div>
      <div class="aform-group"><label>Content <span class="req">*</span></label><textarea name="content" id="content" data-rich class="aform-control" rows="16"><?= htmlspecialchars($post['content']??$_POST['content']??'') ?></textarea></div>
      <div class="aform-group" style="display:flex;align-items:center;gap:.6rem;">
        <input type="checkbox" name="is_published" id="is_published" value="1" style="width:auto;" <?= ($post['is_published']??0)?'checked':'' ?>>
        <label for="is_published" style="margin:0;font-weight:500;">Publish immediately</label>
      </div>
      <div style="display:flex;gap:.75rem;margin-top:.5rem;">
        <button type="submit" class="abtn abtn-primary"><i class="fas fa-save"></i> Save Post</button>
        <a href="/admin/blog/index.php" class="abtn abtn-outline"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
