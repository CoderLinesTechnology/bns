<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();
require_permission('edit_settings');

$db = get_db();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $val) {
        if ($key === 'csrf') continue;
        $stmt = $db->prepare("INSERT INTO site_settings (setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?");
        $stmt->execute([$key, trim($val), trim($val)]);
    }
    log_action('EditSettings','site_settings',0,'Site settings updated.');
    $msg = 'success';
}
$settings_rows = $db->query("SELECT setting_key,setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);

$admin_page_title = 'Site Settings';
include __DIR__ . '/../header.php';
$fields = [
  'General' => [['site_name','Site Name','text'],['tagline','Tagline','text'],['site_email','Contact Email','email'],['admin_email','Admin Notification Email','email']],
  'Contact' => [['phone_gh','Ghana Phone','text'],['phone_uk','UK Phone','text'],['whatsapp','WhatsApp Number (digits only)','text'],['address','Office Address','textarea']],
  'Social Media' => [['facebook_url','Facebook URL','text'],['instagram_url','Instagram URL','text'],['twitter_url','Twitter URL','text']],
  'Integrations' => [['gemini_api_key','Gemini API Key','password']],
];
?>
<?php if ($msg === 'success'): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Settings saved successfully.</div><?php endif; ?>
<div class="acard">
  <div class="acard-header"><h3><i class="fas fa-sliders-h"></i> Site Settings</h3></div>
  <div class="acard-body">
    <form method="POST">
      <?php foreach ($fields as $section => $items): ?>
      <h4 style="margin:1.25rem 0 .75rem;padding-bottom:.5rem;border-bottom:1px solid var(--a-border);font-family:var(--a-font-head);"><?= $section ?></h4>
      <div class="aform-row">
        <?php foreach ($items as [$key, $label, $type]): ?>
        <div class="aform-group">
          <label><?= htmlspecialchars($label) ?></label>
          <?php $val = htmlspecialchars($settings_rows[$key] ?? ''); ?>
          <?php if ($type === 'textarea'): ?>
          <textarea name="<?= $key ?>" class="aform-control" rows="2"><?= $val ?></textarea>
          <?php else: ?>
          <input type="<?= $type ?>" name="<?= $key ?>" class="aform-control" value="<?= $val ?>">
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <button type="submit" class="abtn abtn-primary abtn-lg mt-2"><i class="fas fa-save"></i> Save All Settings</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
