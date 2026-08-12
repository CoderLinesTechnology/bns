<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$faqs = [
  'General Questions' => [
    ['What services does BNS Consultancy offer?', 'We offer a range of travel-related services, including visa application assistance, car rentals, hotel reservations, airport pickups, and curated tourism packages focused on Ghana\'s top tourist sites.'],
    ['How can I contact BNS Consultancy?', 'You can reach us by phone at +233 244 135 696 (Ghana) or +44 743 522 1725 (UK), or email us at info@bnsconsultancy.com. Alternatively, fill out the contact form on our website.'],
    ['What are your office hours?', 'Monday to Friday, 8:00 AM – 6:00 PM, and Saturday from 9:00 AM – 2:00 PM. Closed on Sundays.'],
  ],
  'Visa & Documentation' => [
    ['What types of visas can BNS Consultancy assist with?', 'We provide assistance with various types of visas, including tourist, business, student, and transit visas for multiple countries.'],
    ['How long does the visa application process take?', 'The processing time depends on the country and visa type. We provide an estimated timeline during your consultation.'],
  ],
  'Car Rentals & Travel' => [
    ['What cars are available for rent?', 'We currently offer Chevrolet Cruze, Honda CRV, Chevrolet Equinox, and Hyundai Accent. All vehicles are well-maintained and come with 24/7 customer support.'],
    ['What is required to rent a car?', 'You will need a valid driver\'s license, identification (passport or national ID), a guarantor, and a credit/debit card for payment.'],
    ['Where is your airport pickup service available?', 'Currently available in Accra (Kotoka International Airport) and Takoradi (Takoradi Airport).'],
    ['Can I book an airport pickup in advance?', 'Yes, we recommend booking in advance to ensure availability and a smooth experience upon arrival.'],
  ],
  'Hotel Reservations & Tourism' => [
    ['Can I book a hotel for a group or event?', 'Yes, we can arrange hotel bookings for groups or special events. Contact us with your requirements for a customized package.'],
    ['Are there additional charges for booking a hotel through BNS Consultancy?', 'No, there are no hidden charges. Our hotel booking service includes the best available rates and all associated fees.'],
    ['What tourist sites are included in your packages?', 'Our packages include top tourist sites in Ghana, such as Cape Coast Castle, Kakum National Park, Mole National Park, Wli Waterfalls, and more.'],
    ['Can I customize a tourism package?', 'Absolutely! Our tourism packages are flexible and can be customized to suit your interests, travel dates, and budget.'],
  ],
];

$page_data  = get_page('faq');
$page_title = $page_data['title'] ?? 'FAQ';
$meta_desc  = $page_data['meta_desc'] ?? '';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero">
  <div class="container page-hero-content">
    <div class="section-label">Help Centre</div>
    <h1>Frequently Asked Questions</h1>
    <p>Find quick answers to the most common questions about our services.</p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span>FAQ</span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container" style="max-width:860px;">
    <?php foreach ($faqs as $category => $items): ?>
    <div style="margin-bottom:2.5rem;">
      <h3 style="display:flex;align-items:center;gap:.6rem;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--grey-light);">
        <i class="fas fa-layer-group" style="color:var(--teal);font-size:1rem;"></i>
        <?= htmlspecialchars($category) ?>
      </h3>
      <?php foreach ($items as [$q, $a]): ?>
      <div class="faq-item">
        <button class="faq-question" type="button">
          <?= htmlspecialchars($q) ?>
          <i class="fas fa-chevron-down faq-icon"></i>
        </button>
        <div class="faq-answer">
          <div class="faq-answer-inner"><?= $a ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div style="text-align:center;padding:2rem;background:var(--white);border-radius:var(--radius-xl);border:1px solid var(--grey-light);margin-top:1rem;">
      <i class="fas fa-comments" style="font-size:2rem;color:var(--teal);margin-bottom:.75rem;display:block;"></i>
      <h3 style="margin-bottom:.5rem;">Still have questions?</h3>
      <p style="color:var(--grey-text);margin-bottom:1.25rem;">Our team is happy to answer any questions you have. Reach out directly.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="/contact.php" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Contact Us</a>
        <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="btn btn-navy" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.faq-question').forEach(btn => {
  btn.addEventListener('click', () => {
    const item   = btn.parentElement;
    const answer = item.querySelector('.faq-answer');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i => {
      i.classList.remove('open');
      i.querySelector('.faq-answer').style.maxHeight = null;
    });
    if (!isOpen) {
      item.classList.add('open');
      answer.style.maxHeight = answer.scrollHeight + 'px';
    }
  });
});
</script>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
