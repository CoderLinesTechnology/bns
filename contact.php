<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data    = get_page('contact');
$page_title   = $page_data['title'] ?? 'Contact Us';
$meta_desc    = $page_data['meta_desc'] ?? '';

$contact_admin_email = get_mail_setting('contact_admin_email', 'gyamolidun@gmail.com');
$contact_from_email  = get_mail_setting('contact_from_email', 'contact@bnsconsultancy.com');
$whatsapp_num = get_setting('whatsapp', '2332467185658');
$phone_num    = get_setting('phone_gh', '0205602408');

$errors = []; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (empty($name))    $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (empty($message)) $errors[] = 'Message is required.';
    if (empty($errors)) {
        $db = get_db();
        $db->prepare("INSERT INTO contact_submissions (name,email,phone,subject,message) VALUES(?,?,?,?,?)")
           ->execute([$name,$email,$phone,$subject,$message]);
        $html = "<h2>New Contact Message</h2><p><b>From:</b> $name<br><b>Email:</b> $email<br><b>Phone:</b> $phone<br><b>Subject:</b> $subject</p><hr><p>".nl2br(htmlspecialchars($message))."</p>";
        send_mail($contact_admin_email, 'BNS Admin', "Contact: $subject", $html, [], 'contact');
        send_mail($contact_from_email, 'BNS Contact', "Contact: $subject", $html, [], 'contact');
        $success = true;
    }
}

$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('contact', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('contact', 'hero.eyebrow') ?></div>
    <h1><?= block('contact', 'hero.title') ?></h1>
    <p><?= block('contact', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><span><?= block('contact', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<section class="section bg-offwhite">
  <div class="container">
    <div class="grid-2" style="align-items:start;gap:3rem;">

      <!-- Contact Info -->
      <div class="animate-on-scroll">
        <div class="section-label"><?= block('contact', 'intro.eyebrow') ?></div>
        <h2><?= block('contact', 'intro.heading') ?></h2>
        <p style="color:var(--grey-text);margin-bottom:2rem;"><?= block('contact', 'intro.text') ?></p>

        <?php
        // Labels are editable in Admin → Pages → Contact Us; the values themselves
        // live in Site Settings so they stay consistent across the site.
        $info = [
          ['fas fa-map-marker-alt', block('contact','info.address_label'),  get_setting('address','Anaji Queen of Peace Inside, Nhyira Hotel, Takoradi, Ghana')],
          ['fas fa-phone',          block('contact','info.phone_gh_label'), get_setting('phone_gh','+233 244 135 696')],
          ['fas fa-phone',          block('contact','info.phone_uk_label'), get_setting('phone_uk','+44 743 522 1725')],
          ['fas fa-envelope',       block('contact','info.email_label'),    get_setting('site_email','info@bnsconsultancy.com')],
          // block_raw here: the loop below runs the value through htmlspecialchars.
          ['fas fa-clock',          block('contact','info.hours_label'),    block_raw('contact','info.hours_value')],
        ];
        foreach ($info as [$icon, $label, $val]):
        ?>
        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.25rem;">
          <div style="width:44px;height:44px;border-radius:var(--radius-md);background:rgba(0,206,209,.1);border:1px solid rgba(0,206,209,.2);display:flex;align-items:center;justify-content:center;color:var(--teal);flex-shrink:0;"><i class="<?= $icon ?>"></i></div>
          <div>
            <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:var(--grey-text);margin-bottom:.15rem;"><?= $label ?></div>
            <div style="font-weight:600;color:var(--navy);"><?= htmlspecialchars($val) ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:2rem;display:flex;gap:.75rem;">
          <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="btn btn-primary" target="_blank"><i class="fab fa-whatsapp"></i> <?= block('contact', 'cta.whatsapp') ?></a>
          <a href="tel:<?= preg_replace('/\D/','',get_setting('phone_gh')) ?>" class="btn btn-navy"><i class="fas fa-phone"></i> <?= block('contact', 'cta.call') ?></a>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="animate-on-scroll delay-2">
        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i><div><strong><?= block('contact', 'form.success_title') ?></strong> <?= block('contact', 'form.success_text') ?></div></div>
        <?php else: ?>
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
        <?php endif; ?>
        <div class="card" style="padding:2rem;">
          <h3 style="margin-bottom:1.25rem;"><?= block('contact', 'form.heading') ?></h3>
          <form method="POST">
            <div class="form-row">
              <div class="form-group"><label>Your Name <span class="req">*</span></label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $_GET['name'] ?? '') ?>" required></div>
              <div class="form-group"><label>Email Address <span class="req">*</span></label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? $_GET['email'] ?? '') ?>" required></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? $_GET['phone'] ?? '') ?>"></div>
              <div class="form-group"><label>Subject</label><input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($_POST['subject'] ?? $_GET['subject'] ?? '') ?>"></div>
            </div>
            <div class="form-group"><label>Message <span class="req">*</span></label><textarea name="message" class="form-control" rows="5" required><?= htmlspecialchars($_POST['message'] ?? $_GET['message'] ?? '') ?></textarea></div>
            <button type="submit" class="btn btn-primary w-full btn-lg"><i class="fas fa-paper-plane"></i> <?= block('contact', 'form.button') ?></button>
          </form>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
