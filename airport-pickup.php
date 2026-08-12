<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('airport-pickup');
$page_title = $page_data['title'] ?? 'Airport Pickup Services';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/airport-pickup.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Transport Services</div>
    <h1>Airport Pickup & Transfer</h1>
    <p>Reliable, professional airport pickup and transfer services across Ghana and beyond.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Airport Pickup</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">Airport Transfer</div>
        <h2>Safe &amp; Reliable Airport Pickup</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Arriving at a new destination can be overwhelming, especially after a long flight. At BNS Consultancy, we offer reliable airport pickup services to ensure you have a stress-free start to your journey. Our professional drivers are ready to welcome you and take you to your destination in comfort and safety.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Booking</strong> — Schedule your airport pickup through our easy booking process. Provide us with your flight details, arrival time, and destination.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Confirmation</strong> — Once your booking is confirmed, you will receive a confirmation email with the driver's details and pick-up instructions.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Meet &amp; Greet</strong> — Our driver will be at the airport to meet you upon arrival.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Safe Transfer</strong> — Enjoy a comfortable and safe ride to your destination in a clean, well-maintained vehicle.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-star" style="color:var(--teal); margin-right:.5rem;"></i> Benefits</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-clock" style="color:var(--teal);"></i> Punctual &amp; Reliable</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-shield-alt" style="color:var(--teal);"></i> Comfort &amp; Safety</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-history" style="color:var(--teal);"></i> 24/7 Availability</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-hands-helping" style="color:var(--teal);"></i> Personalized Service</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-map-marked-alt" style="color:var(--teal); margin-right:.5rem;"></i> Service Areas</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:2rem;">Currently available in <strong>Accra (Kotoka International Airport)</strong> and <strong>Takoradi (Takoradi Airport)</strong>.</p>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Book Pickup</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-car" style="color:var(--teal);"></i> Book Airport Pickup</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Airport Pickup Booking">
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
              <label for="qe_msg">Flight Details &amp; Arrival Time <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I would like to book an airport pickup. Flight details: </textarea>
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
