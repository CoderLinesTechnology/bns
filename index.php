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
      <?php foreach (['fas fa-shield-alt', 'fas fa-bolt', 'fas fa-globe', 'fas fa-headset'] as $fi => $ficon): $fn = $fi + 1; ?>
      <div class="feature-item">
        <div class="feature-item-icon"><i class="<?= $ficon ?>" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title"><?= block('home', "feature.$fn.title") ?></div>
          <div class="sub"><?= block('home', "feature.$fn.sub") ?></div>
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
      // Icon and destination are structural; titles and descriptions are editable
      // through Admin → Pages → Home page.
      $service_meta = [
        ['fas fa-passport',       '/visa.php'],
        ['fas fa-car',            '/airport-pickup.php'],
        ['fas fa-car-side',       '/car-rentals.php'],
        ['fas fa-hotel',          '/hotel-reservation.php'],
        ['fas fa-umbrella-beach', '/tourism-packages.php'],
        ['fas fa-id-card',        '/passport.php'],
        ['fas fa-briefcase',      '/job-recruitment.php'],
        ['fas fa-box',            '/package-collection.php'],
        ['fas fa-user-nurse',     '/nurse-recruitment.php'],
        ['fas fa-bolt',           '/electrical-training.php'],
        ['fas fa-city',           '/dubai-tour.php'],
        ['fas fa-globe-asia',     '/business-trip.php'],
        ['fas fa-car-alt',        '/buy-car.php'],
      ];
      $services = [];
      foreach ($service_meta as $mi => [$icon, $link]) {
          $n = $mi + 1;
          $services[] = [$icon, block('home', "service.$n.name"), $link, block('home', "service.$n.desc")];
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
      <div class="package-card animate-on-scroll delay-1">
        <div class="package-badge"><i class="fas fa-trophy" style="font-size:.65rem;"></i> <?= block('home', 'package.1.badge') ?></div>
        <div class="package-img">
          <img src="<?= block('home', 'package.1.image') ?>" alt="<?= block('home', 'package.1.title') ?>" loading="lazy">
        </div>
        <div class="package-body">
          <h3><?= block('home', 'package.1.title') ?></h3>
          <p><?= block('home', 'package.1.text') ?></p>
          <a href="/dubai-tour.php" class="btn btn-primary"><?= block('home', 'package.1.button') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="package-card animate-on-scroll delay-2">
        <div class="package-badge" style="background:var(--navy);color:#fff;"><i class="fas fa-globe-asia" style="font-size:.65rem;"></i> <?= block('home', 'package.2.badge') ?></div>
        <div class="package-img">
          <img src="<?= block('home', 'package.2.image') ?>" alt="<?= block('home', 'package.2.title') ?>" loading="lazy">
        </div>
        <div class="package-body">
          <h3><?= block('home', 'package.2.title') ?></h3>
          <p><?= block('home', 'package.2.text') ?></p>
          <a href="/business-trip.php" class="btn btn-primary"><?= block('home', 'package.2.button') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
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
          <?php foreach([block('home','carbanner.point.1'), block('home','carbanner.point.2'), block('home','carbanner.point.3'), block('home','carbanner.point.4')] as $pt): if (!$pt) continue; ?>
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
        for ($ci = 1; $ci <= 4; $ci++) {
            if (!block_has('home', "carbanner.car.$ci.image")) continue;
            $cars[] = [
                block('home', "carbanner.car.$ci.image"),
                block('home', "carbanner.car.$ci.name"),
                block('home', "carbanner.car.$ci.type"),
            ];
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
          for ($wi = 1; $wi <= 4; $wi++) {
              if (!block_has('home', "why.$wi.title")) continue;
              $whys[] = [block('home', "why.$wi.title"), block('home', "why.$wi.desc")];
          }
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
            foreach ($fact_icons as $fk => $ficon2) {
                $n = $fk + 1;
                if (!block_has('home', "why.fact.$n")) continue;
                $facts[] = [$ficon2, block('home', "why.fact.$n")];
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
      for ($ti = 1; $ti <= 6; $ti++) {
          if (!block_has('home', "testimonial.$ti.name")) continue;
          $testimonials[] = [
              block('home', "testimonial.$ti.initials"),
              block('home', "testimonial.$ti.name"),
              block('home', "testimonial.$ti.role"),
              max(0, min(5, (int)block_raw('home', "testimonial.$ti.rating"))),
              block('home', "testimonial.$ti.text"),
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
