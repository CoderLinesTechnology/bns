<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('services');
$page_title = $page_data['title'] ?? 'Our Services';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('services', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('services', 'hero.eyebrow') ?></div>
    <h1><?= block('services', 'hero.title') ?></h1>
    <p><?= block('services', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('services', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-3" style="gap:1.5rem;">
      <?php
      // Icon and destination are structural; the title and description are editable
      // through Admin → Pages → Services.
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
      ];
      $services = [];
      foreach ($service_meta as $mi => [$icon, $link]) {
          $n = $mi + 1;
          $services[] = [$icon, block('services', "card.$n.name"), $link, block('services', "card.$n.desc")];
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
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
