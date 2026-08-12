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

$page_data  = get_page('dubai-tour');
$page_title = $page_data['title'] ?? 'Dubai Tour Package';
$meta_desc  = $page_data['meta_desc'] ?? '';

$errors = []; $success = false;
$step   = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & validate
    $required = ['full_name','dob','nationality','gender','phone','email'];
    $data = [];
    foreach ($_POST as $k => $v) $data[$k] = trim($v);
    foreach ($required as $f) {
        if (empty($data[$f])) $errors[] = "Field '$f' is required.";
    }
    if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';

    if (empty($errors)) {
        try {
            $db = get_db();
            $stmt = $db->prepare("INSERT INTO dubai_applications
                (full_name,dob,place_of_birth,nationality,gender,marital_status,address,phone,email,religion,
                 spouse_name,children_info,father_name,mother_name,company,position,emp_start,salary,
                 institution,study_period,travel_history,emergency_contact_name,emergency_contact_phone)
                VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $data['full_name'],$data['dob'],$data['place_of_birth']??'',$data['nationality'],
                $data['gender'],!empty($data['marital_status']) ? $data['marital_status'] : null,$data['address']??'',$data['phone'],$data['email'],
                $data['religion']??'',$data['spouse_name']??'',$data['children_info']??'',
                $data['father_name']??'',$data['mother_name']??'',$data['company']??'',
                $data['position']??'',!empty($data['emp_start']) ? $data['emp_start'] : null,$data['salary']??'',
                $data['institution']??'',$data['study_period']??'',$data['travel_history']??'',
                $data['emergency_contact_name']??'',$data['emergency_contact_phone']??''
            ]);
            $app_id = $db->lastInsertId();

            // Notify admin
            $html = "<h2>New Dubai Tour Application #$app_id</h2><p><b>Name:</b> {$data['full_name']}<br><b>Email:</b> {$data['email']}<br><b>Phone:</b> {$data['phone']}<br><b>Nationality:</b> {$data['nationality']}</p>";
            send_mail($admin_email, 'BNS Admin', "New Dubai Tour Application #$app_id", $html);
            send_mail($app_email, 'BNS Applications', "New Dubai Tour Application #$app_id", $html);
            // Confirm to applicant
            $conf = "<h2>Application Received!</h2>
            <p>Dear {$data['full_name']},</p>
            <p>Thank you for applying for the BNS Consultancy Dubai Tour Package. We have received your application (Ref: <b>#$app_id</b>) and our team will contact you shortly.</p>
            <p>If you have any urgent questions, feel free to reach out to us:</p>
            <ul>
              <li><b>Email:</b> " . htmlspecialchars($app_email) . "</li>
              <li><b>WhatsApp:</b> +" . htmlspecialchars($whatsapp_num) . "</li>
              <li><b>Call:</b> " . htmlspecialchars($phone_num) . "</li>
            </ul>
            <p>BNS Consultancy Team</p>";
            send_mail($data['email'], $data['full_name'], 'Dubai Tour Application Received — BNS Consultancy', $conf);
            $success = true;
        } catch (Exception $e) {
            $errors[] = '__system__';
        }
    }
}

$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>
<!-- HERO & BODY SECTION -->
<section style="padding:10rem 0 6rem;background:linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 100%);color:#fff;position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;background:radial-gradient(circle at 80% 20%, rgba(0,180,216,0.15) 0%, transparent 50%);pointer-events:none;"></div>
  <div class="container">
    <div style="max-width:800px;margin:0 auto;text-align:center;">
      <h1 class="animate-on-scroll" style="font-size:clamp(2.5rem, 6vw, 3.75rem);font-family:var(--font-head);font-weight:800;line-height:1.1;margin-bottom:1.5rem;">
        Dubai Tour <span style="background:linear-gradient(to right, var(--teal-light), var(--teal));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Package Details</span>
      </h1>
      <p class="lead animate-on-scroll delay-1" style="font-size:clamp(1.1rem, 2vw, 1.25rem);opacity:.9;line-height:1.6;margin-bottom:2.5rem;font-weight:300;">
        Experience the futuristic skyline, world-class entertainment, and luxury shopping of Dubai. Review the requirements and submit your application below.
      </p>
    </div>
  </div>
</section>

