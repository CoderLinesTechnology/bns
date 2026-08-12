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

<div class="page-hero has-photo" style="background-image:url('<?= block('about', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('about', 'hero.eyebrow') ?></div>
    <h1><?= block('about', 'hero.title') ?></h1>
    <p><?= block('about', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('about', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<!-- MISSION / VISION -->
<section class="section bg-white">
  <div class="container">
    <div class="grid-2" style="align-items:center;gap:4rem;">
      <div class="animate-on-scroll">
        <div class="section-label"><?= block('about', 'story.eyebrow') ?></div>
        <h2><?= block('about', 'story.heading') ?></h2>
        <?= block('about', 'story.body') ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:2rem;">
          <?php
          $stats_ab = [];
          for ($si = 1; $si <= 4; $si++) {
              $stats_ab[] = [block('about', "stats.$si.value"), block('about', "stats.$si.label")];
          }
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
            <i class="fas fa-bullseye" style="color:var(--teal);"></i> <?= block('about', 'mission.heading') ?>
          </h3>
          <p style="color:rgba(255,255,255,.75);"><?= block('about', 'mission.text') ?></p>
          <hr style="border-color:rgba(255,255,255,.1);margin:1.5rem 0;">
          <h3 style="color:#fff;margin-bottom:.75rem;display:flex;align-items:center;gap:.6rem;">
            <i class="fas fa-eye" style="color:var(--teal);"></i> <?= block('about', 'vision.heading') ?>
          </h3>
          <p style="color:rgba(255,255,255,.75);"><?= block('about', 'vision.text') ?></p>
          <hr style="border-color:rgba(255,255,255,.1);margin:1.5rem 0;">
          <h3 style="color:#fff;margin-bottom:.75rem;display:flex;align-items:center;gap:.6rem;">
            <i class="fas fa-gem" style="color:var(--teal);"></i> <?= block('about', 'values.heading') ?>
          </h3>
          <ul style="color:rgba(255,255,255,.75);list-style:none;display:flex;flex-direction:column;gap:.6rem;">
            <?php foreach([block('about','values.1'), block('about','values.2'), block('about','values.3'), block('about','values.4')] as $v): ?>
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
      <div class="section-label"><?= block('about', 'team.eyebrow') ?></div>
      <h2><?= block('about', 'team.heading') ?></h2>
      <p style="color:var(--grey-text);max-width:520px;margin-top:.5rem;"><?= block('about', 'team.subtitle') ?></p>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:1.75rem; justify-content:center; max-width:960px; margin:0 auto;">
      <?php
      // Photo, name, role and bio come from the Pages editor; the icon stays a design choice.
      $team_icons = ['fas fa-user-tie', 'fas fa-compass', 'fas fa-headset', 'fas fa-users', 'fas fa-briefcase'];
      $team = [];
      foreach ($team_icons as $ti => $ticon) {
          $n = $ti + 1;
          $team[] = [
              block('about', "team.$n.photo"),
              block('about', "team.$n.name"),
              block('about', "team.$n.role"),
              $ticon,
              block('about', "team.$n.bio"),
          ];
      }
      foreach ($team as $i => [$src, $name, $role, $icon, $bio]):
      ?>
      <div class="card team-card animate-on-scroll delay-<?= ($i % 3) + 1 ?>"
           style="text-align:center; flex: 0 1 260px; max-width:280px;">
        <div class="team-avatar" style="margin:0 auto 1.1rem; width:140px; height:140px; border:4px solid var(--teal); box-shadow:0 0 0 4px rgba(0,206,209,.12), var(--shadow-md);">
          <?php if ($src): ?>
            <img src="<?= $src ?>" alt="<?= $name ?>">
          <?php endif; ?>
        </div>
        <h4 style="font-family:var(--font-head); font-weight:700; margin-bottom:.25rem; font-size:1rem;"><?= $name ?></h4>
        <div class="role" style="display:flex;align-items:center;justify-content:center;gap:.4rem; color:var(--teal); font-size:.78rem; font-weight:600; margin-bottom:.75rem; text-transform:uppercase; letter-spacing:.06em;">
          <i class="<?= $icon ?>" style="font-size:.78rem;"></i> <?= $role ?>
        </div>
        <p style="font-size:.84rem; color:var(--grey-text); line-height:1.65;"><?= $bio ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
