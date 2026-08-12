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
        <i class="fas fa-globe-africa"></i> Ghana's Premier Travel Consultancy
      </div>
      <h1>Your Gateway to <span>Seamless</span> Global Travel &amp; Opportunities</h1>
      <p>From visa applications to luxury hotel bookings, car rentals, job recruitment, and business trips — BNS Consultancy is your all-in-one partner for international success.</p>
      <div class="hero-actions">
        <a href="/services.php" class="btn btn-primary btn-lg">
          <i class="fas fa-compass"></i> Explore Services
        </a>
        <a href="/contact.php" class="btn btn-outline btn-lg">
          <i class="fas fa-headset"></i> Free Consultation
        </a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <div class="stat-val">5<span>+</span></div>
          <div class="stat-label">Years Experience</div>
        </div>
        <div class="hero-stat">
          <div class="stat-val">500<span>+</span></div>
          <div class="stat-label">Happy Clients</div>
        </div>
        <div class="hero-stat">
          <div class="stat-val">12<span>+</span></div>
          <div class="stat-label">Services Offered</div>
        </div>
        <div class="hero-stat">
          <div class="stat-val">2</div>
          <div class="stat-label">Countries Served</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURE STRIP -->
<div class="feature-strip">
  <div class="container">
    <div class="feature-strip-grid">
      <div class="feature-item">
        <div class="feature-item-icon"><i class="fas fa-shield-alt" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title">Trusted &amp; Reliable</div>
          <div class="sub">Verified consultancy services</div>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-item-icon"><i class="fas fa-bolt" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title">Fast Processing</div>
          <div class="sub">Quick visa &amp; travel solutions</div>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-item-icon"><i class="fas fa-globe" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title">Global Reach</div>
          <div class="sub">Ghana, UK &amp; beyond</div>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-item-icon"><i class="fas fa-headset" style="color:var(--teal);font-size:1.6rem;"></i></div>
        <div class="feature-item-text">
          <div class="title">24/7 Support</div>
          <div class="sub">Always here when you need us</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SERVICES SECTION -->
