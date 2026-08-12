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

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/electrical-training.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Training & Skills</div>
    <h1>Electrical Training</h1>
    <p>Professional electrical training programmes to empower your career in the trades.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Electrical Training</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">UK Compliance</div>
        <h2>Turyhoz Ltd &amp; BNS Electrical Programme</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">In partnership with Turyhoz Ltd (UK), BNS Consultancy brings you a professional electrical training programme designed to equip you with the knowledge, compliance skills, and certification to work safely on domestic electrical projects in the UK.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-award" style="color:var(--teal); margin-right:.5rem;"></i> Comply, Certify, Excel</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Turyhoz Ltd is renowned in the industry for delivering practical, compliance-focused electrical training. This programme equips electricians and career-changers with vital knowledge for Part P compliance, ensuring high standards and safety on domestic projects.</p>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-list-ul" style="color:var(--teal); margin-right:.5rem;"></i> Programme Highlights</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-stamp" style="color:var(--teal);"></i> Industry Certification</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-bolt" style="color:var(--teal);"></i> Part P Compliance Focus</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-tools" style="color:var(--teal);"></i> Hands-On Practical Training</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-calendar-check" style="color:var(--teal);"></i> Jan – Oct 2026 Intake</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-book-open" style="color:var(--teal); margin-right:.5rem;"></i> What You Will Learn</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. Part P Regulation Overview</strong> — Grounding in UK Part P Building Regulations.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Building Regulations Essentials</strong> — Navigating the wider UK framework.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Safe Isolation Techniques</strong> — Procedures for isolating electrical circuits safely.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Testing Procedures</strong> — Continuity, insulation resistance, and earth fault loop.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Certification Pathways</strong> — Accessing Competent Person schemes in the UK.</li>
        </ul>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Enroll Now</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-graduation-cap" style="color:var(--teal);"></i> Course Enrollment</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Electrical Training Course Enrollment">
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
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I am interested in enrolling in the UK Part P Electrical Training course.</textarea>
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
