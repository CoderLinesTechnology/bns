<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

// Sections and questions come from Admin → Pages → FAQ. A section with an empty
// heading is skipped, and so is any question left blank — so clearing a field in
// the admin panel removes it from the page.
$faqs = [];
for ($fc = 1; $fc <= 5; $fc++) {
    if (!block_has('faq', "cat.$fc.title")) continue;
    $items = [];
    for ($fq = 1; $fq <= 6; $fq++) {
        if (!block_has('faq', "cat.$fc.q$fq.question")) continue;
        $items[] = [block('faq', "cat.$fc.q$fq.question"), block('faq', "cat.$fc.q$fq.answer")];
    }
    if ($items) $faqs[] = [block('faq', "cat.$fc.title"), $items];
}

$page_data  = get_page('faq');
$page_title = $page_data['title'] ?? 'FAQ';
$meta_desc  = $page_data['meta_desc'] ?? '';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero">
  <div class="container page-hero-content">
    <div class="section-label"><?= block('faq', 'hero.eyebrow') ?></div>
    <h1><?= block('faq', 'hero.title') ?></h1>
    <p><?= block('faq', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('faq', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container" style="max-width:860px;">
    <?php foreach ($faqs as [$category, $items]): ?>
    <div style="margin-bottom:2.5rem;">
      <h3 style="display:flex;align-items:center;gap:.6rem;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--grey-light);">
        <i class="fas fa-layer-group" style="color:var(--teal);font-size:1rem;"></i>
        <?= $category ?>
      </h3>
      <?php foreach ($items as [$q, $a]): ?>
      <div class="faq-item">
        <button class="faq-question" type="button">
          <?= $q ?>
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
      <h3 style="margin-bottom:.5rem;"><?= block('faq', 'cta.heading') ?></h3>
      <p style="color:var(--grey-text);margin-bottom:1.25rem;"><?= block('faq', 'cta.text') ?></p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="/contact.php" class="btn btn-primary"><i class="fas fa-paper-plane"></i> <?= block('faq', 'cta.primary') ?></a>
        <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="btn btn-navy" target="_blank"><i class="fab fa-whatsapp"></i> <?= block('faq', 'cta.whatsapp') ?></a>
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
