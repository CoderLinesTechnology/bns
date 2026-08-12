<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('tourism-packages');
$page_title = $page_data['title'] ?? 'Tourism Packages';
$meta_desc  = $page_data['meta_desc'] ?? 'Explore Ghana with BNS Consultancy\'s top-rated tourism packages. Visit historic castles, national parks, beaches and more.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<!-- Hero -->
<div class="tp-hero">
  <div class="tp-hero-overlay"></div>
  <div class="tp-hero-content">
    <div class="section-label" style="color:rgba(255,255,255,.75);"><?= block('tourism-packages', 'hero.eyebrow') ?></div>
    <h1><?= block('tourism-packages', 'hero.title') ?></h1>
    <p><?= block('tourism-packages', 'hero.subtitle') ?></p>
    <div class="tp-hero-btns">
      <a href="#packages" class="btn btn-primary btn-lg"><i class="fas fa-compass"></i> <?= block('tourism-packages', 'hero.cta1') ?></a>
      <a href="#enquiry" class="btn btn-outline-white btn-lg"><i class="fas fa-paper-plane"></i> <?= block('tourism-packages', 'hero.cta2') ?></a>
    </div>
    <nav class="breadcrumb" style="justify-content:center; margin-top:1.5rem;">
      <a href="/" style="color:rgba(255,255,255,.7);">Home</a>
      <span style="color:rgba(255,255,255,.4);">/</span>
      <a href="/services.php" style="color:rgba(255,255,255,.7);">Services</a>
      <span style="color:rgba(255,255,255,.4);">/</span>
      <span style="color:#fff;"><?= block('tourism-packages', 'hero.breadcrumb') ?></span>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section bg-offwhite" style="padding-top:4rem;padding-bottom:3rem;">
  <div class="container" style="max-width:780px;text-align:center;">
    <div class="section-label animate-on-scroll"><?= block('tourism-packages', 'intro.eyebrow') ?></div>
    <h2 class="animate-on-scroll" style="margin-bottom:1.25rem;"><?= block('tourism-packages', 'intro.heading') ?></h2>
    <p class="animate-on-scroll" style="color:var(--grey-text);line-height:1.9;font-size:1.05rem;"><?= block('tourism-packages', 'intro.text') ?></p>
    <div class="tp-stats animate-on-scroll delay-2">
      <div class="tp-stat"><span class="tp-stat-num"><?= block('tourism-packages', 'stat.1.value') ?></span><span class="tp-stat-label"><?= block('tourism-packages', 'stat.1.label') ?></span></div>
      <div class="tp-stat"><span class="tp-stat-num"><?= block('tourism-packages', 'stat.2.value') ?></span><span class="tp-stat-label"><?= block('tourism-packages', 'stat.2.label') ?></span></div>
      <div class="tp-stat"><span class="tp-stat-num"><?= block('tourism-packages', 'stat.3.value') ?></span><span class="tp-stat-label"><?= block('tourism-packages', 'stat.3.label') ?></span></div>
      <div class="tp-stat"><span class="tp-stat-num"><?= block('tourism-packages', 'stat.4.value') ?></span><span class="tp-stat-label"><?= block('tourism-packages', 'stat.4.label') ?></span></div>
    </div>
  </div>
</section>

