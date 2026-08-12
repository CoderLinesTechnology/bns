<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
require_once __DIR__ . '/../../includes/media.php';
admin_start_session();
admin_check_auth();
if (!can('manage_media') && !can('edit_pages')) {
    http_response_code(403);
    include __DIR__ . '/../403.php';
    exit;
}

$notice = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Security check failed — please try again.';
    } elseif (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        if (media_delete($id)) {
            log_action('DeleteMedia', 'media', $id, 'Deleted media #' . $id);
            $notice = 'Image deleted.';
        } else {
            $error = 'That image could not be deleted.';
        }
    } elseif (isset($_FILES['images'])) {
        $saved  = [];
        $errs   = [];
        $files  = $_FILES['images'];
        for ($i = 0, $n = count($files['name']); $i < $n; $i++) {
            $res = media_store([
                'name'     => $files['name'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ], (int)$_SESSION['admin_id']);
            if ($res['ok']) $saved[] = $res['path'];
            else            $errs[]  = $res['error'];
        }
        if ($saved) {
            log_action('UploadMedia', 'media', 0, count($saved) . ' file(s): ' . implode(', ', $saved));
            $notice = count($saved) . ' image(s) uploaded.';
        }
        if ($errs) $error = implode(' ', $errs);
    }
}

$items = media_list(500);
$writable = is_dir(media_dir()) ? is_writable(media_dir()) : is_writable(dirname(media_dir()));

$admin_page_title = 'Media Library';
$admin_page_sub   = 'Images available to the page and blog editors.';
$admin_extra_css  = '<link rel="stylesheet" href="/assets/css/editor.css">';
include __DIR__ . '/../header.php';
?>
<?php if ($notice): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($notice) ?></div><?php endif; ?>
<?php if ($error): ?><div class="aalert aalert-error mb-2"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (!$writable): ?>
<div class="aalert aalert-warning mb-2">
  <i class="fas fa-triangle-exclamation"></i>
  The <code>uploads/</code> folder is not writable, so uploads will fail. Create it next to
  <code>index.php</code> and give it write permission (<code>chmod 755 uploads</code>).
</div>
<?php endif; ?>

<div class="acard mb-2">
  <div class="acard-header"><h3><i class="fas fa-upload"></i> Upload Images</h3></div>
  <div class="acard-body">
    <form method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="aform-group">
        <label>Choose one or more images</label>
        <input type="file" name="images[]" accept="image/*" multiple class="aform-control" required>
        <span class="text-muted text-sm">JPG, PNG, GIF or WebP. Up to 5 MB each.</span>
      </div>
      <button type="submit" class="abtn abtn-primary"><i class="fas fa-cloud-arrow-up"></i> Upload</button>
    </form>
  </div>
</div>

<div class="acard">
  <div class="acard-header">
    <h3><i class="fas fa-images"></i> Library</h3>
    <span class="text-muted text-sm"><?= count($items) ?> image(s)</span>
  </div>
  <div class="acard-body">
    <?php if (!$items): ?>
      <div class="empty-state">
        <i class="fas fa-image"></i>
        <p>No images uploaded yet.</p>
      </div>
    <?php else: ?>
      <div class="bns-media-grid" style="padding:0;">
        <?php foreach ($items as $it): ?>
        <div class="bns-media-item" style="cursor:default;">
          <img src="<?= htmlspecialchars($it['path']) ?>" alt="">
          <span title="<?= htmlspecialchars($it['original_name'] ?? $it['filename']) ?>">
            <?= htmlspecialchars($it['original_name'] ?? $it['filename']) ?>
          </span>
          <div style="display:flex;gap:.3rem;padding:0 .5rem .5rem;">
            <input type="text" class="aform-control" readonly value="<?= htmlspecialchars($it['path']) ?>"
                   onclick="this.select()" style="font-size:.65rem;padding:.25rem .4rem;">
            <form method="POST" onsubmit="return confirm('Delete this image? Any page still using it will show a broken image.');">
              <?= csrf_field() ?>
              <input type="hidden" name="delete_id" value="<?= (int)$it['id'] ?>">
              <button type="submit" class="abtn abtn-danger abtn-sm" title="Delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
