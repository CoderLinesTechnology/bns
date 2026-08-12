<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
require_once __DIR__ . '/../../includes/blocks.php';
admin_start_session();
admin_check_auth();
require_permission('edit_pages');
$db = get_db();

$registry = block_registry();
$notice   = '';
$error    = '';

/* ------------------------------------------------------------------ save */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $slug = (string)($_POST['page_slug'] ?? '');

    if (!csrf_verify()) {
        $error = 'Security check failed — please try again.';
    } elseif (!isset($registry[$slug])) {
        $error = 'Unknown page.';
    } else {
        // SEO fields live in site_pages, alongside the slug the public page loads.
        $title = trim($_POST['title'] ?? '');
        $meta  = trim($_POST['meta_desc'] ?? '');
        $stmt  = $db->prepare("SELECT id FROM site_pages WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        if ($row = $stmt->fetch()) {
            $db->prepare("UPDATE site_pages SET title=?, meta_desc=?, updated_by=? WHERE id=?")
               ->execute([$title, $meta, $_SESSION['admin_id'] ?? null, $row['id']]);
        } else {
            $db->prepare("INSERT INTO site_pages (slug, title, meta_desc, updated_by) VALUES (?,?,?,?)")
               ->execute([$slug, $title, $meta, $_SESSION['admin_id'] ?? null]);
        }

        // Content blocks. Anything matching the shipped default is stored as
        // "no row" so the site keeps tracking the original copy.
        $posted  = $_POST['block'] ?? [];
        $changed = 0;
        $upsert  = $db->prepare(
            "INSERT INTO page_blocks (page_slug, block_key, block_value, updated_by)
             VALUES (?,?,?,?)
             ON DUPLICATE KEY UPDATE block_value = VALUES(block_value), updated_by = VALUES(updated_by)"
        );
        $delete = $db->prepare("DELETE FROM page_blocks WHERE page_slug = ? AND block_key = ?");

        foreach ($registry[$slug]['groups'] as $fields) {
            foreach ($fields as $key => $def) {
                if (!array_key_exists($key, $posted)) continue;

                $value   = sanitize_block_value($def['type'], (string)$posted[$key]);
                $default = (string)($def['default'] ?? '');

                if ($value === $default) {
                    $delete->execute([$slug, $key]);
                } else {
                    $upsert->execute([$slug, $key, $value, $_SESSION['admin_id'] ?? null]);
                    $changed++;
                }
            }
        }

        log_action('EditPage', 'site_pages', 0, "Updated \"{$registry[$slug]['label']}\" ($changed customised block(s))");
        header('Location: /admin/pages/index.php?page=' . urlencode($slug) . '&saved=1');
        exit;
    }
}

/* ------------------------------------------------------------------ read */

$slug = (string)($_GET['page'] ?? $_POST['page_slug'] ?? '');
if (!isset($registry[$slug])) $slug = array_key_first($registry);
$page = $registry[$slug];

