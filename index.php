<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('home');
$page_title = $page_data['title'] ?? 'Home';
$meta_desc  = $page_data['meta_desc'] ?? '';

$db          = get_db();
$posts       = $db->query("SELECT id, title, slug, category, excerpt, published_at FROM blog_posts WHERE is_published=1 ORDER BY published_at DESC LIMIT 3")->fetchAll();
$events_list = $db->query("SELECT * FROM events WHERE is_published=1 AND event_date >= NOW() ORDER BY event_date ASC LIMIT 3")->fetchAll();

include __DIR__ . '/includes/public_header.php';
?>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-glow hero-glow-1"></div>
  <div class="hero-glow hero-glow-2"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fas fa-globe-africa"></i> <?= block('home', 'hero.badge') ?>
      </div>
      <h1><?= block('home', 'hero.title') ?></h1>
      <p><?= block('home', 'hero.subtitle') ?></p>
      <div class="hero-actions">
        <a href="/services.php" class="btn btn-primary btn-lg">
          <i class="fas fa-compass"></i> <?= block('home', 'hero.cta1') ?>
        </a>
        <a href="/contact.php" class="btn btn-outline btn-lg">
          <i class="fas fa-headset"></i> <?= block('home', 'hero.cta2') ?>
        </a>
      </div>
      <div class="hero-stats">
        <?php for ($hs = 1; $hs <= 4; $hs++): ?>
        <div class="hero-stat">
          <div class="stat-val"><?= block('home', "hero.stat.$hs.value") ?><?php if (block_has('home', "hero.stat.$hs.plus")): ?><span><?= block('home', "hero.stat.$hs.plus") ?></span><?php endif; ?></div>
          <div class="stat-label"><?= block('home', "hero.stat.$hs.label") ?></div>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</section>

