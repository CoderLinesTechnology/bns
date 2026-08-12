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
    <div class="section-label"><?= block('terms', 'hero.eyebrow') ?></div>
    <h1><?= block('terms', 'hero.title') ?></h1>
    <p>Last updated: <?= date('F Y') ?>. <?= block('terms', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('terms', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container" style="max-width:860px;">
    <div class="card" style="padding:2.5rem;">
      <?php
      // Clauses come from Admin → Pages → Terms & Conditions. A clause with an
      // empty heading is skipped, so clearing one removes it from the page.
      $sections = [];
      for ($ci = 1; $ci <= 12; $ci++) {
          if (!block_has('terms', "clause.$ci.title")) continue;
          $sections[] = [block('terms', "clause.$ci.title"), block('terms', "clause.$ci.body")];
      }
      foreach ($sections as $i => [$title, $body]):
      ?>
      <div style="margin-bottom:2rem;<?= $i > 0 ? 'padding-top:2rem;border-top:1px solid var(--grey-light);' : '' ?>">
        <h3 style="display:flex;align-items:center;gap:.6rem;margin-bottom:.75rem;">
          <span style="background:var(--teal);color:#fff;width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.8rem;font-family:var(--font-head);font-weight:700;flex-shrink:0;"><?= $i+1 ?></span>
          <?= $title ?>
        </h3>
        <div style="color:var(--grey-text);line-height:1.8;"><?= $body ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