<!-- Featured Packages -->
<section id="packages" class="section" style="background:#fff;">
  <div class="container">
    <div style="text-align:center;margin-bottom:3rem;">
      <div class="section-label animate-on-scroll"><?= block('tourism-packages', 'packages.eyebrow') ?></div>
      <h2 class="animate-on-scroll"><?= block('tourism-packages', 'packages.heading') ?></h2>
    </div>
    <div class="tp-packages-grid">

      <!-- Historic Ghana -->
      <div class="tp-pkg-card animate-on-scroll">
        <div class="tp-pkg-img-wrap">
          <img src="<?= block('tourism-packages', 'pkg.1.image') ?>" alt="Cape Coast Castle" class="tp-pkg-img">
          <div class="tp-pkg-badge"><i class="fas fa-landmark"></i> <?= block('tourism-packages', 'pkg.1.badge') ?></div>
        </div>
        <div class="tp-pkg-body">
          <h3><?= block('tourism-packages', 'pkg.1.title') ?></h3>
          <p><?= block('tourism-packages', 'pkg.1.text') ?></p>
          <ul class="tp-pkg-includes">
            <?php for ($pi = 1; $pi <= 5; $pi++): if (!block_has('tourism-packages', "pkg.1.item.$pi")) continue; ?>
            <li><i class="fas fa-check-circle"></i> <?= block('tourism-packages', "pkg.1.item.$pi") ?></li>
            <?php endfor; ?>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> <?= block('tourism-packages', 'pkg.1.button') ?></a>
        </div>
      </div>

      <!-- Nature & Adventure -->
      <div class="tp-pkg-card animate-on-scroll delay-1">
        <div class="tp-pkg-img-wrap">
          <img src="<?= block('tourism-packages', 'pkg.2.image') ?>" onerror="this.src='/assets/images/tourism/afadjato.jpg'" alt="Wli Waterfalls" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:var(--teal);"><i class="fas fa-hiking"></i> <?= block('tourism-packages', 'pkg.2.badge') ?></div>
        </div>
        <div class="tp-pkg-body">
          <h3><?= block('tourism-packages', 'pkg.2.title') ?></h3>
          <p><?= block('tourism-packages', 'pkg.2.text') ?></p>
          <ul class="tp-pkg-includes">
            <?php for ($pi = 1; $pi <= 5; $pi++): if (!block_has('tourism-packages', "pkg.2.item.$pi")) continue; ?>
            <li><i class="fas fa-check-circle"></i> <?= block('tourism-packages', "pkg.2.item.$pi") ?></li>
            <?php endfor; ?>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> <?= block('tourism-packages', 'pkg.2.button') ?></a>
        </div>
      </div>

      <!-- Cultural -->
      <div class="tp-pkg-card animate-on-scroll delay-2">
        <div class="tp-pkg-img-wrap">
          <img src="<?= block('tourism-packages', 'pkg.3.image') ?>" onerror="this.src='/assets/images/tourism/museum.jpg'" alt="Cultural Tour" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:#8B4513;"><i class="fas fa-masks-theater"></i> <?= block('tourism-packages', 'pkg.3.badge') ?></div>
        </div>
        <div class="tp-pkg-body">
          <h3><?= block('tourism-packages', 'pkg.3.title') ?></h3>
          <p><?= block('tourism-packages', 'pkg.3.text') ?></p>
          <ul class="tp-pkg-includes">
            <?php for ($pi = 1; $pi <= 5; $pi++): if (!block_has('tourism-packages', "pkg.3.item.$pi")) continue; ?>
            <li><i class="fas fa-check-circle"></i> <?= block('tourism-packages', "pkg.3.item.$pi") ?></li>
            <?php endfor; ?>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> <?= block('tourism-packages', 'pkg.3.button') ?></a>
        </div>
      </div>

      <!-- Beach Getaway -->
      <div class="tp-pkg-card animate-on-scroll delay-3">
        <div class="tp-pkg-img-wrap">
          <img src="<?= block('tourism-packages', 'pkg.4.image') ?>" alt="Kokrobite Beach" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:#1a7fc1;"><i class="fas fa-umbrella-beach"></i> <?= block('tourism-packages', 'pkg.4.badge') ?></div>
        </div>
        <div class="tp-pkg-body">
          <h3><?= block('tourism-packages', 'pkg.4.title') ?></h3>
          <p><?= block('tourism-packages', 'pkg.4.text') ?></p>
          <ul class="tp-pkg-includes">
            <?php for ($pi = 1; $pi <= 5; $pi++): if (!block_has('tourism-packages', "pkg.4.item.$pi")) continue; ?>
            <li><i class="fas fa-check-circle"></i> <?= block('tourism-packages', "pkg.4.item.$pi") ?></li>
            <?php endfor; ?>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> <?= block('tourism-packages', 'pkg.4.button') ?></a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Tourist Destinations Gallery -->
<section class="section bg-offwhite">
  <div class="container">
    <div style="text-align:center;margin-bottom:3rem;">
      <div class="section-label animate-on-scroll"><?= block('tourism-packages', 'dest.eyebrow') ?></div>
      <h2 class="animate-on-scroll"><?= block('tourism-packages', 'dest.heading') ?></h2>
      <p class="animate-on-scroll" style="color:var(--grey-text);max-width:580px;margin:0 auto;"><?= block('tourism-packages', 'dest.subtitle') ?></p>
    </div>

    <?= block('tourism-packages', 'dest.gallery') ?>

  </div>
</section>

