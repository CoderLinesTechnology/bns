<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('electrical-training');
$page_title = $page_data['title'] ?? 'Electrical Training';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('electrical-training', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('electrical-training', 'hero.eyebrow') ?></div>
    <h1><?= block('electrical-training', 'hero.title') ?></h1>
    <p><?= block('electrical-training', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span><?= block('electrical-training', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label"><?= block('electrical-training', 'intro.eyebrow') ?></div>
        <h2><?= block('electrical-training', 'intro.heading') ?></h2>
        <?= block('electrical-training', 'body') ?>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> <?= block('electrical-training', 'cta.primary') ?></a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> <?= block('electrical-training', 'cta.whatsapp') ?></a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-graduation-cap" style="color:var(--teal);"></i> <?= block('electrical-training', 'form.heading') ?></h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="<?= block('electrical-training', 'form.subject') ?>">
            <div class="form-group">
              <label for="qe_name">Full Name <span class="req">*</span></label>
              <input type="text" id="qe_name" name="name" class="form-control" placeholder="Your full name" required>
            </div>
            <div class="form-group">
              <label for="qe_email">Email Address <span class="req">*</span></label>
              <input type="email" id="qe_email" name="email" class="form-control" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
              <label for="qe_phone">Phone / WhatsApp</label>
              <input type="tel" id="qe_phone" name="phone" class="form-control" placeholder="+233...">
            </div>
            <div class="form-group">
              <label for="qe_msg">Background / Experience <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required><?= block('electrical-training', 'form.message') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-full">Send Request <i class="fas fa-arrow-right"></i></button>
          </form>
        </div>
        <div style="margin-top:1.25rem;background:linear-gradient(135deg,var(--navy),var(--navy-mid));border-radius:var(--radius-lg);padding:1.5rem;color:#fff;">
          <div style="font-size:.75rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.1em;margin-bottom:.5rem;">Need Help?</div>
          <a href="tel:+233244135696" style="color:#fff;font-family:var(--font-head);font-size:1.05rem;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:.5rem;"><i class="fas fa-phone" style="color:var(--teal);"></i> +233 244 135 696</a>
          <a href="tel:+447435221725" style="color:rgba(255,255,255,.65);font-size:.9rem;text-decoration:none;margin-top:.4rem;display:flex;align-items:center;gap:.5rem;"><i class="fas fa-phone" style="color:var(--teal);"></i> +44 743 522 1725 (UK)</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