<!-- FEATURE STRIP -->
<div class="feature-strip">
  <div class="container">
    <div class="feature-strip-grid">
      <?php foreach (repeater_items('home', 'feature') as $ft): ?>
      <div class="feature-item">
        <div class="feature-item-icon"><i class="<?= $ft['icon'] ?: 'fas fa-circle-check' ?>" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title"><?= $ft['title'] ?></div>
          <div class="sub"><?= $ft['sub'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- SERVICES SECTION -->
<section class="section bg-offwhite">
  <div class="container">
    <div class="section-header center">
      <div class="section-label"><?= block('home', 'services.eyebrow') ?></div>
      <h2><?= block('home', 'services.heading') ?></h2>
      <p style="color:var(--grey-text);max-width:560px;margin-top:.5rem;"><?= block('home', 'services.subtitle') ?></p>
    </div>
    <div class="grid-3" style="gap:1.5rem;">
      <?php
      // Cards come from Admin → Pages → Home page, where they can be added and removed.
      $services = [];
      foreach (repeater_items('home', 'service') as $sv) {
          $services[] = [$sv['icon'] ?: 'fas fa-circle-check', $sv['name'], $sv['link'] ?: '#', $sv['desc']];
      }
      foreach ($services as $i => [$icon, $name, $link, $desc]):
      ?>
      <div class="card service-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>">
        <div class="service-icon"><i class="<?= $icon ?>"></i></div>
        <h3><?= $name ?></h3>
        <p><?= $desc ?></p>
        <a href="<?= $link ?>" class="service-link">Learn More <i class="fas fa-arrow-right" style="font-size:.75rem;"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-3">
      <a href="/services.php" class="btn btn-navy"><?= block('home', 'services.button') ?> <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- FEATURED PACKAGES -->
<section class="section bg-white">
  <div class="container">
    <div class="section-header center">
      <div class="section-label"><?= block('home', 'packages.eyebrow') ?></div>
      <h2><?= block('home', 'packages.heading') ?></h2>
      <p style="color:var(--grey-text);max-width:500px;margin-top:.5rem;"><?= block('home', 'packages.subtitle') ?></p>
    </div>
    <div class="grid-2" style="max-width:900px;margin:0 auto;">
      <?php foreach (repeater_items('home', 'package') as $qi => $pk): ?>
      <div class="package-card animate-on-scroll delay-<?= $qi + 1 ?>">
        <?php if ($pk['badge']): ?>
        <div class="package-badge"<?= $pk['colour'] ? ' style="background:' . $pk['colour'] . ';color:#fff;"' : '' ?>><i class="<?= $pk['icon'] ?: 'fas fa-star' ?>" style="font-size:.65rem;"></i> <?= $pk['badge'] ?></div>
        <?php endif; ?>
        <div class="package-img">
          <img src="<?= $pk['image'] ?>" alt="<?= $pk['title'] ?>" loading="lazy">
        </div>
        <div class="package-body">
          <h3><?= $pk['title'] ?></h3>
          <p><?= $pk['text'] ?></p>
          <a href="<?= $pk['link'] ?: '#' ?>" class="btn btn-primary"><?= $pk['button'] ?> <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BUY A CAR PROMO BANNER -->
<section class="section" style="background:linear-gradient(135deg,#071828 0%,#0d2d4a 100%);overflow:hidden;position:relative;">
  <div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 80% at 80% 50%,rgba(0,206,209,.07),transparent 70%);"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="grid-2" style="align-items:center;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label" style="color:var(--teal);"><?= block('home', 'carbanner.eyebrow') ?></div>
        <h2 style="color:#fff;margin-bottom:1rem;">
          <?= block('home', 'carbanner.heading') ?>
        </h2>
        <p style="color:rgba(255,255,255,.65);line-height:1.8;margin-bottom:2rem;">
          <?= block('home', 'carbanner.text') ?>
        </p>
        <div style="display:flex;flex-direction:column;gap:.85rem;margin-bottom:2rem;">
          <?php foreach(block_lines('home', 'carbanner.points') as $pt): ?>
          <div style="display:flex;gap:.75rem;align-items:center;">
            <span style="color:var(--teal);font-size:1rem;"><i class="fas fa-check-circle"></i></span>
            <span style="color:rgba(255,255,255,.75);font-size:.93rem;"><?= $pt ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="/buy-car.php" class="btn btn-primary btn-lg">
          <i class="fas fa-car"></i> <?= block('home', 'carbanner.button') ?>
        </a>
      </div>
      <div class="animate-on-scroll delay-2" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <?php
        $cars = [];
        foreach (repeater_items('home', 'bannercar') as $bc) {
            $cars[] = [$bc['image'], $bc['name'], $bc['type']];
        }
        foreach($cars as [$img,$name,$type]):
        ?>
        <div style="border-radius:14px;overflow:hidden;position:relative;aspect-ratio:4/3;">
          <img src="<?= $img ?>" alt="<?= $name ?>" loading="lazy"
               style="width:100%;height:100%;object-fit:cover;transition:transform .4s;"
               onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
          <div style="position:absolute;bottom:0;left:0;right:0;padding:.6rem .75rem;background:linear-gradient(transparent,rgba(0,0,0,.7));">
            <div style="color:#fff;font-size:.75rem;font-weight:700;"><?= $name ?></div>
            <div style="color:var(--teal);font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;"><?= $type ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section" style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-mid) 100%);">
  <div class="container">
    <div class="grid-2" style="align-items:center;gap:4rem;">
      <div>
        <div class="section-label" style="color:var(--teal);"><?= block('home', 'why.eyebrow') ?></div>
        <h2 style="color:#fff;margin-bottom:1rem;"><?= block('home', 'why.heading') ?></h2>
        <p style="color:rgba(255,255,255,.7);margin-bottom:2rem;"><?= block('home', 'why.text') ?></p>
        <div style="display:flex;flex-direction:column;gap:1rem;">
          <?php
          $whys = [];
          foreach (repeater_items('home', 'why') as $w) $whys[] = [$w['title'], $w['desc']];
          foreach ($whys as [$title, $desc]):
          ?>
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <span style="color:var(--teal);margin-top:2px;flex-shrink:0;font-size:1.1rem;"><i class="fas fa-check-circle"></i></span>
            <div>
              <div style="font-family:var(--font-head);font-weight:700;color:#fff;margin-bottom:.2rem;"><?= $title ?></div>
              <div style="font-size:.875rem;color:rgba(255,255,255,.6);"><?= $desc ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:2rem;">
          <a href="/about.php" class="btn btn-lg" style="background:var(--teal);color:#fff;border-color:var(--teal);"><?= block('home', 'why.button') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="animate-on-scroll">
        <div style="background:rgba(0,206,209,.08);border:1px solid rgba(0,206,209,.15);border-radius:var(--radius-xl);padding:2.5rem;">
          <div class="grid-2" style="gap:1rem;">
            <?php
            $fact_icons = ['fas fa-globe-africa', 'fas fa-clipboard-list', 'fas fa-bolt', 'fab fa-whatsapp', 'fas fa-medal', 'fas fa-lock'];
            $facts = [];
            foreach (block_lines('home', 'why.facts') as $fk => $flabel) {
                $facts[] = [$fact_icons[$fk] ?? 'fas fa-circle-check', $flabel];
            }
            foreach ($facts as [$icon, $label]):
            ?>
            <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:var(--radius-md);padding:1.25rem;text-align:center;">
              <div style="font-size:1.6rem;margin-bottom:.5rem;color:var(--teal);"><i class="<?= $icon ?>"></i></div>
              <div style="font-size:.8rem;font-weight:600;color:rgba(255,255,255,.75);"><?= $label ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section bg-offwhite">
  <div class="container">
    <div class="section-header center">
      <div class="section-label"><?= block('home', 'testimonials.eyebrow') ?></div>
      <h2><?= block('home', 'testimonials.heading') ?></h2>
    </div>
    <div class="grid-3">
      <?php
      $testimonials = [];
      foreach (repeater_items('home', 'testimonial') as $tm) {
          $testimonials[] = [
              $tm['initials'], $tm['name'], $tm['role'],
              max(0, min(5, (int)$tm['rating'])), $tm['text'],
          ];
      }
      foreach ($testimonials as $i => [$init, $name, $role, $rating, $text]):
      ?>
      <div class="testimonial-card animate-on-scroll delay-<?= $i+1 ?>">
        <div class="testimonial-stars">
          <?php for($s=0;$s<$rating;$s++) echo '<i class="fas fa-star"></i>'; ?>
        </div>
        <div class="testimonial-text"><?= $text ?></div>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?= $init ?></div>
          <div>
            <div class="testimonial-name"><?= $name ?></div>
            <div class="testimonial-role"><?= $role ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- LATEST BLOG -->