<!-- Enquiry + Contact CTA -->
<section id="enquiry" class="section" style="background:#fff;">
  <div class="container">
    <div class="tp-enquiry-wrap">
      <div class="tp-enquiry-form animate-on-scroll">
        <div class="section-label"><?= block('tourism-packages', 'form.eyebrow') ?></div>
        <h2><?= block('tourism-packages', 'form.heading') ?></h2>
        <p style="color:var(--grey-text);margin-bottom:2rem;"><?= block('tourism-packages', 'form.text') ?></p>
        <form action="/contact.php" method="POST">
          <input type="hidden" name="subject" value="<?= block('tourism-packages', 'form.subject') ?>">
          <div class="form-group">
            <label for="qe_name">Full Name <span class="req">*</span></label>
            <input type="text" id="qe_name" name="name" class="form-control" placeholder="Your full name" required>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
              <label for="qe_phone">Phone / WhatsApp</label>
              <input type="tel" id="qe_phone" name="phone" class="form-control" placeholder="+233...">
            </div>
            <div class="form-group">
              <label for="qe_email">Email Address <span class="req">*</span></label>
              <input type="email" id="qe_email" name="email" class="form-control" placeholder="your@email.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="qe_package">Preferred Package</label>
            <select id="qe_package" name="package" class="form-control">
              <option value="">-- Select a Package --</option>
              <option value="historic">Historic Ghana Tour</option>
              <option value="nature">Nature &amp; Adventure Package</option>
              <option value="cultural">Cultural Experience Tour</option>
              <option value="beach">Beach Getaway Package</option>
              <option value="custom">Custom / Multiple Packages</option>
            </select>
          </div>
          <div class="form-group">
            <label for="qe_msg">Sites of Interest / Special Requests <span class="req">*</span></label>
            <textarea id="qe_msg" name="message" class="form-control" rows="4" required>I am interested in a Tourism Package. Details: </textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;font-size:1rem;">
            <i class="fas fa-paper-plane"></i> Send Tour Request
          </button>
        </form>
      </div>
      <div class="tp-enquiry-sidebar animate-on-scroll delay-2">
        <div class="tp-contact-card">
          <div class="section-label" style="color:rgba(255,255,255,.6);">Direct Contact</div>
          <h3 style="color:#fff;margin-bottom:1.5rem;">Reach Us Directly</h3>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fas fa-phone"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">Call / WhatsApp</div>
              <a href="tel:+233244135696" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">+233 244 135 696</a>
            </div>
          </div>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fas fa-phone"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">UK Line</div>
              <a href="tel:+447435221725" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">+44 743 522 1725</a>
            </div>
          </div>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fab fa-whatsapp"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">WhatsApp</div>
              <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" target="_blank" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">Chat With Us</a>
            </div>
          </div>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" target="_blank" class="btn" style="background:#25D366;color:#fff;width:100%;margin-top:1.5rem;gap:.5rem;">
            <i class="fab fa-whatsapp"></i> Start WhatsApp Chat
          </a>
        </div>
        <div class="tp-why-us animate-on-scroll delay-3">
          <h4><i class="fas fa-star" style="color:var(--gold,#f59e0b);margin-right:.5rem;"></i> Why Book With Us?</h4>
          <ul>
            <li><i class="fas fa-check"></i> Licensed &amp; experienced tour operators</li>
            <li><i class="fas fa-check"></i> Fully customisable itineraries</li>
            <li><i class="fas fa-check"></i> Accommodation &amp; transport included</li>
            <li><i class="fas fa-check"></i> Local knowledgeable guides</li>
            <li><i class="fas fa-check"></i> Competitive &amp; transparent pricing</li>
            <li><i class="fas fa-check"></i> 24/7 support during your trip</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* ---- Tourism Page Styles ---- */