$stmt = $db->prepare("SELECT * FROM site_pages WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$seo = $stmt->fetch() ?: ['title' => $page['label'], 'meta_desc' => '', 'updated_at' => null];

// Which blocks currently differ from what shipped, for the "Edited" badges.
$customised = [];
try {
    $s = $db->prepare("SELECT block_key FROM page_blocks WHERE page_slug = ?");
    $s->execute([$slug]);
    $customised = array_flip($s->fetchAll(PDO::FETCH_COLUMN));
} catch (Exception $e) {}

$counts = [];
try {
    foreach ($db->query("SELECT page_slug, COUNT(*) c FROM page_blocks GROUP BY page_slug")->fetchAll() as $r) {
        $counts[$r['page_slug']] = (int)$r['c'];
    }
} catch (Exception $e) {}

$admin_page_title = 'Pages';
$admin_page_sub   = 'Edit the text and images on every page of the public site.';
$admin_extra_css  = '<link rel="stylesheet" href="/assets/css/editor.css">';
$admin_extra_js   = '<script src="/assets/js/editor.js"></script>';
include __DIR__ . '/../header.php';
?>
<?php if (!empty($_GET['saved'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Page saved. <a href="<?= htmlspecialchars($page['url']) ?>" target="_blank" style="color:inherit;text-decoration:underline;">View it on the site</a>.</div><?php endif; ?>
<?php if ($error): ?><div class="aalert aalert-error mb-2"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="grid-2a" style="align-items:start;grid-template-columns:260px 1fr;">

  <!-- PAGE LIST -->
  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-file-alt"></i> Pages</h3></div>
    <div class="acard-body" style="padding:.5rem;">
      <?php foreach ($registry as $s => $p): ?>
      <a href="?page=<?= urlencode($s) ?>"
         class="nav-item <?= $s === $slug ? 'active' : '' ?>"
         style="display:flex;align-items:center;gap:.5rem;margin-bottom:.15rem;">
        <i class="fas fa-<?= $s === $slug ? 'circle-dot' : 'circle' ?>" style="font-size:.5rem;"></i>
        <span style="flex:1;"><?= htmlspecialchars($p['label']) ?></span>
        <?php if (!empty($counts[$s])): ?>
        <span title="<?= (int)$counts[$s] ?> field(s) changed from the original"
              style="background:var(--a-teal);color:#fff;font-size:.6rem;font-weight:700;padding:.05rem .35rem;border-radius:999px;"><?= (int)$counts[$s] ?></span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- EDITOR -->
  <form method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="page_slug" value="<?= htmlspecialchars($slug) ?>">

    <div class="acard mb-2">
      <div class="acard-header">
        <h3><i class="fas fa-pen-to-square"></i> <?= htmlspecialchars($page['label']) ?></h3>
        <div class="flex-gap">
          <a href="<?= htmlspecialchars($page['url']) ?>" target="_blank" class="abtn abtn-outline abtn-sm">
            <i class="fas fa-external-link-alt"></i> View page
          </a>
          <button name="save_page" type="submit" class="abtn abtn-primary abtn-sm">
            <i class="fas fa-save"></i> Save changes
          </button>
        </div>
      </div>
      <div class="acard-body">
        <p class="text-muted text-sm mb-2">
          Edit any field below and press <strong>Save changes</strong>. Use the
          <i class="fas fa-rotate-left"></i> button beside a field to put the original
          wording back.
          <?php if ($seo['updated_at']): ?>
            Last saved <?= date('M j, Y \a\t g:ia', strtotime($seo['updated_at'])) ?>.
          <?php endif; ?>
        </p>

        <div class="bns-block-group">
          <h4><i class="fas fa-magnifying-glass"></i> Search engine listing</h4>
          <div class="aform-row">
            <div class="aform-group">
              <label>Browser / tab title</label>
              <input type="text" name="title" class="aform-control" value="<?= htmlspecialchars($seo['title'] ?? '') ?>">
            </div>
            <div class="aform-group">
              <label>Meta description</label>
              <input type="text" name="meta_desc" class="aform-control" maxlength="500"
                     placeholder="Shown under the title in Google — keep under 160 characters"
                     value="<?= htmlspecialchars($seo['meta_desc'] ?? '') ?>">
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php foreach ($page['groups'] as $group_name => $fields): ?>
    <div class="acard mb-2">
      <div class="acard-header"><h3><i class="fas fa-layer-group"></i> <?= htmlspecialchars($group_name) ?></h3></div>
      <div class="acard-body">
        <?php foreach ($fields as $key => $def):
              $value   = block_raw($slug, $key);
              $default = (string)($def['default'] ?? '');
              $edited  = isset($customised[$key]);
              $id      = 'f_' . preg_replace('/[^a-z0-9]+/i', '_', $key);
        ?>
        <div class="bns-block-field">
          <label for="<?= $id ?>">
            <?= htmlspecialchars($def['label']) ?>
            <?php if ($edited): ?><span class="bns-modified">Edited</span><?php endif; ?>
            <button type="button" class="abtn abtn-outline abtn-sm" style="float:right;padding:.1rem .45rem;"
                    title="Put the original wording back"
                    data-reset-for="<?= $id ?>"
                    data-default="<?= htmlspecialchars($default) ?>">
              <i class="fas fa-rotate-left"></i>
            </button>
          </label>

          <?php if ($def['type'] === 'image'): ?>
            <div class="bns-imgfield">
              <div class="bns-imgfield-preview is-empty"><span>No image</span></div>
              <div class="bns-imgfield-body">
                <input type="text" id="<?= $id ?>" name="block[<?= htmlspecialchars($key) ?>]"
                       class="aform-control" value="<?= htmlspecialchars($value) ?>"
                       placeholder="/uploads/example.jpg">
                <div class="bns-imgfield-actions">
                  <button type="button" class="abtn abtn-primary abtn-sm" data-action="choose">
                    <i class="fas fa-images"></i> Choose image
                  </button>
                  <button type="button" class="abtn abtn-outline abtn-sm" data-action="clear">
                    <i class="fas fa-xmark"></i> Clear
                  </button>
                </div>
              </div>
            </div>
          <?php elseif ($def['type'] === 'rich'): ?>
            <textarea id="<?= $id ?>" name="block[<?= htmlspecialchars($key) ?>]" data-rich
                      class="aform-control" rows="10"><?= htmlspecialchars($value) ?></textarea>
          <?php else: ?>
            <?php $long = mb_strlen($value) > 90; ?>
            <?php if ($long): ?>
              <textarea id="<?= $id ?>" name="block[<?= htmlspecialchars($key) ?>]"
                        class="aform-control" rows="3"><?= htmlspecialchars($value) ?></textarea>
            <?php else: ?>
              <input type="text" id="<?= $id ?>" name="block[<?= htmlspecialchars($key) ?>]"
                     class="aform-control" value="<?= htmlspecialchars($value) ?>">
            <?php endif; ?>
          <?php endif; ?>

          <?php if (!empty($def['hint'])): ?>
          <span class="bns-hint"><?= $def['hint'] ?></span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="flex-gap mb-3">
      <button name="save_page" type="submit" class="abtn abtn-primary abtn-lg">
        <i class="fas fa-save"></i> Save changes
      </button>
      <a href="<?= htmlspecialchars($page['url']) ?>" target="_blank" class="abtn abtn-outline abtn-lg">
        <i class="fas fa-external-link-alt"></i> View page
      </a>
    </div>
  </form>
</div>

<script>
// "Restore original" — drops the shipped wording back into the field. Saving then
// removes the override row, so the field goes back to tracking the original.
document.querySelectorAll('[data-reset-for]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var el = document.getElementById(btn.dataset.resetFor);
    if (!el) return;
    el.value = btn.dataset.default || '';
    el.dispatchEvent(new Event('change'));
    // Rich text fields mirror into a contenteditable area.
    var wrap = el.closest('.bns-rte');
    if (wrap) {
      var area = wrap.querySelector('.bns-rte-area');
      if (area) area.innerHTML = el.value;
    }
  });
});
</script>
<?php include __DIR__ . '/../footer.php'; ?>
