<?php
defined('BNS_INIT') or die('Direct access not allowed.');
$site_name    = get_setting('site_name',  'BNS Consultancy');
$phone_gh     = get_setting('phone_gh',   '+233 244 135 696');
$phone_uk     = get_setting('phone_uk',   '+44 743 522 1725');
$whatsapp_num = get_setting('whatsapp',   '233246718658');
$facebook_url = get_setting('facebook_url', '#');
$instagram_url= get_setting('instagram_url','#');
$twitter_url  = get_setting('twitter_url',  '#');
$page_title   = $page_title ?? $site_name;
$meta_desc    = $meta_desc  ?? 'BNS Consultancy — Your trusted partner for visa, travel, recruitment and training solutions.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($meta_desc) ?>">
  <title><?= htmlspecialchars($page_title) ?> | <?= htmlspecialchars($site_name) ?></title>
  <link rel="icon" href="/assets/images/logo.png" type="image/png">
  <!-- Perf: resource hints -->
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
  <!-- Preload critical CSS -->
  <link rel="preload" href="/assets/css/style.css" as="style">
  <!-- Font Awesome (display=swap prevents render-block) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></noscript>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="/assets/css/ai-search.css">
  <?php if (isset($extra_css)) echo $extra_css; ?>
  <?php
  // Structured Data (JSON-LD) for SEO / GEO
  $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
  
  $schemas = [];
  
  // 1. LocalBusiness / TravelAgency Schema (Default for all pages)
  $schema_local_business = [
      "@context" => "https://schema.org",
      "@type" => "TravelAgency",
      "name" => $site_name,
      "url" => $base_url . "/",
      "logo" => $base_url . "/assets/images/logo.png",
      "image" => $base_url . "/assets/images/home_hero.jpg",
      "description" => $meta_desc,
      "telephone" => array_filter([$phone_gh, $phone_uk]),
      "email" => get_setting('site_email', 'info@bnsconsultancy.com'),
      "address" => [
          "@type" => "PostalAddress",
          "streetAddress" => get_setting('address', 'Anaji Queen of Peace Inside, Nhyira Hotel, Takoradi, Ghana'),
          "addressLocality" => "Takoradi",
          "addressCountry" => "GH"
      ]
  ];
  
  $facebook = get_setting('facebook_url');
  $instagram = get_setting('instagram_url');
  $twitter = get_setting('twitter_url');
  $socials = [];
  if ($facebook && $facebook !== '#') $socials[] = $facebook;
  if ($instagram && $instagram !== '#') $socials[] = $instagram;
  if ($twitter && $twitter !== '#') $socials[] = $twitter;
  if (!empty($socials)) {
      $schema_local_business["sameAs"] = $socials;
  }
  
  $schemas[] = $schema_local_business;
  
  // 2. FAQPage Schema (Triggered on faq.php when $faqs is loaded)
  if (isset($faqs) && is_array($faqs)) {
      $mainEntity = [];
      // faq.php builds $faqs from editable blocks as [[heading, [[q, a], ...]], ...]
      foreach ($faqs as [$category, $items]) {
          foreach ($items as [$q, $a]) {
              $mainEntity[] = [
                  "@type" => "Question",
                  "name" => $q,
                  "acceptedAnswer" => [
                      "@type" => "Answer",
                      "text" => strip_tags($a)
                  ]
              ];
          }
      }
      $schemas[] = [
          "@context" => "https://schema.org",
          "@type" => "FAQPage",
          "mainEntity" => $mainEntity
      ];
  }
  
  // 3. BlogPosting / Article Schema (Triggered on blog-post.php when $post is loaded)
  if (isset($post) && is_array($post) && basename($_SERVER['PHP_SELF']) === 'blog-post.php') {
      $schemas[] = [
          "@context" => "https://schema.org",
          "@type" => "BlogPosting",
          "headline" => $post['title'],
          "description" => $post['excerpt'] ?? '',
          "image" => $post['featured_img'] ? ($base_url . $post['featured_img']) : ($base_url . "/assets/images/services/blog.jpg"),
          "author" => [
              "@type" => "Organization",
              "name" => $post['author'] ?? $site_name
          ],
          "publisher" => [
              "@type" => "Organization",
              "name" => $site_name,
              "logo" => [
                  "@type" => "ImageObject",
                  "url" => $base_url . "/assets/images/logo.png"
              ]
          ],
          "datePublished" => date('c', strtotime($post['published_at'] ?? $post['created_at'])),
          "dateModified" => date('c', strtotime($post['updated_at'] ?? $post['published_at'] ?? $post['created_at']))
      ];
  }
  
  // 4. Event Schema (Triggered on events.php when $events is loaded)
  if (isset($events) && is_array($events) && basename($_SERVER['PHP_SELF']) === 'events.php') {
      foreach ($events as $ev) {
          $schemas[] = [
              "@context" => "https://schema.org",
              "@type" => "Event",
              "name" => $ev['title'],
              "description" => $ev['description'] ?? '',
              "startDate" => date('c', strtotime($ev['event_date'])),
              "endDate" => !empty($ev['end_date']) ? date('c', strtotime($ev['end_date'])) : date('c', strtotime($ev['event_date']) + 7200), // Default to 2 hours duration
              "eventStatus" => "https://schema.org/EventScheduled",
              "eventAttendanceMode" => "https://schema.org/OfflineEventAttendanceMode",
              "location" => [
                  "@type" => "Place",
                  "name" => $ev['location'] ?? 'BNS Consultancy Office',
                  "address" => [
                      "@type" => "PostalAddress",
                      "streetAddress" => get_setting('address', 'Anaji Queen of Peace Inside, Nhyira Hotel, Takoradi, Ghana'),
                      "addressLocality" => "Takoradi",
                      "addressCountry" => "GH"
                  ]
              ],
              "organizer" => [
                  "@type" => "Organization",
                  "name" => $site_name,
                  "url" => $base_url . "/"
              ]
          ];
      }
  }
  
  // Print each schema tag
  foreach ($schemas as $s) {
      echo "\n  <script type=\"application/ld+json\">\n" . json_encode($s, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n  </script>";
  }
  ?>
</head>
<body class="<?= isset($body_class) ? htmlspecialchars($body_class) : '' ?>">

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="container">
    <div class="navbar-inner">

      <a href="/" class="navbar-logo">
        <img src="/assets/images/logo.png" alt="<?= htmlspecialchars($site_name) ?> Logo" fetchpriority="high" width="48" height="48">
        <div class="navbar-logo-text">
          <span class="brand-name">BNS</span>
          <span class="brand-sub">Consultancy</span>
        </div>
      </a>

      <div class="navbar-nav" id="navMenu">
        <a href="/" class="<?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>">Home</a>
        <a href="/about.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'about.php') ? 'active' : '' ?>">About</a>

        <div class="nav-dropdown">
          <a href="/services.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'services.php') ? 'active' : '' ?>">Services</a>
          <div class="dropdown-menu">
            <div class="dropdown-menu-inner">
              <a href="/visa.php"><span class="dm-icon"><i class="fas fa-passport"></i></span> Visa Assistance</a>
              <a href="/airport-pickup.php"><span class="dm-icon"><i class="fas fa-car"></i></span> Airport Pickup</a>
              <a href="/car-rentals.php"><span class="dm-icon"><i class="fas fa-car-side"></i></span> Car Rentals</a>
              <a href="/hotel-reservation.php"><span class="dm-icon"><i class="fas fa-hotel"></i></span> Hotel Reservation</a>
              <a href="/tourism-packages.php"><span class="dm-icon"><i class="fas fa-umbrella-beach"></i></span> Tourism Packages</a>
              <a href="/passport.php"><span class="dm-icon"><i class="fas fa-id-card"></i></span> Passport Assistance</a>
              <a href="/job-recruitment.php"><span class="dm-icon"><i class="fas fa-briefcase"></i></span> Job Recruitment</a>
              <a href="/package-collection.php"><span class="dm-icon"><i class="fas fa-box"></i></span> Package Collection</a>
              <a href="/nurse-recruitment.php"><span class="dm-icon"><i class="fas fa-user-nurse"></i></span> Nurse Recruitment</a>
              <a href="/electrical-training.php"><span class="dm-icon"><i class="fas fa-bolt"></i></span> Electrical Training</a>
              <a href="/buy-car.php"><span class="dm-icon"><i class="fas fa-car-alt"></i></span> Buy a Car</a>
            </div>
          </div>
        </div>

        <div class="nav-dropdown">
          <a href="#">Packages</a>
          <div class="dropdown-menu">
            <div class="dropdown-menu-inner">
              <a href="/dubai-tour.php"><span class="dm-icon"><i class="fas fa-city"></i></span> Dubai Tour</a>
              <a href="/business-trip.php"><span class="dm-icon"><i class="fas fa-globe-asia"></i></span> Business Trip</a>
            </div>
          </div>
        </div>

        <a href="/contact.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'contact.php') ? 'active' : '' ?>">Contact</a>
      </div>

      <div class="navbar-cta">
        <a href="tel:<?= preg_replace('/\D/','',$phone_gh) ?>" class="btn btn-outline" style="font-size:.82rem;padding:.5rem 1.1rem;">
          <i class="fas fa-phone"></i> <?= htmlspecialchars($phone_gh) ?>
        </a>
        <a href="/contact.php" class="btn btn-primary" style="padding:.55rem 1.25rem;font-size:.88rem;">
          Get Started
        </a>
      </div>

      <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<script defer>
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});
const toggle = document.getElementById('menuToggle');
const menu   = document.getElementById('navMenu');
toggle.addEventListener('click', () => {
  toggle.classList.toggle('open');
  menu.classList.toggle('mobile-open');
});

// Dropdown: click-to-toggle (helps on touch/trackpad & fixes the Services page issue)
document.querySelectorAll('.nav-dropdown > a').forEach(link => {
  link.addEventListener('click', function(e) {
    const parent = this.closest('.nav-dropdown');
    const isOpen = parent.classList.contains('open');
    // Close all others
    document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('open'));
    if (!isOpen) {
      e.preventDefault(); // keep on page while opening
      parent.classList.add('open');
    }
    // If already open: allow natural link navigation
  });
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
  if (!e.target.closest('.nav-dropdown')) {
    document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('open'));
  }
});

// Close dropdown when a dropdown link is clicked (navigate)
document.querySelectorAll('.dropdown-menu a').forEach(a => {
  a.addEventListener('click', () => {
    document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('open'));
  });
});
</script>
