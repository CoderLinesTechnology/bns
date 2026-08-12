<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('about');
$page_title = $page_data['title'] ?? 'About Us';
$meta_desc  = $page_data['meta_desc'] ?? '';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('/assets/images/services/about.jpg');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label">Who We Are</div>
    <h1>About BNS Consultancy</h1>
    <p>Your trusted partner for seamless travel, visa, and business solutions.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span>About Us</span></nav>
  </div>
</div>

<!-- MISSION / VISION -->
<section class="section bg-white">
  <div class="container">
    <div class="grid-2" style="align-items:center;gap:4rem;">
      <div class="animate-on-scroll">
        <div class="section-label">Our Story</div>
        <h2>Building Bridges to the World</h2>
        <p style="color:var(--grey-text);">BNS Consultancy is a premier travel and consultancy firm based in Takoradi, Ghana, with a presence in the United Kingdom. We were founded with a clear mission: to make international travel, visa processing, job opportunities, and business expansion accessible to every Ghanaian.</p>
        <p style="color:var(--grey-text);">We offer a comprehensive suite of services — from visa applications and hotel bookings to nurse recruitment, electrical training, and business trips to Dubai and China. Our expert team brings years of experience, deep networks, and a personal touch to every client interaction.</p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:2rem;">
          <?php
          $stats_ab = [['500+','Happy Clients'],['5+','Years Experience'],['12+','Services Offered'],['2','Countries (GH & UK)']];
          foreach ($stats_ab as [$val, $lbl]):
          ?>
          <div style="background:var(--off-white);border-radius:var(--radius-md);padding:1.5rem;border:1px solid var(--grey-light);">
            <div style="font-size:2rem;font-weight:800;font-family:var(--font-head);color:var(--teal);"><?= $val ?></div>
            <div style="font-size:.85rem;color:var(--grey-text);"><?= $lbl ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="animate-on-scroll delay-2">
        <div style="background:linear-gradient(135deg,var(--navy),var(--navy-mid));border-radius:var(--radius-xl);padding:2.5rem;color:#fff;">
          <h3 style="color:#fff;margin-bottom:.75rem;display:flex;align-items:center;gap:.6rem;">
            <i class="fas fa-bullseye" style="color:var(--teal);"></i> Our Mission
          </h3>
          <p style="color:rgba(255,255,255,.75);">To provide transparent, reliable, and expert consultancy services that empower our clients to achieve their travel, employment, and business goals with confidence and ease.</p>
          <hr style="border-color:rgba(255,255,255,.1);margin:1.5rem 0;">
          <h3 style="color:#fff;margin-bottom:.75rem;display:flex;align-items:center;gap:.6rem;">
            <i class="fas fa-eye" style="color:var(--teal);"></i> Our Vision
          </h3>
          <p style="color:rgba(255,255,255,.75);">To become the leading travel and consultancy firm in West Africa, recognized for excellence, integrity, and innovation in connecting people to global opportunities.</p>
          <hr style="border-color:rgba(255,255,255,.1);margin:1.5rem 0;">
          <h3 style="color:#fff;margin-bottom:.75rem;display:flex;align-items:center;gap:.6rem;">
            <i class="fas fa-gem" style="color:var(--teal);"></i> Our Values
          </h3>
          <ul style="color:rgba(255,255,255,.75);list-style:none;display:flex;flex-direction:column;gap:.6rem;">
            <?php foreach(['Integrity &amp; Transparency','Client-First Approach','Excellence in Service Delivery','Innovation &amp; Continuous Improvement'] as $v): ?>
            <li style="display:flex;align-items:center;gap:.6rem;"><i class="fas fa-check-circle" style="color:var(--teal);flex-shrink:0;"></i> <?= $v ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="section bg-offwhite">
  <div class="container">
    <div class="section-header center">
      <div class="section-label">Our People</div>
      <h2>Meet the Team</h2>
      <p style="color:var(--grey-text);max-width:520px;margin-top:.5rem;">Dedicated professionals committed to making your global ambitions a reality.</p>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:1.75rem; justify-content:center; max-width:960px; margin:0 auto;">
      <?php
      $team = [
        ['photo', '/assets/images/team/team_bright.jpg',      'Rev. Bright Nana Nkrumah', 'CEO',                   'fas fa-user-tie',  'Leading BNS Consultancy with a strategic vision for global opportunities.'],
        ['photo', '/assets/images/team/team_matthew.jpg',     'Matthew Ananzo Quarm',     'Travel Consultant',     'fas fa-compass',   'Expert travel guidance, planning, and destination advisory.'],
        ['photo', '/assets/images/team/team_bismarck.jpg',    'Bismarck Asare',           'Customer Service',      'fas fa-headset',   'Providing exceptional, warm support and client care.'],
        ['photo', '/assets/images/team/team_dennis_real.jpg', 'Dennis Sarfo',             'Customer Care Director','fas fa-users',     'Ensuring maximum client satisfaction across all travel programs.'],
        ['photo', '/assets/images/team/team_anita.jpg',       'Ms. Anita Arloo',          'Procurement Officer',   'fas fa-briefcase', 'Managing procurement, partnerships, and operations.'],
      ];
      foreach ($team as $i => [$type, $src, $name, $role, $icon, $bio]):
      ?>
      <div class="card team-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>"
           style="text-align:center; flex: 0 1 260px; max-width:280px;">
        <div class="team-avatar" style="margin:0 auto 1.1rem; width:140px; height:140px; border:4px solid var(--teal); box-shadow:0 0 0 4px rgba(0,206,209,.12), var(--shadow-md);">
          <?php if ($type === 'photo'): ?>
            <img src="<?= $src ?>" alt="<?= htmlspecialchars($name) ?>">
          <?php else: ?>
            <?= htmlspecialchars($src) ?>
          <?php endif; ?>
        </div>
        <h4 style="font-family:var(--font-head); font-weight:700; margin-bottom:.25rem; font-size:1rem;"><?= htmlspecialchars($name) ?></h4>
        <div class="role" style="display:flex;align-items:center;justify-content:center;gap:.4rem; color:var(--teal); font-size:.78rem; font-weight:600; margin-bottom:.75rem; text-transform:uppercase; letter-spacing:.06em;">
          <i class="<?= $icon ?>" style="font-size:.78rem;"></i> <?= htmlspecialchars($role) ?>
        </div>
        <p style="font-size:.84rem; color:var(--grey-text); line-height:1.65;"><?= $bio ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
