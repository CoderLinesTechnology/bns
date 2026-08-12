<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_title = 'Buy a Car';
$meta_desc  = 'Order any car of your choice through BNS Consultancy. We source, import, and deliver vehicles across Ghana. Submit your order request today.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<style>
/* ── Buy a Car Page ─────────────────────────────────────── */
.buycar-hero {
  position: relative;
  min-height: 74vh;
  display: flex;
  align-items: flex-end;
  overflow: hidden;
  background: linear-gradient(145deg, #071828 0%, #0d2d4a 60%, #0a1e35 100%);
}
.buycar-hero-bg {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 70% 50%, rgba(0,206,209,.09) 0%, transparent 70%),
    radial-gradient(ellipse 40% 40% at 10% 80%, rgba(240,165,0,.07) 0%, transparent 60%);
}
.buycar-hero-car {
  position: absolute;
  right: -30px;
  bottom: 0;
  width: 55%;
  max-width: 720px;
  opacity: .22;
  filter: blur(1px) grayscale(20%);
  pointer-events: none;
}
@media (max-width: 768px) { .buycar-hero-car { display: none; } }
.buycar-hero-content {
  position: relative;
  z-index: 2;
  padding: 5rem 0 5rem;
}
.buycar-badge {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: rgba(0,206,209,.12);
  border: 1px solid rgba(0,206,209,.3);
  border-radius: 50px;
  padding: .4rem 1.1rem;
  color: var(--teal);
  font-size: .78rem;
  text-transform: uppercase;
  letter-spacing: .12em;
  margin-bottom: 1.4rem;
}
.buycar-hero h1 {
  font-family: var(--font-head);
  font-size: clamp(2.5rem, 5.5vw, 4rem);
  font-weight: 800;
  color: #fff;
  line-height: 1.1;
  margin-bottom: 1.2rem;
}
.buycar-hero h1 span { color: var(--teal); }
.buycar-hero p {
  color: rgba(255,255,255,.68);
  font-size: 1.05rem;
  max-width: 540px;
  line-height: 1.75;
  margin-bottom: 2rem;
}
.buycar-hero-stats {
  display: flex;
  gap: 2.5rem;
  margin-top: 2.5rem;
  padding-top: 2.5rem;
  border-top: 1px solid rgba(255,255,255,.1);
}
.bc-stat-num {
  display: block;
  font-family: var(--font-head);
  font-size: 2rem;
  font-weight: 800;
  color: var(--teal);
}
.bc-stat-label {
  font-size: .78rem;
  color: rgba(255,255,255,.5);
  text-transform: uppercase;
  letter-spacing: .1em;
}

/* ── How It Works ──────────────────────────────────────── */
.hiw-section { padding: 5.5rem 0; background: var(--off-white); }
.hiw-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;
  margin-top: 3rem;
}
@media (max-width: 900px) { .hiw-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 480px) { .hiw-grid { grid-template-columns: 1fr; } }
.hiw-card {
  background: #fff;
  border-radius: 18px;
  padding: 2rem 1.5rem;
  text-align: center;
  box-shadow: var(--shadow-sm);
  position: relative;
  overflow: hidden;
}
.hiw-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--teal), #0a7fa8);
}
.hiw-num {
  font-family: var(--font-head);
  font-size: 3rem;
  font-weight: 800;
  color: rgba(0,206,209,.12);
  line-height: 1;
  margin-bottom: .5rem;
}
.hiw-icon {
  width: 54px; height: 54px;
  background: rgba(0,206,209,.1);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1rem;
  font-size: 1.3rem;
  color: var(--teal);
}
.hiw-card h4 {
  font-family: var(--font-head);
  font-weight: 700;
  font-size: 1rem;
  color: var(--navy);
  margin-bottom: .4rem;
}
.hiw-card p { font-size: .85rem; color: var(--grey-text); line-height: 1.6; margin: 0; }

/* ── Brands we source ─────────────────────────────────── */
.brands-section { padding: 4rem 0; background: #fff; }
.brands-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 1rem;
  margin-top: 2.5rem;
}
@media (max-width: 900px) { .brands-grid { grid-template-columns: repeat(3,1fr); } }
@media (max-width: 480px) { .brands-grid { grid-template-columns: repeat(2,1fr); } }
.brand-pill {
  border: 1.5px solid var(--grey-light);
  border-radius: 12px;
  padding: .9rem .75rem;
  text-align: center;
  font-size: .82rem;
  font-weight: 600;
  color: var(--navy);
  transition: all .25s;
  cursor: default;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: .4rem;
}
.brand-pill i { font-size: 1.3rem; color: var(--teal); }
.brand-pill:hover {
  border-color: var(--teal);
  background: rgba(0,206,209,.04);
  transform: translateY(-3px);
  box-shadow: var(--shadow-sm);
}

