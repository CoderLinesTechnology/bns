<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('job-recruitment');
$page_title = $page_data['title'] ?? 'Job Recruitment Assistance';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/job-recruitment.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Recruitment</div>
    <h1>Job Recruitment</h1>
    <p>Connecting talented professionals with outstanding employers both locally and internationally.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span>Job Recruitment</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label">Career Solutions</div>
        <h2>Your Gateway to Global Employment</h2>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Finding the right job can be challenging, especially when aiming for opportunities with foreign companies. At BNS Consultancy, we specialize in connecting qualified candidates with reputable recruiters and companies abroad.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How We Help</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Job Matching and Search Assistance</strong> — We assess your qualifications, skills, and career goals to match you with suitable job opportunities abroad.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>CV and Resume Optimization</strong> — Our experts help you create or enhance your CV to meet international standards.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Application and Submission Assistance</strong> — We guide you through the application process, including preparing cover letters.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Interview Preparation</strong> — We provide personalized interview coaching and tips.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Visa and Work Permit Guidance</strong> — If you secure a job offer, we assist with visa and work permit applications.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-briefcase" style="color:var(--teal); margin-right:.5rem;"></i> Types of Recruitment Services</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem;">
          <li><i class="fas fa-globe" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. International Job Search Assistance</strong> — IT, healthcare, engineering, and more.</li>
          <li><i class="fas fa-file-invoice" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Resume and Cover Letter Writing</strong> — Tailored to your target global market.</li>
          <li><i class="fas fa-project-diagram" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Application Process Management</strong> — From submission to scheduling interviews.</li>
          <li><i class="fas fa-comments" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Interview Coaching</strong> — Mock interviews and detailed feedback.</li>
          <li><i class="fas fa-plane-departure" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Post-Employment Support</strong> — Visa processing and settling abroad.</li>
        </ul>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="/contact.php" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Apply for Support</a>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" class="btn btn-navy btn-lg" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
      </div>

      <div class="animate-on-scroll delay-2">
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.6rem;"><i class="fas fa-file-alt" style="color:var(--teal);"></i> Job Support Form</h3>
          <form action="/contact.php" method="POST">
            <input type="hidden" name="subject" value="Job Recruitment Assistance request">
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
              <label for="qe_msg">Qualifications &amp; Target Industry <span class="req">*</span></label>
              <textarea id="qe_msg" name="message" class="form-control" rows="3" required>I am interested in Job Recruitment Assistance. Target field: </textarea>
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
