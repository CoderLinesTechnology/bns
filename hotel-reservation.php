<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('hotel-reservation');
$page_title = $page_data['title'] ?? 'Hotel Reservation';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/hotel-reservation.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Accommodation</div>
    <h1>Hotel Reservation</h1>
    <p>Comfortable and affordable hotel bookings tailored to your budget and preferences.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Hotel Reservation</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">Hotel Booking</div>
        <h2>Find Your Perfect Stay</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Booking a hotel can be challenging, especially when traveling to a new destination. At BNS Consultancy, we simplify the process by offering personalized hotel reservation services that cater to your needs and budget.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Consultation</strong> — Reach out with your travel dates, destination, and specific preferences.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Customized Options</strong> — We provide a curated list of hotels matching your needs, with photos, amenities, and reviews.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Booking Confirmation</strong> — We handle the booking and provide a confirmation for a seamless experience.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Pre-Arrival Support</strong> — We assist with special requests such as early check-in, transportation, or special arrangements.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-hotel" style="color:var(--teal); margin-right:.5rem;"></i> Types of Hotels We Offer</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-crown" style="color:var(--teal);"></i> Luxury Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-gem" style="color:var(--teal);"></i> Boutique Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-piggy-bank" style="color:var(--teal);"></i> Budget-Friendly Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-users" style="color:var(--teal);"></i> Family-Friendly Hotels</div>
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Book Hotel</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-hotel" style="color:var(--teal);"></i> Hotel Booking Request</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Hotel Booking Request">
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
              <label for="qe_msg">Dates, Destination &amp; Budget <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I am interested in hotel reservations. Details: </textarea>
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