/* ── Order Form Section ───────────────────────────────── */
.order-section { padding: 6rem 0; background: var(--off-white); }
.order-grid {
  display: grid;
  grid-template-columns: 1fr 480px;
  gap: 4rem;
  align-items: start;
}
@media (max-width: 1000px) { .order-grid { grid-template-columns: 1fr; } }
.order-info-label { font-size: .78rem; color: var(--grey-text); text-transform: uppercase; letter-spacing: .1em; margin-bottom: .4rem; }
.order-perks { display: flex; flex-direction: column; gap: 1rem; margin: 2rem 0; }
.order-perk {
  display: flex; gap: 1rem; align-items: flex-start;
  background: #fff;
  border-radius: 14px;
  padding: 1.1rem 1.25rem;
  box-shadow: var(--shadow-sm);
}
.order-perk-icon {
  width: 42px; height: 42px; flex-shrink: 0;
  background: rgba(0,206,209,.1);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  color: var(--teal); font-size: 1rem;
}
.order-perk strong { display: block; font-weight: 700; color: var(--navy); margin-bottom: .2rem; font-size: .92rem; }
.order-perk p { margin: 0; font-size: .83rem; color: var(--grey-text); line-height: 1.5; }

/* ── Order Form Card ─────────────────────────────────── */
.order-card {
  background: #fff;
  border-radius: 22px;
  box-shadow: 0 8px 48px rgba(0,0,0,.1);
  overflow: hidden;
  position: sticky;
  top: 100px;
}
.order-card-head {
  background: linear-gradient(135deg, var(--navy), #0d3060);
  padding: 1.75rem 2rem;
  color: #fff;
}
.order-card-head h3 {
  font-family: var(--font-head);
  font-size: 1.25rem;
  font-weight: 700;
  margin: 0 0 .3rem;
  display: flex; align-items: center; gap: .6rem;
}
.order-card-head h3 i { color: var(--teal); }
.order-card-head p { margin: 0; font-size: .83rem; color: rgba(255,255,255,.55); }
.order-card-body { padding: 1.75rem 2rem; }
.order-card-body .form-group { margin-bottom: 1.1rem; }
.order-card-body label {
  display: block;
  font-size: .82rem;
  font-weight: 600;
  color: var(--navy);
  margin-bottom: .4rem;
}
.order-card-body .form-control {
  width: 100%; box-sizing: border-box;
  border: 1.5px solid var(--grey-light);
  border-radius: 10px;
  padding: .72rem 1rem;
  font-size: .9rem;
  color: var(--navy);
  background: #fafafa;
  transition: border-color .2s;
}
.order-card-body .form-control:focus {
  outline: none;
  border-color: var(--teal);
  background: #fff;
}
.order-card-body select.form-control { cursor: pointer; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
@media (max-width: 480px) { .form-row { grid-template-columns: 1fr; } }
.req { color: var(--teal); }

/* ── Car Showcase Gallery ──────────────────────────────── */
.showcase-section { padding: 5.5rem 0; background: var(--navy); }
.showcase-section .section-label { color: var(--teal); }
.showcase-section h2 { color: #fff; }
.showcase-section > .container > p { color: rgba(255,255,255,.55); max-width:520px; margin:.5rem auto 0; text-align:center; }
.car-showcase-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px,1fr));
  gap: 1.5rem;
  margin-top: 3rem;
}
.car-showcase-card {
  border-radius: 18px;
  overflow: hidden;
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,255,255,.07);
  transition: transform .3s, box-shadow .3s;
  cursor: pointer;
}
.car-showcase-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 48px rgba(0,0,0,.4);
  border-color: rgba(0,206,209,.25);
}
.car-showcase-img {
  position: relative;
  overflow: hidden;
  aspect-ratio: 16/10;
}
.car-showcase-img img {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform .5s ease;
}
.car-showcase-card:hover .car-showcase-img img {
  transform: scale(1.08);
}
.car-type-badge {
  position: absolute;
  top: .75rem; left: .75rem;
  background: rgba(0,206,209,.85);
  color: #fff;
  font-size: .68rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .1em;
  padding: .3rem .75rem;
  border-radius: 50px;
  backdrop-filter: blur(4px);
}
.car-showcase-body {
  padding: 1.1rem 1.25rem 1.25rem;
}
.car-showcase-body h4 {
  font-family: var(--font-head);
  font-weight: 700;
  font-size: 1rem;
  color: #fff;
  margin: 0 0 .25rem;
}
.car-showcase-body p {
  font-size: .8rem;
  color: rgba(255,255,255,.45);
  margin: 0 0 .9rem;
  line-height: 1.5;
}
.car-showcase-cta {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  font-size: .8rem;
  font-weight: 600;
  color: var(--teal);
  text-decoration: none;
  transition: gap .2s;
}
.car-showcase-cta:hover { gap: .7rem; }
.showcase-note {
  text-align: center;
  margin-top: 2.5rem;
  color: rgba(255,255,255,.4);
  font-size: .85rem;
}
.showcase-note a {
  color: var(--teal);
  text-decoration: none;
  font-weight: 600;
}
</style>

