<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$admin_email   = get_mail_setting('admin_email', 'gyamolidun@gmail.com');
$app_email     = get_mail_setting('from_email', 'application@bnsconsultancy.com');
$contact_email = get_setting('site_email', $admin_email);
$whatsapp_num  = get_setting('whatsapp', '2332467185658');
$phone_num     = get_setting('phone_gh', '0205602408');

$page_data  = get_page('business-trip');
$page_title = $page_data['title'] ?? 'Business Trip — Dubai & China';
$meta_desc  = $page_data['meta_desc'] ?? '';

$errors = []; $success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['destination','full_name','dob','nationality','gender','phone','email'];
    $data = [];
    foreach ($_POST as $k => $v) $data[$k] = trim($v);
    foreach ($required as $f) {
        if (empty($data[$f])) $errors[] = "Field '$f' is required.";
    }
    if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';

    if (empty($errors)) {
        try {
            $db   = get_db();
            $stmt = $db->prepare("INSERT INTO business_applications
                (destination,full_name,dob,place_of_birth,nationality,gender,marital_status,address,phone,email,
                 spouse_name,children_info,father_name,mother_name,company,position,emp_start,salary,
                 institution,study_period,travel_history,emergency_contact_name,emergency_contact_phone)
                VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $data['destination'],$data['full_name'],$data['dob'],$data['place_of_birth']??'',
                $data['nationality'],$data['gender'],!empty($data['marital_status']) ? $data['marital_status'] : null,$data['address']??'',
                $data['phone'],$data['email'],$data['spouse_name']??'',$data['children_info']??'',
                $data['father_name']??'',$data['mother_name']??'',$data['company']??'',
                $data['position']??'',!empty($data['emp_start']) ? $data['emp_start'] : null,$data['salary']??'',
                $data['institution']??'',$data['study_period']??'',$data['travel_history']??'',
                $data['emergency_contact_name']??'',$data['emergency_contact_phone']??''
            ]);
            $app_id = $db->lastInsertId();
            $dest   = htmlspecialchars($data['destination']);
            $html   = "<h2>New Business Trip Application #$app_id</h2><p><b>Destination:</b> $dest<br><b>Name:</b> {$data['full_name']}<br><b>Email:</b> {$data['email']}<br><b>Phone:</b> {$data['phone']}</p>";
            send_mail($admin_email, 'BNS Admin', "New Business Trip Application #$app_id", $html);
            send_mail($app_email, 'BNS Applications', "New Business Trip Application #$app_id", $html);
            $conf = "<h2>Application Received!</h2>
            <p>Dear {$data['full_name']},</p>
            <p>Thank you for applying for the BNS Business Trip to <b>$dest</b>. Your reference number is <b>#$app_id</b>. Our team will reach out within 24 hours.</p>
            <p>If you have any urgent questions, feel free to reach out to us:</p>
            <ul>
              <li><b>Email:</b> " . htmlspecialchars($app_email) . "</li>
              <li><b>WhatsApp:</b> +" . htmlspecialchars($whatsapp_num) . "</li>
              <li><b>Call:</b> " . htmlspecialchars($phone_num) . "</li>
            </ul>
            <p>BNS Consultancy Team</p>";
            send_mail($data['email'], $data['full_name'], 'Business Trip Application — BNS Consultancy', $conf);
            $success = true;
        } catch (Exception $e) {
            $errors[] = '__system__';
        }
    }
}

$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<div class="page-hero has-photo" style="background-image:url('<?= block('business-trip', 'hero.image') ?>');">
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="section-label"><?= block('business-trip', 'hero.eyebrow') ?></div>
    <h1><?= block('business-trip', 'hero.title') ?></h1>
    <p><?= block('business-trip', 'hero.subtitle') ?></p>
    <nav class="breadcrumb"><a href="/">Home</a><span>/</span><a href="/services.php">Services</a><span>/</span><span><?= block('business-trip', 'hero.breadcrumb') ?></span></nav>
  </div>
</div>