<section class="section bg-offwhite">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">What We Offer</div>
      <h2>Our Core Services</h2>
      <p style="color:var(--grey-text);max-width:560px;margin-top:.5rem;">Comprehensive travel, recruitment, and training solutions tailored for individuals and businesses.</p>
    </div>
    <div class="grid-3" style="gap:1.5rem;">
      <?php
      $services = [
        ['fas fa-passport',    'Visa Assistance',      '/visa.php',             'Expert support for tourist, business, and student visa applications.'],
        ['fas fa-car',         'Airport Pickup',        '/airport-pickup.php',   'Professional and reliable airport pickup services 24/7.'],
        ['fas fa-car-side',    'Car Rentals',           '/car-rentals.php',      'Well-maintained vehicles for any occasion or duration.'],
        ['fas fa-hotel',       'Hotel Reservation',     '/hotel-reservation.php','From budget to luxury, we find your perfect accommodation.'],
        ['fas fa-umbrella-beach','Tourism Packages',    '/tourism-packages.php', "Curated packages exploring Ghana's most beautiful destinations."],
        ['fas fa-id-card',     'Passport Assistance',   '/passport.php',         'New passports, renewals and replacement support made easy.'],
        ['fas fa-briefcase',   'Job Recruitment',       '/job-recruitment.php',  'Connecting skilled Ghanaians with international opportunities.'],
        ['fas fa-box',         'Package Collection',    '/package-collection.php','Safe and secure package receipt and storage in Ghana.'],
        ['fas fa-user-nurse',  'Nurse Recruitment',     '/nurse-recruitment.php', 'Your gateway to a nursing career in the UK.'],
        ['fas fa-bolt',        'Electrical Training',   '/electrical-training.php','UK-recognized Part P electrical training with Turyhoz Ltd.'],
        ['fas fa-city',        'Dubai Tour',            '/dubai-tour.php',        'Experience the luxury and culture of Dubai.'],
        ['fas fa-globe-asia',  'Business Trip',         '/business-trip.php',     'Expand your business globally with our Dubai &amp; China packages.'],
        ['fas fa-car-alt',     'Buy a Car',             '/buy-car.php',           'Order any car — new or used. We source, import and deliver across Ghana.'],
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
    <div class="text-center mt-3">
      <a href="/services.php" class="btn btn-navy">View All Services <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- FEATURED PACKAGES -->
<section class="section bg-white">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">Featured Packages</div>
      <h2>Top Travel Packages</h2>
      <p style="color:var(--grey-text);max-width:500px;margin-top:.5rem;">Explore our most popular curated travel experiences.</p>
    </div>
    <div class="grid-2" style="max-width:900px;margin:0 auto;">
      <div class="package-card animate-on-scroll delay-1">
        <div class="package-badge"><i class="fas fa-trophy" style="font-size:.65rem;"></i> Most Popular</div>
        <div class="package-img">
          <img src="/assets/images/services/dubai-tour.jpg" alt="Dubai Tour" loading="lazy">
        </div>
        <div class="package-body">
          <h3>Dubai Tour Package</h3>
          <p>Experience the glamour and grandeur of Dubai — luxury hotels, desert safaris, shopping, and more in a meticulously planned package.</p>
          <a href="/dubai-tour.php" class="btn btn-primary">Apply Now <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="package-card animate-on-scroll delay-2">
        <div class="package-badge" style="background:var(--navy);color:#fff;"><i class="fas fa-globe-asia" style="font-size:.65rem;"></i> Business</div>
        <div class="package-img">
          <img src="/assets/images/services/business-trip.jpg" alt="China Business Trip" loading="lazy">
        </div>
        <div class="package-body">
          <h3>China Business Trip</h3>
          <p>Connect with world-class factories, discover profitable products, and learn international trade secrets in this transformative business trip to China.</p>
          <a href="/business-trip.php" class="btn btn-primary">Apply Now <i class="fas fa-arrow-right"></i></a>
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
        <div class="section-label" style="color:var(--teal);">New Service</div>
        <h2 style="color:#fff;margin-bottom:1rem;">
          Want to <span style="color:var(--teal);">Buy a Car?</span><br>Order Any Car At All.
        </h2>
        <p style="color:rgba(255,255,255,.65);line-height:1.8;margin-bottom:2rem;">
          Absolutely any make, model, or year—if the vehicle exists, we can source it locally or import it, handle all documentation, and deliver it straight to your door in Ghana.
        </p>
        <div style="display:flex;flex-direction:column;gap:.85rem;margin-bottom:2rem;">
          <?php foreach(['Any car at all — brand new or pre-owned','Sourced globally (USA, Europe, UAE, Japan)','Customs clearance &amp; paperwork fully sorted','Delivered anywhere across Ghana'] as $pt): ?>
          <div style="display:flex;gap:.75rem;align-items:center;">
            <span style="color:var(--teal);font-size:1rem;"><i class="fas fa-check-circle"></i></span>
            <span style="color:rgba(255,255,255,.75);font-size:.93rem;"><?= $pt ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="/buy-car.php" class="btn btn-primary btn-lg">
          <i class="fas fa-car"></i> Order a Car Now
        </a>
      </div>
      <div class="animate-on-scroll delay-2" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <?php
        $cars = [
          ['/assets/images/cars/chevrolet-cruze.jpg','Chevrolet Cruze','Saloon'],
          ['/assets/images/cars/honda-crv.jpg','Honda CR-V','SUV'],
          ['/assets/images/cars/chevrolet-equinox.webp','Chevrolet Equinox','SUV'],
          ['/assets/images/cars/hyundai-accent.avif','Hyundai Accent','Economy'],
        ];
        foreach($cars as [$img,$name,$type]):
        ?>
        <div style="border-radius:14px;overflow:hidden;position:relative;aspect-ratio:4/3;">
          <img src="<?= $img ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy"
               style="width:100%;height:100%;object-fit:cover;transition:transform .4s;"
               onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
          <div style="position:absolute;bottom:0;left:0;right:0;padding:.6rem .75rem;background:linear-gradient(transparent,rgba(0,0,0,.7));">
            <div style="color:#fff;font-size:.75rem;font-weight:700;"><?= htmlspecialchars($name) ?></div>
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
        <div class="section-label" style="color:var(--teal);">Why BNS?</div>
        <h2 style="color:#fff;margin-bottom:1rem;">Why Choose BNS Consultancy?</h2>
        <p style="color:rgba(255,255,255,.7);margin-bottom:2rem;">We're not just a travel agency — we're your strategic partner. With deep expertise, personal attention, and a commitment to your success, we make every journey smooth and memorable.</p>
        <div style="display:flex;flex-direction:column;gap:1rem;">
          <?php
          $whys = [
            ['Expert Guidance',     'Our team has deep knowledge of visa requirements, immigration laws, and travel logistics.'],
            ['End-to-End Support',  "From application to arrival — we handle every detail so you don't have to."],
            ['Personalized Service','Each client gets dedicated attention and a customized solution.'],
            ['Transparent Pricing', 'No hidden fees — honest, upfront pricing on all our services.'],
          ];
          foreach ($whys as [$title, $desc]):
          ?>
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <span style="color:var(--teal);margin-top:2px;flex-shrink:0;font-size:1.1rem;"><i class="fas fa-check-circle"></i></span>
            <div>
              <div style="font-family:var(--font-head);font-weight:700;color:#fff;margin-bottom:.2rem;"><?= htmlspecialchars($title) ?></div>
              <div style="font-size:.875rem;color:rgba(255,255,255,.6);"><?= $desc ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:2rem;">
          <a href="/about.php" class="btn btn-lg" style="background:var(--teal);color:#fff;border-color:var(--teal);">Learn More About Us <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="animate-on-scroll">
        <div style="background:rgba(0,206,209,.08);border:1px solid rgba(0,206,209,.15);border-radius:var(--radius-xl);padding:2.5rem;">
          <div class="grid-2" style="gap:1rem;">
            <?php
            $facts = [
              ['fas fa-globe-africa', 'Ghanaian &amp; UK Based'],
              ['fas fa-clipboard-list','All Visa Types'],
              ['fas fa-bolt',          'Fast Processing'],
              ['fab fa-whatsapp',      'WhatsApp Support'],
              ['fas fa-medal',         'Certified Team'],
              ['fas fa-lock',          'Data Privacy'],
            ];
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
      <div class="section-label">Client Reviews</div>
      <h2>What Our Clients Say</h2>
    </div>
    <div class="grid-3">
      <?php
      $testimonials = [
        ['KA','Kwame Asante',  'Business Traveler', 5, 'BNS Consultancy made my Dubai business trip seamless! From visa to hotel, everything was perfectly arranged. Highly recommend!'],
        ['AA','Abena Agyemang','Nurse Recruit',     5, 'The UK nurse recruitment programme changed my life. BNS guided me through every step — from NMC registration to job offer. Forever grateful.'],
        ['BA','Benjamin Adu',  'Tourist',           5, 'Rented a car and booked a hotel through BNS. The whole process was smooth, transparent, and hassle-free. Great team!'],
      ];
      foreach ($testimonials as $i => [$init, $name, $role, $rating, $text]):
      ?>
      <div class="testimonial-card animate-on-scroll delay-<?= $i+1 ?>">
        <div class="testimonial-stars">
          <?php for($s=0;$s<$rating;$s++) echo '<i class="fas fa-star"></i>'; ?>
        </div>
        <div class="testimonial-text"><?= htmlspecialchars($text) ?></div>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?= $init ?></div>
          <div>
            <div class="testimonial-name"><?= htmlspecialchars($name) ?></div>
            <div class="testimonial-role"><?= htmlspecialchars($role) ?></div>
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
        <div class="section-label">Our Blog</div>
        <h2>Latest News &amp; Updates</h2>
      </div>
      <a href="/blog.php" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);">View All <i class="fas fa-arrow-right"></i></a>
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
          <div class="contact-item-label">Phone (Ghana)</div>
          <div class="contact-item-val"><a href="tel:<?= preg_replace('/\D/','',get_setting('phone_gh')) ?>" style="color:inherit;"><?= htmlspecialchars(get_setting('phone_gh','+233 244 135 696')) ?></a></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div>
          <div class="contact-item-label">Phone (UK)</div>
          <div class="contact-item-val"><a href="tel:<?= preg_replace('/\D/','',get_setting('phone_uk')) ?>" style="color:inherit;"><?= htmlspecialchars(get_setting('phone_uk','+44 743 522 1725')) ?></a></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div>
          <div class="contact-item-label">Office Location</div>
          <div class="contact-item-val"><?= htmlspecialchars(get_setting('address','Anaji, Takoradi, Ghana')) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
