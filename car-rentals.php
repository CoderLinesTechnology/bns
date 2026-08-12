<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('car-rentals');
$page_title = $page_data['title'] ?? 'Car Rentals';
$meta_desc  = $page_data['meta_desc'] ?? 'Premium car rental services in Accra and Takoradi. Saloon cars, SUVs, minibuses — well-maintained, affordable, and available 24/7.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<style>
/* ── Car Rentals Page Styles ─────────────────────────── */
.car-hero {
  position: relative;
  min-height: 72vh;
  display: flex;
  align-items: flex-end;
  background: url('/assets/images/services/car-rentals.jpg') center/cover no-repeat;
  overflow: hidden;
}
.car-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(160deg, rgba(10,20,40,.65) 0%, rgba(10,30,55,.82) 60%, rgba(10,30,55,.95) 100%);
}
.car-hero-content {
  position: relative;
  z-index: 2;
  padding: 4rem 0 5rem;
}
.car-hero-badge {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: rgba(255,255,255,.1);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255,255,255,.2);
  border-radius: 50px;
  padding: .4rem 1rem;
  color: rgba(255,255,255,.9);
  font-size: .78rem;
  text-transform: uppercase;
  letter-spacing: .12em;
  margin-bottom: 1.25rem;
}
.car-hero-badge i { color: var(--teal); }
.car-hero h1 {
  font-family: var(--font-head);
  font-size: clamp(2.4rem, 5vw, 3.8rem);
  font-weight: 800;
  color: #fff;
  line-height: 1.1;
  margin-bottom: 1.1rem;
}
.car-hero h1 span { color: var(--teal); }
.car-hero p {
  color: rgba(255,255,255,.75);
  font-size: 1.1rem;
  max-width: 560px;
  line-height: 1.7;
  margin-bottom: 2rem;
}
.car-hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
.car-hero-stats {
  display: flex;
  gap: 2.5rem;
  margin-top: 3rem;
  padding-top: 2.5rem;
  border-top: 1px solid rgba(255,255,255,.15);
}
.hero-stat-num {
  font-family: var(--font-head);
  font-size: 2rem;
  font-weight: 800;
  color: var(--teal);
  display: block;
}
.hero-stat-label {
  font-size: .8rem;
  color: rgba(255,255,255,.6);
  text-transform: uppercase;
  letter-spacing: .1em;
}

/* ── Fleet Cards ──────────────────────────────────────── */
.fleet-section { padding: 6rem 0; background: var(--off-white); }
.fleet-section .section-header { text-align: center; margin-bottom: 3.5rem; }
.fleet-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 2rem;
}
.fleet-card {
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0,0,0,.07);
  transition: transform .3s ease, box-shadow .3s ease;
  display: flex;
  flex-direction: column;
}
.fleet-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 40px rgba(0,0,0,.13);
}
.fleet-card-img {
  position: relative;
  overflow: hidden;
  height: 210px;
  background: #eef0f5;
}
.fleet-card-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .5s ease;
}
.fleet-card:hover .fleet-card-img img { transform: scale(1.06); }
.fleet-card-badge {
  position: absolute;
  top: 1rem;
  left: 1rem;
  background: var(--teal);
  color: #fff;
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .1em;
  padding: .3rem .8rem;
  border-radius: 50px;
}
.fleet-card-body { padding: 1.5rem; flex: 1; display: flex; flex-direction: column; }
.fleet-card-name {
  font-family: var(--font-head);
  font-size: 1.3rem;
  font-weight: 700;
  color: var(--navy);
  margin-bottom: .3rem;
}
.fleet-card-type {
  font-size: .82rem;
  color: var(--grey-text);
  text-transform: uppercase;
  letter-spacing: .08em;
  margin-bottom: 1rem;
}
.fleet-card-specs {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.25rem;
}
.fleet-spec {
  display: flex;
  align-items: center;
  gap: .4rem;
  font-size: .83rem;
  color: var(--grey-text);
}
.fleet-spec i { color: var(--teal); font-size: .9rem; }
.fleet-card-footer {
  margin-top: auto;
  padding-top: 1rem;
  border-top: 1px solid var(--grey-light);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.fleet-price {
  font-family: var(--font-head);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--navy);
}
.fleet-price span {
  font-size: .78rem;
  font-weight: 400;
  color: var(--grey-text);
  font-family: var(--font-body);
}
.btn-fleet {
  background: transparent;
  color: var(--teal);
  border: 1.5px solid var(--teal);
  border-radius: 50px;
  padding: .45rem 1.1rem;
  font-size: .82rem;
  font-weight: 600;
  text-decoration: none;
  transition: background .2s, color .2s;
  display: inline-flex;
  align-items: center;
  gap: .4rem;
}
.btn-fleet:hover { background: var(--teal); color: #fff; }

/* ── Info + Form Split ────────────────────────────────── */
.info-form-section { padding: 6rem 0; background: #fff; }
.info-form-grid {
  display: grid;
  grid-template-columns: 1fr 420px;
  gap: 4rem;
  align-items: start;
}
@media (max-width: 960px) {
  .info-form-grid { grid-template-columns: 1fr; }
}

/* ── Steps ────────────────────────────────────────────── */
.steps-list { list-style: none; padding: 0; margin: 2rem 0; }
.step-item {
  display: flex;
  gap: 1.25rem;
  align-items: flex-start;
  margin-bottom: 1.5rem;
}
.step-num {
  flex-shrink: 0;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--teal), #0a7fa8);
  color: #fff;
  font-family: var(--font-head);
  font-weight: 700;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(26,150,175,.35);
}
.step-body strong {
  display: block;
  font-weight: 700;
  color: var(--navy);
  margin-bottom: .25rem;
}
.step-body p { font-size: .9rem; color: var(--grey-text); margin: 0; line-height: 1.6; }

/* ── Benefits ─────────────────────────────────────────── */
.benefits-strip {
  padding: 4.5rem 0;
  background: linear-gradient(135deg, var(--navy) 0%, #0d3060 100%);
}
.benefits-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 2rem;
}
@media (max-width: 768px) {
  .benefits-grid { grid-template-columns: repeat(2, 1fr); }
}
.benefit-item {
  text-align: center;
  padding: 1.5rem 1rem;
}
.benefit-icon {
  width: 60px;
  height: 60px;
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.15);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem;
  font-size: 1.4rem;
  color: var(--teal);
}
.benefit-item h4 {
  font-family: var(--font-head);
  font-weight: 700;
  color: #fff;
  font-size: 1rem;
  margin-bottom: .4rem;
}
.benefit-item p {
  font-size: .83rem;
  color: rgba(255,255,255,.55);
  margin: 0;
  line-height: 1.5;
}