<?php if (!empty($posts)): ?>
<section class="section bg-white">
  <div class="container">
    <div class="section-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div>
        <div class="section-label"><?= block('home', 'blog.eyebrow') ?></div>
        <h2><?= block('home', 'blog.heading') ?></h2>
      </div>
      <a href="/blog.php" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);"><?= block('home', 'blog.button') ?> <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="grid-3">
      <?php foreach ($posts as $i => $post): ?>
      <a href="/blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card animate-on-scroll delay-<?= $i+1 ?>" style="display:block;">
        <div class="blog-img">
          <img src="/assets/images/services/blog.jpg" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
        </div>
        <div class="blog-body">
          <div class="blog-meta">
            <span class="blog-cat"><?= htmlspecialchars($post['category']) ?></span>
            <span><i class="far fa-calendar" style="font-size:.75rem;"></i> <?= date('M j, Y', strtotime($post['published_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars($post['title']) ?></h3>
          <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CONTACT STRIP -->
<div class="contact-strip">
  <div class="container">
    <div class="contact-strip-grid">
      <div class="contact-item">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div>
          <div class="contact-item-label"><?= block('home', 'strip.phone_gh_label') ?></div>
          <div class="contact-item-val"><a href="tel:<?= preg_replace('/\D/','',get_setting('phone_gh')) ?>" style="color:inherit;"><?= htmlspecialchars(get_setting('phone_gh','+233 244 135 696')) ?></a></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div>
          <div class="contact-item-label"><?= block('home', 'strip.phone_uk_label') ?></div>
          <div class="contact-item-val"><a href="tel:<?= preg_replace('/\D/','',get_setting('phone_uk')) ?>" style="color:inherit;"><?= htmlspecialchars(get_setting('phone_uk','+44 743 522 1725')) ?></a></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div>
          <div class="contact-item-label"><?= block('home', 'strip.address_label') ?></div>
          <div class="contact-item-val"><?= htmlspecialchars(get_setting('address','Anaji, Takoradi, Ghana')) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
