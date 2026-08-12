<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$db     = get_db();
$events = $db->query("SELECT * FROM events WHERE is_published=1 ORDER BY event_date ASC")->fetchAll();

$page_title = 'Events — BNS Consultancy';
$meta_desc  = 'Upcoming events and announcements from BNS Consultancy.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('events', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('events', 'hero.eyebrow') ?></div>
    <h1><?= block('events', 'hero.title') ?></h1>
    <p><?= block('events', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('events', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <?php if (empty($events)): ?>
    <div style="text-align:center;padding:4rem 0;">
      <i class="fas fa-calendar-times" style="font-size:3rem;color:var(--grey-mid);display:block;margin-bottom:1rem;"></i>
      <h3 style="color:var(--grey-text);"><?= block('events', 'empty.heading') ?></h3>
      <p style="color:var(--grey-text);"><?= block('events', 'empty.text') ?></p>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:1.25rem;max-width:820px;margin:0 auto;">
      <?php foreach ($events as $ev): ?>
      <div class="event-card animate-on-scroll">
        <div class="event-date-box">
          <div class="day"><?= date('d', strtotime($ev['event_date'])) ?></div>
          <div class="month"><?= date('M', strtotime($ev['event_date'])) ?></div>
        </div>
        <div class="event-info">
          <h3><?= htmlspecialchars($ev['title']) ?></h3>
          <div class="event-meta">
            <span><i class="far fa-clock"></i> <?= date('g:i A', strtotime($ev['event_date'])) ?></span>
            <?php if (!empty($ev['location'])): ?>
            <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($ev['location']) ?></span>
            <?php endif; ?>
          </div>
          <?php if (!empty($ev['description'])): ?>
          <p><?= htmlspecialchars($ev['description']) ?></p>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