<section style="padding:5rem 0;background:#f8f9fa;color:var(--navy);">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start;" class="grid-1">
      <div class="animate-on-scroll">
        <h2 style="font-family:var(--font-head);font-weight:700;margin-bottom:1.5rem;font-size:2rem;color:var(--navy-dark);">Package Inclusions &amp; Requirements</h2>
        <p style="margin-bottom:2rem;line-height:1.7;color:var(--grey-text);">
          Our comprehensive package ensures a hassle-free journey from start to finish. We handle visa processing, flights, hotel reservations, and select tours to make your Dubai experience unforgettable.
        </p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2.5rem;" class="grid-1">
          <?php
          $inclusions = [
            'UAE Tourist Visa (30 Days)',
            'Return Flight Ticket (Accra - Dubai - Accra)',
            '4-Star Hotel Accommodation (5 Nights)',
            'Daily Buffet Breakfast',
            'Desert Safari with BBQ Dinner',
            'Dubai Marina Dhow Cruise with Dinner',
            'Half-Day Dubai City Tour',
            'Airport Transfers in Dubai'
          ];
          foreach ($inclusions as $inc):
          ?>
          <div style="display:flex;align-items:center;gap:.75rem;font-size:.95rem;font-weight:500;"><i class="fas fa-check" style="color:var(--teal);font-size:1.1rem;"></i> <?= $inc ?></div>
          <?php endforeach; ?>
        </div>

        <h3 style="font-family:var(--font-head);font-weight:700;margin-bottom:1rem;font-size:1.4rem;color:var(--navy-dark);">Required Documents</h3>
        <p style="color:var(--grey-text);margin-bottom:1.5rem;font-size:.9rem;">Please ensure you have scans/copies of these ready during follow-up:</p>
        <div style="display:flex;flex-direction:column;gap:.75rem;margin-bottom:2.5rem;">
          <?php
          $reqs = [
            'Bio-data page of passport (valid for at least 6 months)',
            'One recent passport-sized photograph (white background)',
            'Proof of employment / business registration documents',
            'Last 3 months personal bank statement'
          ];
          foreach ($reqs as $f):
          ?>
          <div style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;"><i class="fas fa-check-circle" style="color:var(--teal);"></i> <?= $f ?></div>
          <?php endforeach; ?>
        </div>
        <img src="/assets/images/services/dubai-tour.jpg" alt="Dubai Tour Flyer" style="border-radius:var(--radius-lg);width:100%;height:auto;display:block;" loading="lazy">
      </div>
      <div class="animate-on-scroll delay-2">
        <!-- APPLICATION FORM -->
        <?php if ($success): ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i>
          <div>
            <strong>Application submitted successfully!</strong><br>
            We will contact you within 24 hours to confirm your package details. Check your email for a confirmation.<br><br>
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
          <h3 style="margin-bottom:.25rem;">Apply for Dubai Tour</h3>
          <p style="color:var(--grey-text);font-size:.85rem;margin-bottom:1.5rem;">Fill in the form below — our team will follow up within 24 hours.</p>

          <div class="form-steps-nav" id="stepsNav">
            <div class="step-btn active" id="stepBtn1"><span class="step-num">1</span> Personal</div>
            <div class="step-btn" id="stepBtn2"><span class="step-num">2</span> Background</div>
            <div class="step-btn" id="stepBtn3"><span class="step-num">3</span> Employment</div>
            <div class="step-btn" id="stepBtn4"><span class="step-num">4</span> Emergency</div>
          </div>

          <form method="POST" action="#" id="dubaiForm">
            <!-- Step 1: Personal -->
            <div class="form-step active" id="step1">
              <div class="form-row">
                <div class="form-group"><label>Full Name <span class="req">*</span></label><input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required></div>
                <div class="form-group"><label>Date of Birth <span class="req">*</span></label><input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>" required></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Place of Birth</label><input type="text" name="place_of_birth" class="form-control" value="<?= htmlspecialchars($_POST['place_of_birth'] ?? '') ?>"></div>
                <div class="form-group"><label>Nationality <span class="req">*</span></label><input type="text" name="nationality" class="form-control" value="<?= htmlspecialchars($_POST['nationality'] ?? '') ?>" required></div>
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
                <div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control" value="<?= htmlspecialchars($_POST['religion'] ?? '') ?>"></div>
                <div class="form-group"><label>Phone / WhatsApp <span class="req">*</span></label><input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required></div>
              </div>
              <div class="form-group"><label>Email Address <span class="req">*</span></label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
              <div class="form-group"><label>Residential Address</label><textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea></div>
              <button type="button" class="btn btn-primary w-full" onclick="goStep(2)">Next <i class="fas fa-arrow-right"></i></button>
            </div>

            <!-- Step 2: Family Background -->
            <div class="form-step" id="step2">
              <div class="form-row">
                <div class="form-group"><label>Spouse Name</label><input type="text" name="spouse_name" class="form-control" value="<?= htmlspecialchars($_POST['spouse_name'] ?? '') ?>"></div>
                <div class="form-group"><label>Children Info</label><input type="text" name="children_info" class="form-control" placeholder="Names &amp; ages" value="<?= htmlspecialchars($_POST['children_info'] ?? '') ?>"></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Father's Full Name</label><input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($_POST['father_name'] ?? '') ?>"></div>
                <div class="form-group"><label>Mother's Full Name</label><input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($_POST['mother_name'] ?? '') ?>"></div>
              </div>
              <div class="form-group"><label>Travel History</label><textarea name="travel_history" class="form-control" rows="3" placeholder="List countries you have visited previously..."><?= htmlspecialchars($_POST['travel_history'] ?? '') ?></textarea></div>
              <div style="display:flex;gap:1rem;">
                <button type="button" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);" onclick="goStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary w-full" onclick="goStep(3)">Next <i class="fas fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- Step 3: Employment / Education -->
            <div class="form-step" id="step3">
              <div class="form-row">
                <div class="form-group"><label>Company / Employer</label><input type="text" name="company" class="form-control" value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"></div>
                <div class="form-group"><label>Job Title / Position</label><input type="text" name="position" class="form-control" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>"></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Employment Start Date</label><input type="date" name="emp_start" class="form-control" value="<?= htmlspecialchars($_POST['emp_start'] ?? '') ?>"></div>
                <div class="form-group"><label>Monthly Salary (GHS)</label><input type="text" name="salary" class="form-control" value="<?= htmlspecialchars($_POST['salary'] ?? '') ?>"></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Educational Institution</label><input type="text" name="institution" class="form-control" value="<?= htmlspecialchars($_POST['institution'] ?? '') ?>"></div>
                <div class="form-group"><label>Study Period</label><input type="text" name="study_period" class="form-control" placeholder="e.g. 2015 – 2019" value="<?= htmlspecialchars($_POST['study_period'] ?? '') ?>"></div>
              </div>
              <div style="display:flex;gap:1rem;">
                <button type="button" class="btn btn-outline" style="color:var(--navy);border-color:var(--grey-mid);" onclick="goStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary w-full" onclick="goStep(4)">Next <i class="fas fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- Step 4: Emergency Contact & Submit -->
            <div class="form-step" id="step4">
              <div class="form-row">
                <div class="form-group"><label>Emergency Contact Name</label><input type="text" name="emergency_contact_name" class="form-control" value="<?= htmlspecialchars($_POST['emergency_contact_name'] ?? '') ?>"></div>
                <div class="form-group"><label>Emergency Contact Phone</label><input type="tel" name="emergency_contact_phone" class="form-control" value="<?= htmlspecialchars($_POST['emergency_contact_phone'] ?? '') ?>"></div>
              </div>
              <div style="background:var(--off-white);border-radius:var(--radius-md);padding:1rem;font-size:.82rem;color:var(--grey-text);margin-bottom:1.25rem;">
                <i class="fas fa-info-circle" style="color:var(--teal);"></i> By submitting this form, you confirm that all information provided is accurate and consent to BNS Consultancy processing your application.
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
  </div>
</section>

<script>
function goStep(n) {
  document.querySelectorAll('.form-step').forEach((s,i) => s.classList.toggle('active', i+1===n));
  document.querySelectorAll('.step-btn').forEach((b,i) => {
    b.classList.toggle('active', i+1===n);
    b.classList.toggle('done', i+1<n);
  });
  document.getElementById('dubaiForm').scrollIntoView({behavior:'smooth',block:'start'});
}
</script>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