<!-- DESTINATIONS -->
<section class="section bg-white">
  <div class="container">
    <div class="grid-2" style="gap:2rem;margin-bottom:3rem;">
      <div class="card" style="padding:2rem;border-top:4px solid var(--teal);">
        <div style="font-size:1.5rem;margin-bottom:.75rem;color:var(--teal);"><i class="fas fa-city"></i></div>
        <h3><?= block('business-trip', 'dubai.title') ?></h3>
        <p style="color:var(--grey-text);"><?= block('business-trip', 'dubai.text') ?></p>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:.5rem;margin-top:1rem;">
          <?php for ($bi = 1; $bi <= 6; $bi++): if (!block_has('business-trip', "dubai.point.$bi")) continue; $f = block('business-trip', "dubai.point.$bi"); ?>
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;"><i class="fas fa-check-circle" style="color:var(--teal);"></i> <?= $f ?></li>
          <?php endfor; ?>
        </ul>
      </div>
      <div class="card" style="padding:2rem;border-top:4px solid var(--gold);">
        <div style="font-size:1.5rem;margin-bottom:.75rem;color:var(--gold);"><i class="fas fa-globe-asia"></i></div>
        <h3><?= block('business-trip', 'china.title') ?></h3>
        <p style="color:var(--grey-text);"><?= block('business-trip', 'china.text') ?></p>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:.5rem;margin-top:1rem;">
          <?php for ($bi = 1; $bi <= 6; $bi++): if (!block_has('business-trip', "china.point.$bi")) continue; $f = block('business-trip', "china.point.$bi"); ?>
          <li style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;"><i class="fas fa-check-circle" style="color:var(--gold);"></i> <?= $f ?></li>
          <?php endfor; ?>
        </ul>
      </div>
    </div>

    <!-- FLYER SECTION -->
    <div class="grid-2" style="gap:3rem;align-items:center;margin-bottom:3rem;">
      <div class="animate-on-scroll">
        <div class="section-label"><?= block('business-trip', 'flyer.eyebrow') ?></div>
        <h2><?= block('business-trip', 'flyer.heading') ?></h2>
        <p style="color:var(--grey-text);margin-bottom:1.5rem;"><?= block('business-trip', 'flyer.text') ?></p>
        <img src="<?= block('business-trip', 'flyer.image') ?>" alt="China Business Trip Flyer" style="border-radius:var(--radius-lg);width:100%;max-width:480px;height:auto;display:block;margin:0 auto;box-shadow:var(--shadow-lg);" loading="lazy">
      </div>
      <div class="animate-on-scroll delay-2">
        <div class="section-label"><?= block('business-trip', 'about.eyebrow') ?></div>
        <h2><?= block('business-trip', 'about.heading') ?></h2>
        <p style="color:var(--grey-text);margin-bottom:1rem;"><?= block('business-trip', 'about.text') ?></p>
        <div style="background:var(--off-white);padding:1.5rem;border-radius:var(--radius-md);border:1px solid var(--grey-light);">
          <h4 style="margin-bottom:.5rem;"><i class="fas fa-plane-departure" style="color:var(--teal);"></i> <?= block('business-trip', 'about.box_heading') ?></h4>
          <p style="font-size:.875rem;color:var(--grey-text);"><?= block('business-trip', 'about.box_text') ?></p>
        </div>
      </div>
    </div>

    <!-- APPLICATION FORM -->
    <div style="max-width:760px;margin:0 auto;">
      <?php if ($success): ?>
       <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <div>
          <strong><?= block('business-trip', 'form.success_title') ?></strong><br>
          <?= block('business-trip', 'form.success_text') ?><br><br>
          <strong>Our Contact Details:</strong><br>
          • Email: <a href="mailto:<?= htmlspecialchars($app_email) ?>"><?= htmlspecialchars($app_email) ?></a><br>
          • WhatsApp: <a href="https://wa.me/<?= htmlspecialchars($whatsapp_num) ?>" target="_blank">+<?= htmlspecialchars($whatsapp_num) ?></a><br>
          • Call: <a href="tel:<?= htmlspecialchars($phone_num) ?>"><?= htmlspecialchars($phone_num) ?></a>
        </div>
      </div>
      <?php else: ?>
      <?php if (in_array('__system__', $errors)): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
          <strong>Something went wrong on our end.</strong><br>
          Please try again in a few moments, or reach out to us directly:<br><br>
          📧 <a href="mailto:<?= htmlspecialchars($app_email) ?>"><?= htmlspecialchars($app_email) ?></a><br>
          💬 <a href="https://wa.me/<?= htmlspecialchars($whatsapp_num) ?>" target="_blank">WhatsApp: +<?= htmlspecialchars($whatsapp_num) ?></a><br>
          📞 <a href="tel:<?= htmlspecialchars($phone_num) ?>"><?= htmlspecialchars($phone_num) ?></a>
        </div>
      </div>
      <?php elseif (!empty($errors)): ?>
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
      <?php endif; ?>

      <div class="card" style="padding:2rem;">
        <h3 style="margin-bottom:.25rem;display:flex;align-items:center;gap:.6rem;">
          <i class="fas fa-briefcase" style="color:var(--teal);"></i> <?= block('business-trip', 'form.heading') ?>
        </h3>
        <p style="color:var(--grey-text);font-size:.85rem;margin-bottom:1.5rem;"><?= block('business-trip', 'form.subtitle') ?></p>

        <div class="form-steps-nav" id="stepsNav">
          <div class="step-btn active" id="stepBtn1"><span class="step-num">1</span> Personal</div>
          <div class="step-btn" id="stepBtn2"><span class="step-num">2</span> Background</div>
          <div class="step-btn" id="stepBtn3"><span class="step-num">3</span> Employment</div>
          <div class="step-btn" id="stepBtn4"><span class="step-num">4</span> Emergency</div>
        </div>

        <form method="POST" id="bizForm">
          <!-- Step 1 -->
          <div class="form-step active" id="step1">
            <div class="form-group">
              <label>Destination <span class="req">*</span></label>
              <select name="destination" class="form-control" required>
                <option value="">Select Destination...</option>
                <?php foreach(['Dubai','China','Both'] as $d): ?>
                <option value="<?=$d?>" <?= ($_POST['destination']??'')===$d?'selected':'' ?>><?=$d?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Full Name <span class="req">*</span></label><input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name']??'') ?>" required></div>
              <div class="form-group"><label>Date of Birth <span class="req">*</span></label><input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($_POST['dob']??'') ?>" required></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Place of Birth</label><input type="text" name="place_of_birth" class="form-control" value="<?= htmlspecialchars($_POST['place_of_birth']??'') ?>"></div>
              <div class="form-group"><label>Nationality <span class="req">*</span></label><input type="text" name="nationality" class="form-control" value="<?= htmlspecialchars($_POST['nationality']??'') ?>" required></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Gender <span class="req">*</span></label>
                <select name="gender" class="form-control" required>
                  <option value="">Select...</option>
                  <?php foreach(['Male','Female','Other'] as $g): ?><option value="<?=$g?>" <?= ($_POST['gender']??'')===$g?'selected':'' ?>><?=$g?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="form-group"><label>Marital Status</label>
                <select name="marital_status" class="form-control">
                  <option value="">Select...</option>
                  <?php foreach(['Single','Married','Divorced','Widowed'] as $m): ?><option value="<?=$m?>" <?= ($_POST['marital_status']??'')===$m?'selected':'' ?>><?=$m?></option><?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Phone / WhatsApp <span class="req">*</span></label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone']??'') ?>" required></div>
              <div class="form-group"><label>Email Address <span class="req">*</span></label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email']??'') ?>" required></div>
            </div>
            <div class="form-group"><label>Residential Address</label><textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($_POST['address']??'') ?></textarea></div>
            <button type="button" class="btn btn-primary w-full" onclick="goStep(2)">Next <i class="fas fa-arrow-right"></i></button>
          </div>

          <!-- Step 2 -->
          <div class="form-step" id="step2">
            <div class="form-row">
              <div class="form-group"><label>Spouse Name</label><input type="text" name="spouse_name" class="form-control" value="<?= htmlspecialchars($_POST['spouse_name']??'') ?>"></div>
              <div class="form-group"><label>Children Info</label><input type="text" name="children_info" class="form-control" placeholder="Names &amp; ages" value="<?= htmlspecialchars($_POST['children_info']??'') ?>"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Father's Full Name</label><input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($_POST['father_name']??'') ?>"></div>
              <div class="form-group"><label>Mother's Full Name</label><input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($_POST['mother_name']??'') ?>"></div>
            </div>
            <div class="form-group"><label>Travel History</label><textarea name="travel_history" class="form-control" rows="3" placeholder="List countries visited previously..."><?= htmlspecialchars($_POST['travel_history']??'') ?></textarea></div>
            <div style="display:flex;gap:1rem;">
              <button type="button" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);" onclick="goStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
              <button type="button" class="btn btn-primary w-full" onclick="goStep(3)">Next <i class="fas fa-arrow-right"></i></button>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="form-step" id="step3">
            <div class="form-row">
              <div class="form-group"><label>Company / Employer</label><input type="text" name="company" class="form-control" value="<?= htmlspecialchars($_POST['company']??'') ?>"></div>
              <div class="form-group"><label>Job Title / Position</label><input type="text" name="position" class="form-control" value="<?= htmlspecialchars($_POST['position']??'') ?>"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Employment Start Date</label><input type="date" name="emp_start" class="form-control" value="<?= htmlspecialchars($_POST['emp_start']??'') ?>"></div>
              <div class="form-group"><label>Monthly Salary (GHS)</label><input type="text" name="salary" class="form-control" value="<?= htmlspecialchars($_POST['salary']??'') ?>"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Educational Institution</label><input type="text" name="institution" class="form-control" value="<?= htmlspecialchars($_POST['institution']??'') ?>"></div>
              <div class="form-group"><label>Study Period</label><input type="text" name="study_period" class="form-control" placeholder="e.g. 2015 – 2019" value="<?= htmlspecialchars($_POST['study_period']??'') ?>"></div>
            </div>
            <div style="display:flex;gap:1rem;">
              <button type="button" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);" onclick="goStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
              <button type="button" class="btn btn-primary w-full" onclick="goStep(4)">Next <i class="fas fa-arrow-right"></i></button>
            </div>
          </div>

          <!-- Step 4 -->
          <div class="form-step" id="step4">
            <div class="form-row">
              <div class="form-group"><label>Emergency Contact Name</label><input type="text" name="emergency_contact_name" class="form-control" value="<?= htmlspecialchars($_POST['emergency_contact_name']??'') ?>"></div>
              <div class="form-group"><label>Emergency Contact Phone</label><input type="tel" name="emergency_contact_phone" class="form-control" value="<?= htmlspecialchars($_POST['emergency_contact_phone']??'') ?>"></div>
            </div>
            <div style="background:var(--off-white);border-radius:var(--radius-md);padding:1rem;font-size:.82rem;color:var(--grey-text);margin-bottom:1.25rem;">
              <i class="fas fa-info-circle" style="color:var(--teal);"></i> By submitting, you confirm all information is accurate and consent to BNS Consultancy processing your application.
            </div>
            <div style="display:flex;gap:1rem;">
              <button type="button" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);" onclick="goStep(3)"><i class="fas fa-arrow-left"></i> Back</button>
              <button type="submit" class="btn btn-primary w-full"><i class="fas fa-paper-plane"></i> Submit Application</button>
            </div>
          </div>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
function goStep(n) {
  document.querySelectorAll('.form-step').forEach((s,i) => s.classList.toggle('active', i+1===n));
  document.querySelectorAll('.step-btn').forEach((b,i) => {
    b.classList.toggle('active', i+1===n);
    b.classList.toggle('done', i+1<n);
  });
  document.getElementById('bizForm').scrollIntoView({behavior:'smooth',block:'start'});
}
</script>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
