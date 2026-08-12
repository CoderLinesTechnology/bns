<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$db    = get_db();
$posts = $db->query("SELECT * FROM blog_posts WHERE is_published=1 ORDER BY published_at DESC")->fetchAll();

$page_data  = get_page('home');
$page_title = 'Blog — BNS Consultancy';
$meta_desc  = 'Read the latest news, travel tips, and updates from BNS Consultancy.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('blog', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('blog', 'hero.eyebrow') ?></div>
    <h1><?= block('blog', 'hero.title') ?></h1>
    <p><?= block('blog', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('blog', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <?php if (empty($posts)): ?>
    <div style="text-align:center;padding:4rem 0;">
      <i class="fas fa-newspaper" style="font-size:3rem;color:var(--grey-mid);display:block;margin-bottom:1rem;"></i>
      <h3 style="color:var(--grey-text);"><?= block('blog', 'empty.heading') ?></h3>
      <p style="color:var(--grey-text);"><?= block('blog', 'empty.text') ?></p>
    </div>
    <?php else: ?>
    <div class="grid-3">
      <?php foreach ($posts as $i => $post): ?>
      <a href="/blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card animate-on-scroll delay-<?= ($i%3)+1 ?>" style="display:block;">
        <div class="blog-img">
          <?php if (!empty($post['featured_img'])): ?>
          <img src="<?= htmlspecialchars($post['featured_img']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
          <?php else: ?>
          <div style="background:linear-gradient(135deg,var(--navy),var(--navy-light));height:100%;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-newspaper" style="color:rgba(255,255,255,.2);font-size:3rem;"></i>
          </div>
          <?php endif; ?>
        </div>
        <div class="blog-body">
          <div class="blog-meta">
            <span class="blog-cat"><?= htmlspecialchars($post['category']) ?></span>
            <span><i class="far fa-calendar" style="font-size:.75rem;"></i> <?= date('M j, Y', strtotime($post['published_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars($post['title']) ?></h3>
          <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
          <span class="service-link" style="display:inline-flex;align-items:center;gap:.35rem;color:var(--teal);font-size:.85rem;font-weight:600;">Read More <i class="fas fa-arrow-right" style="font-size:.75rem;"></i></span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
