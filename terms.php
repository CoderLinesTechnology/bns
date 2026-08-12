<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('terms');
$page_title = $page_data['title'] ?? 'Terms & Conditions';
$meta_desc  = $page_data['meta_desc'] ?? '';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero">
  <div class="container page-hero-content">
    <div class="section-label">Legal</div>
    <h1>Terms &amp; Conditions</h1>
    <p>Last updated: <?= date('F Y') ?>. Please read these terms carefully before using our services.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span>Terms &amp; Conditions</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container" style="max-width:860px;">
    <div class="card" style="padding:2.5rem;">
      <?php
      $sections = [
        ['Acceptance of Terms', 'By engaging any service offered by BNS Consultancy, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services. BNS Consultancy reserves the right to update these terms at any time without prior notice.'],
        ['Services Provided', 'BNS Consultancy provides travel consultancy services including but not limited to: visa application assistance, airport pickup, car rentals, hotel reservations, tourism packages, passport assistance, job recruitment, package collection, nurse recruitment, and electrical training. All services are subject to availability and applicable fees.'],
        ['Client Responsibilities', 'Clients are responsible for providing accurate and complete information when applying for any service. BNS Consultancy shall not be liable for delays, rejections, or losses arising from incorrect or incomplete information provided by the client.'],
        ['Visa Applications', 'BNS Consultancy assists with the preparation and submission of visa applications. The final decision on any visa application rests solely with the relevant embassy or consulate. BNS Consultancy cannot guarantee visa approval and will not be held responsible for visa refusals.'],
        ['Fees & Payments', 'Service fees are communicated clearly before any commitment is made. Fees are non-refundable once processing has commenced, unless otherwise agreed in writing. All fees are subject to change without prior notice.'],
        ['Confidentiality', 'BNS Consultancy treats all client information as strictly confidential. We do not share personal data with third parties except where required for the delivery of services (e.g., embassy submissions, hotel bookings, airline ticketing).'],
        ['Limitation of Liability', 'BNS Consultancy shall not be liable for any direct, indirect, incidental, or consequential damages arising from the use of our services, including but not limited to: visa refusals, flight cancellations, hotel issues, or delays caused by third parties.'],
        ['Governing Law', 'These Terms and Conditions are governed by the laws of the Republic of Ghana. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts of Ghana.'],
        ['Contact Us', 'For questions regarding these Terms and Conditions, please contact us at: <strong>info@bnsconsultancy.com</strong> or call <strong>+233 244 135 696</strong>.'],
      ];
      foreach ($sections as $i => [$title, $body]):
      ?>
      <div style="margin-bottom:2rem;<?= $i > 0 ? 'padding-top:2rem;border-top:1px solid var(--grey-light);' : '' ?>">
        <h3 style="display:flex;align-items:center;gap:.6rem;margin-bottom:.75rem;">
          <span style="background:var(--teal);color:#fff;width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.8rem;font-family:var(--font-head);font-weight:700;flex-shrink:0;"><?= $i+1 ?></span>
          <?= htmlspecialchars($title) ?>
        </h3>
        <p style="color:var(--grey-text);line-height:1.8;"><?= $body ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
