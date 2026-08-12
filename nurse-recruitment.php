<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('nurse-recruitment');
$page_title = $page_data['title'] ?? 'Nurse Recruitment';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/nurse-recruitment.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Healthcare Recruitment</div>
    <h1>Nurse Recruitment</h1>
    <p>Placing qualified nurses and healthcare professionals in leading hospitals worldwide.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Nurse Recruitment</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">UK Placements</div>
        <h2>UK NMC Registration &amp; Employment Pathway</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Your gateway to a rewarding nursing career in the United Kingdom. BNS Consultancy guides you through every step, from UK NMC registration to job placement, so you can focus on what you do best: caring for patients.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-route" style="color:var(--teal); margin-right:.5rem;"></i> Your Path to Nursing in the UK</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Join our International Nurse Recruitment Programme to gain essential support for UK NMC registration. We assist with CBT preparation, OSCE readiness, English proficiency, document guidance, and clinical training, ensuring you're fully equipped to excel in the UK healthcare system.</p>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-briefcase-medical" style="color:var(--teal); margin-right:.5rem;"></i> What's Included</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-id-badge" style="color:var(--teal);"></i> NMC Registration Guidance</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-file-signature" style="color:var(--teal);"></i> CBT Prep &amp; Support</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-user-md" style="color:var(--teal);"></i> OSCE Prep &amp; Mock Tests</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-language" style="color:var(--teal);"></i> English Proficiency Training</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-file-alt" style="color:var(--teal);"></i> Document Verification</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-hospital" style="color:var(--teal);"></i> Job Placement in UK</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-info-circle" style="color:var(--teal); margin-right:.5rem;"></i> Everything You Need to Succeed</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. Comprehensive Support Services</strong> — End-to-end guidance from application to arrival.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Structured Onboarding &amp; Learning</strong> — A personalised learning plan designed around your background.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Practice Mock Assessments</strong> — Realistic CBT and OSCE mock tests that mirror actual exam conditions.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Expert Coaching</strong> — One-on-one sessions with experienced UK healthcare professionals.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Job Placement Readiness</strong> — CV preparation, interview coaching, and direct NHS/private connections.</li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-route" style="color:var(--teal); margin-right:.5rem;"></i> Your Journey in 4 Steps</h3>
        <ol style="padding-left:1.25rem; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><strong>Apply &amp; Assess</strong> — Submit your application and complete an initial skills assessment.</li>
          <li><strong>Enrol &amp; Train</strong> — Begin your training (CBT prep, OSCE practice, English modules).</li>
          <li><strong>Register with NMC</strong> — We guide you through UK NMC registration.</li>
          <li><strong>Get Placed in the UK</strong> — Connect with NHS and private healthcare employers.</li>
        </ol>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-user-check" style="color:var(--teal); margin-right:.5rem;"></i> Eligibility</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.5rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Registered nurses with valid qualifications.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Nurses targeting UK NMC registration for the first time.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Nurses who haven't passed CBT or OSCE yet.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Ghanaian and other West African nurses seeking UK placement.</li>
        </ul>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Apply for Placement</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-user-nurse" style="color:var(--teal);"></i> Nurse Registration</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Nurse Registration Program Enquiry">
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
              <label for="qe_msg">Qualifications &amp; NMC Status <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I am a registered nurse interested in the UK relocation program. Qualifications: </textarea>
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
