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

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/services.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">What We Offer</div>
    <h1>Our Services</h1>
    <p>A full range of travel, recruitment, and training solutions for individuals and businesses.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span>Services</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-3" style="gap:1.5rem;">
      <?php
      $services = [
        ['fas fa-passport',      'Visa Assistance',    '/visa.php',              'Expert support for tourist, business, student, and transit visa applications across multiple embassies.'],
        ['fas fa-car',           'Airport Pickup',     '/airport-pickup.php',    'Reliable, on-time airport pickup services in Accra and Takoradi — 24 hours, 7 days.'],
        ['fas fa-car-side',      'Car Rentals',        '/car-rentals.php',       'A range of well-maintained vehicles for any trip — saloon cars, SUVs, minibuses, and more.'],
        ['fas fa-hotel',         'Hotel Reservation',  '/hotel-reservation.php', "Personalized hotel booking — luxury, boutique, budget, and family-friendly options across Ghana and abroad."],
        ['fas fa-umbrella-beach','Tourism Packages',   '/tourism-packages.php',  "Carefully curated packages exploring Ghana's most captivating destinations and landmarks."],
        ['fas fa-id-card',       'Passport Assistance','/passport.php',          'Full support for new passport applications, renewals, and replacements — quick and stress-free.'],
        ['fas fa-briefcase',     'Job Recruitment',    '/job-recruitment.php',   'Connecting qualified Ghanaians with reputable international companies in IT, healthcare, engineering and more.'],
        ['fas fa-box',           'Package Collection', '/package-collection.php','Secure receipt and storage of packages shipped from abroad to Ghana — Accra and Takoradi.'],
        ['fas fa-user-nurse',    'Nurse Recruitment',  '/nurse-recruitment.php', 'Your gateway to a nursing career in the UK — NMC registration, English tests, job placement and visa support.'],
        ['fas fa-bolt',          'Electrical Training','/electrical-training.php','UK Part P compliance training in partnership with Turyhoz Ltd — recognized qualifications for international careers.'],
        ['fas fa-city',          'Dubai Tour',         '/dubai-tour.php',        'Experience the luxury, adventure, and vibrant culture of Dubai with our all-inclusive tour packages.'],
        ['fas fa-globe-asia',    'Business Trips',     '/business-trip.php',     'Expand your business globally with our Dubai &amp; China business trip packages — factory visits, trade connections.'],
      ];
      foreach ($services as $i => [$icon, $name, $link, $desc]):
      ?>
      <div class="card service-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>">
        <div class="service-icon"><i class="<?= $icon ?>"></i></div>
        <h3><?= htmlspecialchars($name) ?></h3>
        <p><?= $desc ?></p>
        <a href="<?= $link ?>" class="service-link">Learn More <i class="fas fa-arrow-right" style="font-size:.75rem;"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
