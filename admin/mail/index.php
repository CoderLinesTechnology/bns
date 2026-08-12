<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();
require_permission('configure_mail');
$db = get_db();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail_keys = [
        'smtp_host' => 'smtp_host',
        'smtp_port' => 'smtp_port',
        'smtp_user' => 'smtp_user',
        'smtp_pass' => 'smtp_pass',
        'smtp_from' => 'from_email',
        'smtp_from_name' => 'from_name',
        'smtp_encryption' => 'smtp_secure'
    ];
    foreach ($mail_keys as $post_key => $db_key) {
        $val = trim($_POST[$post_key] ?? '');
        $db->prepare("INSERT INTO mail_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?")->execute([$db_key,$val,$val]);
    }
    log_action('MailSettings','mail_settings',0,'Mail settings updated.');
    $msg = 'success';
}

$settings_rows = $db->query("SELECT setting_key,setting_value FROM mail_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$settings = [
    'smtp_host' => $settings_rows['smtp_host'] ?? '',
    'smtp_port' => $settings_rows['smtp_port'] ?? '587',
    'smtp_user' => $settings_rows['smtp_user'] ?? '',
    'smtp_pass' => $settings_rows['smtp_pass'] ?? '',
    'smtp_from' => $settings_rows['from_email'] ?? '',
    'smtp_from_name' => $settings_rows['from_name'] ?? 'BNS Consultancy',
    'smtp_encryption' => $settings_rows['smtp_secure'] ?? 'tls',
];

$admin_page_title = 'Mail Settings';
include __DIR__ . '/../header.php';
?>
<?php if ($msg === 'success'): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Mail settings saved.</div><?php endif; ?>

<div class="acard" style="max-width:680px;">
  <div class="acard-header">
    <h3><i class="fas fa-cog"></i> SMTP Mail Configuration</h3>
  </div>
  <div class="acard-body">
    <div class="aalert aalert-info mb-2">
      <i class="fas fa-info-circle"></i>
      Configure your SMTP server for sending email notifications. We recommend using Gmail (App Password), Mailgun, or SendGrid.
    </div>
    <form method="POST">
      <div class="aform-row">
        <div class="aform-group"><label>SMTP Host</label><input type="text" name="smtp_host" class="aform-control" placeholder="smtp.gmail.com" value="<?= htmlspecialchars($settings['smtp_host']??'') ?>"></div>
        <div class="aform-group"><label>SMTP Port</label><input type="text" name="smtp_port" class="aform-control" placeholder="587" value="<?= htmlspecialchars($settings['smtp_port']??'587') ?>"></div>
      </div>
      <div class="aform-row">
        <div class="aform-group"><label>SMTP Username</label><input type="text" name="smtp_user" class="aform-control" placeholder="your@gmail.com" value="<?= htmlspecialchars($settings['smtp_user']??'') ?>"></div>
        <div class="aform-group"><label>SMTP Password / App Password</label><input type="password" name="smtp_pass" class="aform-control" value="<?= htmlspecialchars($settings['smtp_pass']??'') ?>"></div>
      </div>
      <div class="aform-row">
        <div class="aform-group"><label>From Email</label><input type="email" name="smtp_from" class="aform-control" placeholder="noreply@bnsconsultancy.com" value="<?= htmlspecialchars($settings['smtp_from']??'') ?>"></div>
        <div class="aform-group"><label>From Name</label><input type="text" name="smtp_from_name" class="aform-control" placeholder="BNS Consultancy" value="<?= htmlspecialchars($settings['smtp_from_name']??'BNS Consultancy') ?>"></div>
      </div>
      <div class="aform-group"><label>Encryption</label>
        <select name="smtp_encryption" class="aform-control">
          <?php foreach(['tls'=>'TLS (recommended)','ssl'=>'SSL',''=>'None'] as $val => $lbl): ?>
          <option value="<?= $val ?>" <?= ($settings['smtp_encryption']??'tls')===$val?'selected':'' ?>><?= $lbl ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="abtn abtn-primary abtn-lg mt-2"><i class="fas fa-save"></i> Save Mail Settings</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
