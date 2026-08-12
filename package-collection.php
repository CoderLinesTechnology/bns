<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('package-collection');
$page_title = $page_data['title'] ?? 'Package Collection';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/package-collection.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Logistics</div>
    <h1>Package Collection</h1>
    <p>Safe, reliable package collection and delivery services within Ghana and internationally.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Package Collection</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">Package Storage</div>
        <h2>Secure Package Receipt &amp; Safe Keeping</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Need someone to receive, store, or manage your packages while you're away? BNS Consultancy offers reliable and secure package collection and storage services. Whether you're receiving important documents, online purchases, or parcels from abroad, we make sure your items are safe and accessible when you need them.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Assign a Delivery Address</strong> — Use our address as your shipping destination.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Package Collection</strong> — We receive packages on your behalf, sign for them if needed, and notify you instantly upon arrival.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Secure Storage</strong> — Your package is stored in a clean, safe, and monitored environment.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Pickup or Delivery Options</strong> — Collect your package in person or request local delivery.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-users" style="color:var(--teal); margin-right:.5rem;"></i> Who This Service Is For</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Travelers who can't receive packages while away</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Students abroad who order items to Ghana</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Online shoppers needing a secure delivery location</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Businesses needing temporary storage for deliveries</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Ghanaians living abroad sending packages home</li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-question-circle" style="color:var(--teal); margin-right:.5rem;"></i> Frequently Asked Questions</h3>
        <div style="display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light);">
            <strong style="display:block; margin-bottom:.25rem; color:var(--navy);">How long can you store my package?</strong>
            <span style="font-size:.85rem; color:var(--grey-text);">We offer up to 30 days of free storage. Long-term storage options are available for a small fee.</span>
          </div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light);">
            <strong style="display:block; margin-bottom:.25rem; color:var(--navy);">Can you forward my package to another location?</strong>
            <span style="font-size:.85rem; color:var(--grey-text);">Yes, we can deliver packages within Takoradi and Accra. Nationwide delivery can be arranged upon request.</span>
          </div>
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Book Storage</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-box" style="color:var(--teal);"></i> Request Storage</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Package Storage/Collection Request">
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
              <label for="qe_msg">Package details &amp; Tracking info <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I need help with package collection/storage. Details: </textarea>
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