<!-- ══ HERO ═════════════════════════════════════════════════ -->
<div class="buycar-hero">
  <div class="buycar-hero-bg"></div>
  <!-- Decorative background car silhouette -->
  <img class="buycar-hero-car" src="/assets/images/cars/chevrolet-equinox.webp" alt="" aria-hidden="true">
  <div class="container buycar-hero-content">
    <div class="buycar-badge"><i class="fas fa-car"></i> Car Sourcing Service</div>
    <h1>Order <span>Any Car</span><br>At All</h1>
    <p>No matter the make, model, year, or specification—if the vehicle exists, we can source, import, clear, and deliver it directly to you in Ghana. Brand new, foreign-used, or local.</p>
    <div style="display:flex;gap:1rem;flex-wrap:wrap;">
      <a href="#order-form" class="btn btn-primary btn-lg">
        <i class="fas fa-clipboard-list"></i> Place Your Order
      </a>
      <a href="https://wa.me/447468628147" class="btn btn-outline-light btn-lg" target="_blank">
        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
      </a>
    </div>
    <div class="buycar-hero-stats">
      <div><span class="bc-stat-num">Any</span><span class="bc-stat-label">Make &amp; Model</span></div>
      <div><span class="bc-stat-num">New</span><span class="bc-stat-label">or Used Cars</span></div>
      <div><span class="bc-stat-num">GH</span><span class="bc-stat-label">Delivered in Ghana</span></div>
    </div>
    <nav class="breadcrumb" style="margin-top:2rem;">
      <a href="/">Home</a><span>/</span>
      <a href="/services.php">Services</a><span>/</span>
      <span>Buy a Car</span>
    </nav>
  </div>
</div>

<!-- ══ HOW IT WORKS ══════════════════════════════════════════ -->
<section class="hiw-section">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">Simple Process</div>
      <h2>How It Works</h2>
      <p style="color:var(--grey-text);max-width:500px;margin:.5rem auto 0;line-height:1.7;">
        From your order to your driveway — we handle everything in between.
      </p>
    </div>
    <div class="hiw-grid">
      <div class="hiw-card animate-on-scroll">
        <div class="hiw-num">01</div>
        <div class="hiw-icon"><i class="fas fa-clipboard-list"></i></div>
        <h4>Submit Your Order</h4>
        <p>Fill in the order form with the car make, model, year, colour, and any special requirements.</p>
      </div>
      <div class="hiw-card animate-on-scroll delay-1">
        <div class="hiw-num">02</div>
        <div class="hiw-icon"><i class="fas fa-search"></i></div>
        <h4>We Source the Car</h4>
        <p>Our team searches local and international markets to find the best match for your specifications and budget.</p>
      </div>
      <div class="hiw-card animate-on-scroll delay-2">
        <div class="hiw-num">03</div>
        <div class="hiw-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <h4>Get a Quote</h4>
        <p>We send you a transparent, all-inclusive quote covering the vehicle price, shipping, and duties — no surprises.</p>
      </div>
      <div class="hiw-card animate-on-scroll delay-3">
        <div class="hiw-num">04</div>
        <div class="hiw-icon"><i class="fas fa-truck"></i></div>
        <h4>Delivery to You</h4>
        <p>Once you confirm and pay, we handle import clearance and deliver the car directly to your location in Ghana.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ BRANDS WE SOURCE ══════════════════════════════════════ -->
