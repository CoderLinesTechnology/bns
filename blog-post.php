<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$slug = trim($_GET['slug'] ?? '');
if (empty($slug)) { header('Location: /blog.php'); exit; }

$db   = get_db();
$stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1 LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) { header('Location: /blog.php'); exit; }

$page_title = $post['title'];
$meta_desc  = $post['excerpt'] ?? '';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero">
  <div class="container page-hero-content">
    <div class="section-label"><?= htmlspecialchars($post['category']) ?></div>
    <h1 style="max-width:800px;"><?= htmlspecialchars($post['title']) ?></h1>
    <div style="display:flex;align-items:center;gap:1.5rem;margin-top:1rem;flex-wrap:wrap;">
      <span style="color:rgba(255,255,255,.6);font-size:.85rem;display:flex;align-items:center;gap:.4rem;">
        <i class="far fa-calendar"></i> <?= date('F j, Y', strtotime($post['published_at'])) ?>
      </span>
      <span style="color:rgba(255,255,255,.6);font-size:.85rem;display:flex;align-items:center;gap:.4rem;">
        <i class="far fa-user"></i> <?= htmlspecialchars($post['author']) ?>
      </span>
    </div>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/blog.php">Blog</a><span>/</span><span><?= htmlspecialchars($post['title']) ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container" style="max-width:860px;">
    <?php if (!empty($post['featured_img'])): ?>
    <img src="<?= htmlspecialchars($post['featured_img']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" style="width:100%;border-radius:var(--radius-xl);margin-bottom:2rem;max-height:420px;object-fit:cover;">
    <?php endif; ?>
    <div class="card" style="padding:2.5rem;line-height:1.8;">
      <div style="font-size:1rem;color:var(--dark-text);"><?= $post['content'] ?></div>
    </div>
    <div style="margin-top:2rem;display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
      <a href="/blog.php" class="btn btn-navy"><i class="fas fa-arrow-left"></i> Back to Blog</a>
      <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>?text=I+read+your+article+on+<?= urlencode($post['title']) ?>" class="btn btn-primary" target="_blank"><i class="fab fa-whatsapp"></i> Share on WhatsApp</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