/* ── Booking Form Card ────────────────────────────────── */
.booking-card {
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 8px 40px rgba(0,0,0,.1);
  overflow: hidden;
  position: sticky;
  top: 100px;
}
.booking-card-header {
  background: linear-gradient(135deg, var(--navy), #0d3060);
  padding: 1.75rem 2rem;
  color: #fff;
}
.booking-card-header h3 {
  font-family: var(--font-head);
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0;
  display: flex;
  align-items: center;
  gap: .6rem;
}
.booking-card-header h3 i { color: var(--teal); }
.booking-card-header p { margin: .4rem 0 0; font-size: .85rem; color: rgba(255,255,255,.6); }
.booking-card-body { padding: 1.75rem 2rem; }
.booking-card-body .form-group { margin-bottom: 1.1rem; }
.booking-card-body label {
  font-size: .82rem;
  font-weight: 600;
  color: var(--navy);
  display: block;
  margin-bottom: .4rem;
}
.booking-card-body .form-control {
  width: 100%;
  border: 1.5px solid var(--grey-light);
  border-radius: 10px;
  padding: .7rem 1rem;
  font-size: .9rem;
  color: var(--navy);
  transition: border-color .2s;
  background: #fafafa;
  box-sizing: border-box;
}
.booking-card-body .form-control:focus {
  outline: none;
  border-color: var(--teal);
  background: #fff;
}
.booking-card-body select.form-control { cursor: pointer; }
.booking-card-footer {
  padding: 1.25rem 2rem 2rem;
  background: #f8f9fb;
  border-top: 1px solid var(--grey-light);
}
.contact-mini {
  display: flex;
  align-items: center;
  gap: .75rem;
  margin-top: 1rem;
}
.contact-mini-icon {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: var(--teal);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: .9rem;
  flex-shrink: 0;
}
.contact-mini-text a {
  display: block;
  color: var(--navy);
  font-weight: 700;
  font-size: .9rem;
  text-decoration: none;
}
.contact-mini-text a:hover { color: var(--teal); }
.contact-mini-text span { font-size: .78rem; color: var(--grey-text); }
</style>

<!-- ══ HERO ═══════════════════════════════════════════════ -->
<div class="car-hero">
  <div class="container car-hero-content">
    <div class="car-hero-badge">
      <i class="fas fa-car"></i> <?= block('car-rentals', 'hero.badge') ?>
    </div>
    <h1><?= block('car-rentals', 'hero.title') ?></h1>
    <p><?= block('car-rentals', 'hero.subtitle') ?></p>
    <div class="car-hero-actions">
      <a href="#book-car" class="btn btn-primary btn-lg">
        <i class="fas fa-calendar-check"></i> <?= block('car-rentals', 'hero.cta1') ?>
      </a>
      <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-outline-light btn-lg" target="_blank">
        <i class="fab fa-whatsapp"></i> <?= block('car-rentals', 'hero.cta2') ?>
      </a>
    </div>
    <div class="car-hero-stats">
      <div>
        <span class="hero-stat-num"><?= block('car-rentals', 'hero.stat.1.value') ?></span>
        <span class="hero-stat-label"><?= block('car-rentals', 'hero.stat.1.label') ?></span>
      </div>
      <div>
        <span class="hero-stat-num"><?= block('car-rentals', 'hero.stat.2.value') ?></span>
        <span class="hero-stat-label"><?= block('car-rentals', 'hero.stat.2.label') ?></span>
      </div>
      <div>
        <span class="hero-stat-num"><?= block('car-rentals', 'hero.stat.3.value') ?></span>
        <span class="hero-stat-label"><?= block('car-rentals', 'hero.stat.3.label') ?></span>
      </div>
    </div>
    <nav class="breadcrumb" style="margin-top:2rem;">
      <a href="/">Home</a><span>/</span>
      <a href="/services.php">Services</a><span>/</span>
      <span><?= block('car-rentals', 'hero.breadcrumb') ?></span>
    </nav>
  </div>
</div>

<!-- ══ FLEET SHOWCASE ══════════════════════════════════════ -->
<section class="fleet-section">
  <div class="container">
    <div class="section-header">
      <div class="section-label"><?= block('car-rentals', 'fleet.eyebrow') ?></div>
      <h2><?= block('car-rentals', 'fleet.heading') ?></h2>
      <p style="color:var(--grey-text);max-width:520px;margin:0 auto;line-height:1.7;">
        <?= block('car-rentals', 'fleet.subtitle') ?>
      </p>
    </div>

    <div class="fleet-grid">
      <!-- Chevrolet Cruze -->
      <div class="fleet-card animate-on-scroll">
        <div class="fleet-card-img">
          <img src="<?= block('car-rentals', 'car.1.image') ?>" alt="Chevrolet Cruze" loading="lazy">
          <span class="fleet-card-badge"><?= block('car-rentals', 'car.1.badge') ?></span>
        </div>
        <div class="fleet-card-body">
          <div class="fleet-card-name"><?= block('car-rentals', 'car.1.name') ?></div>
          <div class="fleet-card-type"><?= block('car-rentals', 'car.1.type') ?></div>
          <div class="fleet-card-specs">
            <div class="fleet-spec"><i class="fas fa-user-friends"></i> 5 Seats</div>
            <div class="fleet-spec"><i class="fas fa-snowflake"></i> AC</div>
            <div class="fleet-spec"><i class="fas fa-gas-pump"></i> Petrol</div>
          </div>
          <div class="fleet-card-footer">
            <div class="fleet-price"><?= block('car-rentals', 'car.1.price') ?> <span>/ for rate</span></div>
            <a href="#book-car" class="btn-fleet"><i class="fas fa-arrow-right"></i> Book Now</a>
          </div>
        </div>
      </div>

      <!-- Honda CRV -->
      <div class="fleet-card animate-on-scroll delay-1">
        <div class="fleet-card-img">
          <img src="<?= block('car-rentals', 'car.2.image') ?>" alt="Honda CRV" loading="lazy">
          <span class="fleet-card-badge"><?= block('car-rentals', 'car.2.badge') ?></span>
        </div>
        <div class="fleet-card-body">
          <div class="fleet-card-name"><?= block('car-rentals', 'car.2.name') ?></div>
          <div class="fleet-card-type"><?= block('car-rentals', 'car.2.type') ?></div>
          <div class="fleet-card-specs">
            <div class="fleet-spec"><i class="fas fa-user-friends"></i> 5 Seats</div>
            <div class="fleet-spec"><i class="fas fa-snowflake"></i> AC</div>
            <div class="fleet-spec"><i class="fas fa-road"></i> AWD</div>
          </div>
          <div class="fleet-card-footer">
            <div class="fleet-price"><?= block('car-rentals', 'car.2.price') ?> <span>/ for rate</span></div>
            <a href="#book-car" class="btn-fleet"><i class="fas fa-arrow-right"></i> Book Now</a>
          </div>
        </div>
      </div>

      <!-- Chevrolet Equinox -->
      <div class="fleet-card animate-on-scroll delay-2">
        <div class="fleet-card-img">
          <img src="<?= block('car-rentals', 'car.3.image') ?>" alt="Chevrolet Equinox" loading="lazy">
          <span class="fleet-card-badge"><?= block('car-rentals', 'car.3.badge') ?></span>
        </div>
        <div class="fleet-card-body">
          <div class="fleet-card-name"><?= block('car-rentals', 'car.3.name') ?></div>
          <div class="fleet-card-type"><?= block('car-rentals', 'car.3.type') ?></div>
          <div class="fleet-card-specs">
            <div class="fleet-spec"><i class="fas fa-user-friends"></i> 5 Seats</div>
            <div class="fleet-spec"><i class="fas fa-snowflake"></i> AC</div>
            <div class="fleet-spec"><i class="fas fa-suitcase"></i> Spacious</div>
          </div>
          <div class="fleet-card-footer">
            <div class="fleet-price"><?= block('car-rentals', 'car.3.price') ?> <span>/ for rate</span></div>
            <a href="#book-car" class="btn-fleet"><i class="fas fa-arrow-right"></i> Book Now</a>
          </div>
        </div>
      </div>

      <!-- Hyundai Accent -->
      <div class="fleet-card animate-on-scroll delay-3">
        <div class="fleet-card-img">
          <img src="<?= block('car-rentals', 'car.4.image') ?>" alt="Hyundai Accent" loading="lazy">
          <span class="fleet-card-badge" style="background:#0a5c36;"><?= block('car-rentals', 'car.4.badge') ?></span>
        </div>
        <div class="fleet-card-body">
          <div class="fleet-card-name"><?= block('car-rentals', 'car.4.name') ?></div>
          <div class="fleet-card-type"><?= block('car-rentals', 'car.4.type') ?></div>
          <div class="fleet-card-specs">
            <div class="fleet-spec"><i class="fas fa-user-friends"></i> 5 Seats</div>
            <div class="fleet-spec"><i class="fas fa-snowflake"></i> AC</div>
            <div class="fleet-spec"><i class="fas fa-leaf"></i> Fuel Efficient</div>
          </div>
          <div class="fleet-card-footer">
            <div class="fleet-price"><?= block('car-rentals', 'car.4.price') ?> <span>/ for rate</span></div>
            <a href="#book-car" class="btn-fleet"><i class="fas fa-arrow-right"></i> Book Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ BENEFITS STRIP ══════════════════════════════════════ -->
<section class="benefits-strip">
  <div class="container">
    <div class="benefits-grid">
      <div class="benefit-item animate-on-scroll">
        <div class="benefit-icon"><i class="fas fa-tools"></i></div>
        <h4><?= block('car-rentals', 'benefit.1.title') ?></h4>
        <p><?= block('car-rentals', 'benefit.1.text') ?></p>
      </div>
      <div class="benefit-item animate-on-scroll delay-1">
        <div class="benefit-icon"><i class="fas fa-calendar-alt"></i></div>
        <h4><?= block('car-rentals', 'benefit.2.title') ?></h4>
        <p><?= block('car-rentals', 'benefit.2.text') ?></p>
      </div>
      <div class="benefit-item animate-on-scroll delay-2">
        <div class="benefit-icon"><i class="fas fa-map-marker-alt"></i></div>
        <h4><?= block('car-rentals', 'benefit.3.title') ?></h4>
        <p><?= block('car-rentals', 'benefit.3.text') ?></p>
      </div>
      <div class="benefit-item animate-on-scroll delay-3">
        <div class="benefit-icon"><i class="fas fa-headset"></i></div>
        <h4><?= block('car-rentals', 'benefit.4.title') ?></h4>
        <p><?= block('car-rentals', 'benefit.4.text') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ══ INFO + FORM ══════════════════════════════════════════ -->
<section class="info-form-section" id="book-car">
  <div class="container">
    <div class="info-form-grid">
      <!-- Left: Info -->
      <div class="animate-on-scroll">
        <div class="section-label"><?= block('car-rentals', 'how.eyebrow') ?></div>
        <h2 style="margin-bottom:1rem;"><?= block('car-rentals', 'how.heading') ?></h2>
        <p style="color:var(--grey-text);line-height:1.8;margin-bottom:2rem;">
          <?= block('car-rentals', 'how.text') ?>
        </p>

        <ol class="steps-list">
          <li class="step-item">
            <div class="step-num">1</div>
            <div class="step-body">
              <strong><?= block('car-rentals', 'step.1.title') ?></strong>
              <p><?= block('car-rentals', 'step.1.text') ?></p>
            </div>
          </li>
          <li class="step-item">
            <div class="step-num">2</div>
            <div class="step-body">
              <strong><?= block('car-rentals', 'step.2.title') ?></strong>
              <p><?= block('car-rentals', 'step.2.text') ?></p>
            </div>
          </li>
          <li class="step-item">
            <div class="step-num">3</div>
            <div class="step-body">
              <strong><?= block('car-rentals', 'step.3.title') ?></strong>
              <p><?= block('car-rentals', 'step.3.text') ?></p>
            </div>
          </li>
          <li class="step-item">
            <div class="step-num">4</div>
            <div class="step-body">
              <strong><?= block('car-rentals', 'step.4.title') ?></strong>
              <p><?= block('car-rentals', 'step.4.text') ?></p>
            </div>
          </li>
        </ol>

        <div style="background:var(--off-white);border-radius:16px;padding:1.5rem;display:flex;align-items:start;gap:1rem;margin-top:1rem;">
          <div style="width:44px;height:44px;border-radius:12px;background:rgba(26,150,175,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas fa-info-circle" style="color:var(--teal);font-size:1.1rem;"></i>
          </div>
          <div>
            <div style="font-weight:700;color:var(--navy);margin-bottom:.3rem;"><?= block('car-rentals', 'note.title') ?></div>
            <p style="font-size:.88rem;color:var(--grey-text);margin:0;line-height:1.6;">
              <?= block('car-rentals', 'note.text') ?>
            </p>
          </div>
        </div>
      </div>

      <!-- Right: Booking Form -->
      <div class="animate-on-scroll delay-2">
        <div class="booking-card">
          <div class="booking-card-header">
            <h3><i class="fas fa-car-side"></i> <?= block('car-rentals', 'form.heading') ?></h3>
            <p><?= block('car-rentals', 'form.subtitle') ?></p>
          </div>
          <div class="booking-card-body">
            <form action="/contact.php" method="POST">
              <input type="hidden" name="subject" value="Car Rental Request">
              <div class="form-group">
                <label for="cr_name">Full Name <span class="req">*</span></label>
                <input type="text" id="cr_name" name="name" class="form-control" placeholder="Your full name" required>
              </div>
              <div class="form-group">
                <label for="cr_email">Email Address <span class="req">*</span></label>
                <input type="email" id="cr_email" name="email" class="form-control" placeholder="your@email.com" required>
              </div>
              <div class="form-group">
                <label for="cr_phone">Phone / WhatsApp</label>
                <input type="tel" id="cr_phone" name="phone" class="form-control" placeholder="+233...">
              </div>
              <div class="form-group">
                <label for="cr_vehicle">Preferred Vehicle</label>
                <select id="cr_vehicle" name="vehicle" class="form-control">
                  <option value="">— Select a vehicle —</option>
                  <option value="Chevrolet Cruze">Chevrolet Cruze (Saloon)</option>
                  <option value="Honda CR-V">Honda CR-V (SUV)</option>
                  <option value="Chevrolet Equinox">Chevrolet Equinox (SUV)</option>
                  <option value="Hyundai Accent">Hyundai Accent (Economy)</option>
                  <option value="Any available">Any Available</option>
                </select>
              </div>
              <div class="form-group">
                <label for="cr_msg">Trip Details & Dates <span class="req">*</span></label>
                <textarea id="cr_msg" name="message" class="form-control" rows="3" placeholder="Pickup location, dates, duration..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-full" style="margin-top:.5rem;">
                Send Booking Request <i class="fas fa-arrow-right"></i>
              </button>
            </form>
          </div>
          <div class="booking-card-footer">
            <div style="font-size:.78rem;color:var(--grey-text);margin-bottom:.5rem;text-transform:uppercase;letter-spacing:.08em;">Need to call us?</div>
            <div class="contact-mini">
              <div class="contact-mini-icon"><i class="fas fa-phone"></i></div>
              <div class="contact-mini-text">
                <a href="tel:+233244135696">+233 244 135 696</a>
                <span>Available 24/7</span>
              </div>
            </div>
            <div class="contact-mini" style="margin-top:.6rem;">
              <div class="contact-mini-icon" style="background:#0f4c81;"><i class="fas fa-phone"></i></div>
              <div class="contact-mini-text">
                <a href="tel:+447435221725">+44 743 522 1725</a>
                <span>UK Line</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