<section class="brands-section">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">Brands</div>
      <h2>Any Type of Vehicle, Any Brand</h2>
      <p style="color:var(--grey-text);max-width:600px;margin:.5rem auto 0;">
        From luxury saloons and family SUVs to heavy-duty pickups, commercial vans, hatchbacks, and electric vehicles—we can source absolutely any type of vehicle from any manufacturer globally.
      </p>
    </div>
    <div class="brands-grid">
      <?php
      $brands = [
        ['fas fa-car-side','Toyota'],['fas fa-car-side','Honda'],
        ['fas fa-car-side','Hyundai'],['fas fa-car-side','Mercedes'],
        ['fas fa-car-side','BMW'],['fas fa-car-side','Ford'],
        ['fas fa-car-side','Chevrolet'],['fas fa-car-side','Nissan'],
        ['fas fa-car-side','Lexus'],['fas fa-car-side','Kia'],
        ['fas fa-car-side','Volkswagen'],['fas fa-car-side','Other…'],
      ];
      foreach($brands as [$ic,$name]):
      ?>
      <div class="brand-pill animate-on-scroll">
        <i class="<?= $ic ?>"></i>
        <?= htmlspecialchars($name) ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ CAR SHOWCASE GALLERY ══════════════════════════════════ -->
<section class="showcase-section">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">Available Types</div>
      <h2>Any Type of Car Sourced</h2>
      <p>Saloons, hatchbacks, compact crossovers, full-size SUVs, pickups, electric cars, or commercial vans—we cover every category.</p>
    </div>
    <div class="car-showcase-grid">
      <?php
      $showcase_cars = [
        ['bmw-5-series.jpg',        'BMW 5 Series',         'Executive Saloon', 'Comfort, performance and prestige in one elegant package.'],
        ['toyota-land-cruiser.jpg', 'Toyota Land Cruiser',  'Full-Size SUV',    'The ultimate off-road SUV with legendary reliability.'],
        ['mercedes-gle.jpg',        'Mercedes GLE',         'Luxury SUV',       'Unmatched refinement and cutting-edge tech for every journey.'],
        ['lexus-lx.jpg',            'Lexus LX',             'Premium SUV',      'Top-tier luxury with exceptional off-road capability.'],
        ['hyundai-tucson.jpg',      'Hyundai Tucson',       'Compact SUV',      'Stylish, fuel-efficient and perfect for city and highway.'],
        ['nissan-pathfinder.jpg',   'Nissan Pathfinder',    'Family SUV',       'Spacious 7-seater built for family adventures.'],
        ['chevrolet-cruze.jpg',     'Chevrolet Cruze',      'Compact Saloon',   'Sleek styling with a smooth, economical drive.'],
        ['honda-crv.jpg',           'Honda CR-V',           'Crossover SUV',    'Dependable, roomy and backed by Honda reliability.'],
        ['chevrolet-equinox.webp',  'Chevrolet Equinox',    'Mid-Size SUV',     'Versatile everyday SUV with modern comfort features.'],
        ['hyundai-accent.avif',     'Hyundai Accent',       'Economy Saloon',   'Budget-friendly, fuel-efficient and easy to maintain.'],
      ];
      foreach($showcase_cars as [$img, $name, $type, $desc]):
      ?>
      <div class="car-showcase-card animate-on-scroll">
        <div class="car-showcase-img">
          <img src="/assets/images/cars/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
          <span class="car-type-badge"><?= htmlspecialchars($type) ?></span>
        </div>
        <div class="car-showcase-body">
          <h4><?= htmlspecialchars($name) ?></h4>
          <p><?= htmlspecialchars($desc) ?></p>
          <a href="#order-form" class="car-showcase-cta">
            Order This Type <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="showcase-note">
      Don't see what you need? <a href="#order-form">Submit a custom order</a> and we'll source it for you.
    </p>
  </div>
</section>