/* Hero */
.tp-hero {
  position: relative;
  min-height: 520px;
  background: url('/assets/images/tourism/cape-coast-castle.jpg') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.tp-hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(15,42,67,.82) 0%, rgba(44,177,188,.55) 100%);
}
.tp-hero-content {
  position: relative;
  z-index: 2;
  color: #fff;
  padding: 5rem 1.5rem 3rem;
  max-width: 720px;
}
.tp-hero-content h1 {
  font-size: clamp(2.2rem, 5vw, 3.5rem);
  font-weight: 800;
  margin: .5rem 0 1rem;
  color: #fff;
}
.tp-hero-content p {
  font-size: 1.15rem;
  color: rgba(255,255,255,.85);
  margin-bottom: 1.75rem;
}
.tp-hero-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.btn-outline-white {
  background: transparent;
  border: 2px solid rgba(255,255,255,.7);
  color: #fff;
}
.btn-outline-white:hover { background: rgba(255,255,255,.15); border-color: #fff; }

/* Stats */
.tp-stats {
  display: flex;
  justify-content: center;
  gap: 2.5rem;
  margin-top: 2.5rem;
  flex-wrap: wrap;
}
.tp-stat { text-align: center; }
.tp-stat-num { display: block; font-size: 2rem; font-weight: 800; font-family: var(--font-head); color: var(--navy); }
.tp-stat-label { font-size: .8rem; text-transform: uppercase; letter-spacing: .08em; color: var(--grey-text); }

/* Package Cards */
.tp-packages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
  gap: 1.75rem;
}
.tp-pkg-card {
  background: #fff;
  border-radius: var(--radius-lg);
  box-shadow: 0 4px 24px rgba(0,0,0,.09);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: transform .25s ease, box-shadow .25s ease;
}
.tp-pkg-card:hover { transform: translateY(-6px); box-shadow: 0 12px 40px rgba(0,0,0,.14); }
.tp-pkg-img-wrap { position: relative; height: 220px; overflow: hidden; }
.tp-pkg-img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.tp-pkg-card:hover .tp-pkg-img { transform: scale(1.06); }
.tp-pkg-badge {
  position: absolute;
  top: 1rem; left: 1rem;
  background: var(--navy);
  color: #fff;
  padding: .3rem .75rem;
  border-radius: 2rem;
  font-size: .75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
  display: flex;
  align-items: center;
  gap: .4rem;
}
.tp-pkg-body {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.tp-pkg-body h3 { font-size: 1.2rem; margin-bottom: .6rem; font-family: var(--font-head); }
.tp-pkg-body p { color: var(--grey-text); font-size: .9rem; line-height: 1.7; margin-bottom: 1.2rem; }
.tp-pkg-includes { list-style: none; padding: 0; margin: 0 0 1.5rem; display: flex; flex-direction: column; gap: .4rem; }
.tp-pkg-includes li { font-size: .85rem; color: var(--grey-text); display: flex; align-items: center; gap: .5rem; }
.tp-pkg-includes li i { color: var(--teal); flex-shrink: 0; }

/* Regions */
.tp-region { margin-bottom: 3.5rem; }
.tp-region-header {
  display: flex;
  align-items: center;
  gap: .75rem;
  margin-bottom: 1.5rem;
  padding-bottom: .75rem;
  border-bottom: 2px solid var(--teal);
}
.tp-region-header i { color: var(--teal); font-size: 1.1rem; }
.tp-region-header h3 { font-size: 1.35rem; font-family: var(--font-head); font-weight: 700; color: var(--navy); margin: 0; }
.tp-destination-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.25rem;
}
.tp-dest-card {
  background: #fff;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0,0,0,.07);
  transition: transform .25s ease, box-shadow .25s ease;
}
.tp-dest-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,.12); }
.tp-dest-img-wrap { height: 190px; overflow: hidden; }
.tp-dest-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.tp-dest-card:hover .tp-dest-img-wrap img { transform: scale(1.07); }
.tp-dest-info { padding: 1rem 1.1rem 1.25rem; }
.tp-dest-info h4 { font-size: .95rem; font-weight: 700; font-family: var(--font-head); color: var(--navy); margin-bottom: .4rem; }
.tp-dest-info p { font-size: .82rem; color: var(--grey-text); line-height: 1.6; margin: 0; }

/* Enquiry Section */
.tp-enquiry-wrap {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 2.5rem;
  align-items: start;
}
.tp-enquiry-form { }
.tp-enquiry-form h2 { margin-bottom: .5rem; }
.tp-contact-card {
  background: linear-gradient(135deg, var(--navy) 0%, #1a3d5c 100%);
  border-radius: var(--radius-lg);
  padding: 2rem;
  margin-bottom: 1.5rem;
}
.tp-contact-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: .9rem 0;
  border-bottom: 1px solid rgba(255,255,255,.1);
}
.tp-contact-item:first-of-type { padding-top: 0; }
.tp-contact-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(44,177,188,.25);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--teal);
  font-size: 1rem;
  flex-shrink: 0;
}
.tp-why-us {
  background: var(--off-white, #f8fafb);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  border: 1px solid #e4eaf0;
}
.tp-why-us h4 { font-family: var(--font-head); font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: var(--navy); }
.tp-why-us ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .6rem; }
.tp-why-us ul li { font-size: .875rem; color: var(--grey-text); display: flex; align-items: center; gap: .55rem; }
.tp-why-us ul li i { color: var(--teal); flex-shrink: 0; }

@media (max-width: 900px) {
  .tp-enquiry-wrap { grid-template-columns: 1fr; }
  .tp-enquiry-sidebar { order: -1; }
}
@media (max-width: 600px) {
  .tp-hero { min-height: 420px; }
  .tp-stats { gap: 1.25rem; }
  .tp-stat-num { font-size: 1.5rem; }
}
</style>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