<!-- ══ ORDER FORM + INFO ══════════════════════════════════════ -->
<section class="order-section" id="order-form">
  <div class="container">
    <div class="order-grid">

      <!-- Left info -->
      <div class="animate-on-scroll">
        <div class="section-label">Place Your Order</div>
        <h2 style="margin-bottom:1rem;">Tell Us Exactly<br>What You Want</h2>
        <p style="color:var(--grey-text);line-height:1.8;margin-bottom:.5rem;">
          Whether it's a brand-new saloon, a rugged 4×4, a commercial minibus, or a luxury executive car — we'll find it for you. Fill in as much detail as possible so we can give you the most accurate quote.
        </p>

        <div class="order-perks">
          <div class="order-perk">
            <div class="order-perk-icon"><i class="fas fa-globe"></i></div>
            <div>
              <strong>Local &amp; Import</strong>
              <p>We source from Ghana, Europe, USA, Japan, UAE, and more to find your perfect vehicle at the right price.</p>
            </div>
          </div>
          <div class="order-perk">
            <div class="order-perk-icon"><i class="fas fa-file-contract"></i></div>
            <div>
              <strong>Full Documentation</strong>
              <p>We handle customs, import papers, roadworthy certificates, and registration — all legally sorted.</p>
            </div>
          </div>
          <div class="order-perk">
            <div class="order-perk-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div>
              <strong>Transparent Pricing</strong>
              <p>One all-inclusive quote. No hidden charges added later — what we quote is what you pay.</p>
            </div>
          </div>
          <div class="order-perk">
            <div class="order-perk-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <strong>Nationwide Delivery</strong>
              <p>We deliver to Accra, Takoradi, Kumasi, Cape Coast and other locations across Ghana.</p>
            </div>
          </div>
        </div>

        <div style="background:linear-gradient(135deg,var(--navy),#0d3060);border-radius:16px;padding:1.5rem 1.75rem;color:#fff;display:flex;gap:1rem;align-items:center;">
          <div style="font-size:2rem;color:var(--teal);flex-shrink:0;"><i class="fab fa-whatsapp"></i></div>
          <div>
            <div style="font-weight:700;font-size:.95rem;margin-bottom:.2rem;">Prefer to order via WhatsApp?</div>
            <a href="https://wa.me/447468628147" target="_blank"
               style="color:var(--teal);font-size:.88rem;text-decoration:none;">
              Chat directly on +44 7468 628147 →
            </a>
          </div>
        </div>
      </div>

      <!-- Right: order form -->
      <div class="animate-on-scroll delay-2">
        <div class="order-card">
          <div class="order-card-head">
            <h3><i class="fas fa-car"></i> Car Order Form</h3>
            <p>We'll respond with a quote within 24 hours</p>
          </div>
          <div class="order-card-body">
            <form action="/contact.php" method="POST">
              <input type="hidden" name="subject" value="Car Purchase Order">

              <div class="form-row">
                <div class="form-group">
                  <label for="co_name">Full Name <span class="req">*</span></label>
                  <input type="text" id="co_name" name="name" class="form-control" placeholder="Your name" required>
                </div>
                <div class="form-group">
                  <label for="co_phone">Phone / WhatsApp <span class="req">*</span></label>
                  <input type="tel" id="co_phone" name="phone" class="form-control" placeholder="+233..." required>
                </div>
              </div>

              <div class="form-group">
                <label for="co_email">Email Address <span class="req">*</span></label>
                <input type="email" id="co_email" name="email" class="form-control" placeholder="your@email.com" required>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="co_make">Car Make <span class="req">*</span></label>
                  <input type="text" id="co_make" name="car_make" class="form-control" placeholder="e.g. Toyota" required>
                </div>
                <div class="form-group">
                  <label for="co_model">Model <span class="req">*</span></label>
                  <input type="text" id="co_model" name="car_model" class="form-control" placeholder="e.g. Land Cruiser" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="co_year">Year</label>
                  <input type="number" id="co_year" name="car_year" class="form-control" placeholder="e.g. 2022" min="2000" max="2030">
                </div>
                <div class="form-group">
                  <label for="co_color">Preferred Colour</label>
                  <input type="text" id="co_color" name="car_colour" class="form-control" placeholder="e.g. Black">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="co_condition">Condition</label>
                  <select id="co_condition" name="car_condition" class="form-control">
                    <option value="New">Brand New</option>
                    <option value="Used" selected>Foreign Used</option>
                    <option value="Local">Locally Used</option>
                    <option value="Any">Any / Flexible</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="co_budget">Budget Range (GHS)</label>
                  <select id="co_budget" name="budget" class="form-control">
                    <option value="">— Select range —</option>
                    <option>Under 50,000</option>
                    <option>50,000 – 100,000</option>
                    <option>100,000 – 200,000</option>
                    <option>200,000 – 350,000</option>
                    <option>350,000 – 500,000</option>
                    <option>Above 500,000</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="co_location">Delivery Location</label>
                <input type="text" id="co_location" name="delivery_location" class="form-control" placeholder="e.g. Accra, Takoradi, Kumasi...">
              </div>

              <div class="form-group">
                <label for="co_notes">Additional Notes</label>
                <textarea id="co_notes" name="message" class="form-control" rows="3"
                  placeholder="Any special requirements — transmission type, mileage limit, features, etc."></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-full" style="margin-top:.25rem;">
                <i class="fas fa-paper-plane"></i> Submit Order Request
              </button>

              <p style="text-align:center;font-size:.78rem;color:var(--grey-text);margin-top:.75rem;">
                <i class="fas fa-lock" style="color:var(--teal);"></i> Your details are secure and never shared.
              </p>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
