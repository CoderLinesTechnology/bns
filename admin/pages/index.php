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
        // Only touch them when they were actually submitted: a POST that carries
        // just repeater rows must not wipe the page title.
        $stmt = $db->prepare("SELECT id, title, meta_desc FROM site_pages WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch();

        $title = array_key_exists('title', $_POST)
            ? trim($_POST['title'])
            : (string)($row['title'] ?? $registry[$slug]['label']);
        $meta = array_key_exists('meta_desc', $_POST)
            ? trim($_POST['meta_desc'])
            : (string)($row['meta_desc'] ?? '');

        // An empty title would render a blank browser tab, so fall back to the
        // page's name rather than saving nothing.
        if ($title === '') $title = (string)($row['title'] ?? '') ?: $registry[$slug]['label'];

        if ($row) {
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

        // Repeaters. The browser submits rep[name][row][field] with arbitrary row
        // keys (new rows get a "new_*" key), so renumber them 1..n in the order
        // they were posted and record the resulting count.
        foreach ($registry[$slug]['repeaters'] ?? [] as $rname => $rdef) {
            if (!isset($_POST['rep'][$rname])) continue;

            $rows = $_POST['rep'][$rname];
            if (!is_array($rows)) continue;

            $max   = (int)($rdef['max'] ?? 50);
            $index = 0;

            foreach ($rows as $row) {
                if (!is_array($row) || $index >= $max) continue;

                // Drop a row the admin blanked out entirely.
                $key_field = $rdef['key_field'] ?? null;
                if ($key_field !== null && trim((string)($row[$key_field] ?? '')) === '') {
                    $has_content = false;
                    foreach ($rdef['fields'] as $f => $fdef) {
                        if (trim((string)($row[$f] ?? '')) !== '') { $has_content = true; break; }
                    }
                    if (!$has_content) continue;
                }

                $index++;
                foreach ($rdef['fields'] as $field => $fdef) {
                    $value = sanitize_block_value($fdef['type'] ?? 'text', (string)($row[$field] ?? ''));
                    $upsert->execute([$slug, "$rname.$index.$field", $value, $_SESSION['admin_id'] ?? null]);
                }
            }

            $upsert->execute([$slug, "$rname.__count", (string)$index, $_SESSION['admin_id'] ?? null]);
            $changed++;

            // Clear rows left over from a longer previous list.
            $stale = $db->prepare(
                "DELETE FROM page_blocks
                 WHERE page_slug = ? AND block_key REGEXP ?
                   AND CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(block_key, '.', 2), '.', -1) AS UNSIGNED) > ?"
            );
            $stale->execute([$slug, '^' . preg_quote($rname, '/') . '\\.[0-9]+\\.', $index]);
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

<div class="bns-pages-layout">

  <!-- PAGE LIST -->
  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-file-alt"></i> Pages</h3></div>
    <div class="acard-body" style="padding:.5rem;">
      <div class="bns-page-list">
        <?php foreach ($registry as $s => $p): ?>
        <a href="?page=<?= urlencode($s) ?>" class="bns-page-link <?= $s === $slug ? 'is-active' : '' ?>">
          <i class="fas fa-<?= $s === $slug ? 'circle-dot' : 'circle' ?>"></i>
          <span class="label"><?= htmlspecialchars($p['label']) ?></span>
          <?php if (!empty($counts[$s])): ?>
          <span class="bns-page-count" title="<?= (int)$counts[$s] ?> field(s) changed from the original"><?= (int)$counts[$s] ?></span>
          <?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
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
          <?php elseif ($def['type'] === 'lines'): ?>
            <textarea id="<?= $id ?>" name="block[<?= htmlspecialchars($key) ?>]"
                      class="aform-control bns-lines" rows="5"
                      placeholder="One item per line"><?= htmlspecialchars($value) ?></textarea>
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

        <?php
        /* Repeaters attached to this group: a list the admin can grow and shrink. */
        foreach ($page['repeaters'] ?? [] as $rname => $rdef):
            if (($rdef['group'] ?? null) !== $group_name) continue;
            $items = repeater_count($slug, $rname);
        ?>
        <div class="bns-repeater" data-repeater="<?= htmlspecialchars($rname) ?>"
             data-item-label="<?= htmlspecialchars($rdef['item_label'] ?? 'Item') ?>"
             data-max="<?= (int)($rdef['max'] ?? 50) ?>">
          <div class="bns-repeater-head">
            <h5><i class="fas fa-layer-group"></i> <?= htmlspecialchars($rdef['label']) ?>
              <span class="bns-repeater-count"><?= $items ?></span>
            </h5>
            <button type="button" class="abtn abtn-primary abtn-sm" data-action="add-item">
              <i class="fas fa-plus"></i> Add <?= htmlspecialchars(strtolower($rdef['item_label'] ?? 'item')) ?>
            </button>
          </div>

          <div class="bns-repeater-items">
            <?php for ($ri = 1; $ri <= $items; $ri++): ?>
            <div class="bns-repeater-item">
              <div class="bns-repeater-item-head">
                <span class="bns-repeater-handle"><i class="fas fa-grip-vertical"></i></span>
                <strong class="bns-repeater-title"><?= htmlspecialchars($rdef['item_label'] ?? 'Item') ?> <span class="num"><?= $ri ?></span></strong>
                <button type="button" class="abtn abtn-danger abtn-sm" data-action="remove-item" title="Remove this card">
                  <i class="fas fa-trash"></i> Remove
                </button>
              </div>
              <?php foreach ($rdef['fields'] as $field => $fdef):
                    $rval = repeater_raw($slug, $rname, $ri, $field);
                    $rid  = "r_{$rname}_{$ri}_{$field}";
              ?>
              <div class="bns-block-field">
                <label for="<?= $rid ?>"><?= htmlspecialchars($fdef['label']) ?></label>
                <?php if (($fdef['type'] ?? 'text') === 'image'): ?>
                  <div class="bns-imgfield">
                    <div class="bns-imgfield-preview is-empty"><span>No image</span></div>
                    <div class="bns-imgfield-body">
                      <input type="text" id="<?= $rid ?>" name="rep[<?= htmlspecialchars($rname) ?>][<?= $ri ?>][<?= htmlspecialchars($field) ?>]"
                             class="aform-control" value="<?= htmlspecialchars($rval) ?>" placeholder="/uploads/example.jpg">
                      <div class="bns-imgfield-actions">
                        <button type="button" class="abtn abtn-primary abtn-sm" data-action="choose"><i class="fas fa-images"></i> Choose image</button>
                        <button type="button" class="abtn abtn-outline abtn-sm" data-action="clear"><i class="fas fa-xmark"></i> Clear</button>
                      </div>
                    </div>
                  </div>
                <?php elseif (($fdef['type'] ?? 'text') === 'rich'): ?>
                  <textarea id="<?= $rid ?>" data-rich name="rep[<?= htmlspecialchars($rname) ?>][<?= $ri ?>][<?= htmlspecialchars($field) ?>]"
                            class="aform-control" rows="6"><?= htmlspecialchars($rval) ?></textarea>
                <?php elseif (($fdef['type'] ?? 'text') === 'lines'): ?>
                  <textarea id="<?= $rid ?>" name="rep[<?= htmlspecialchars($rname) ?>][<?= $ri ?>][<?= htmlspecialchars($field) ?>]"
                            class="aform-control bns-lines" rows="4"
                            placeholder="One item per line"><?= htmlspecialchars($rval) ?></textarea>
                <?php elseif (mb_strlen($rval) > 90): ?>
                  <textarea id="<?= $rid ?>" name="rep[<?= htmlspecialchars($rname) ?>][<?= $ri ?>][<?= htmlspecialchars($field) ?>]"
                            class="aform-control" rows="2"><?= htmlspecialchars($rval) ?></textarea>
                <?php else: ?>
                  <input type="text" id="<?= $rid ?>" name="rep[<?= htmlspecialchars($rname) ?>][<?= $ri ?>][<?= htmlspecialchars($field) ?>]"
                         class="aform-control" value="<?= htmlspecialchars($rval) ?>">
                <?php endif; ?>
                <?php if (!empty($fdef['hint'])): ?><span class="bns-hint"><?= $fdef['hint'] ?></span><?php endif; ?>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endfor; ?>
          </div>

          <p class="bns-hint">
            Removing a card here only takes it off the page — the photo stays in your Media Library.
          </p>

          <!-- Blank row cloned by the "Add" button. __IDX__ is replaced with a unique key. -->
          <template data-repeater-template>
            <div class="bns-repeater-item is-new">
              <div class="bns-repeater-item-head">
                <span class="bns-repeater-handle"><i class="fas fa-grip-vertical"></i></span>
                <strong class="bns-repeater-title"><?= htmlspecialchars($rdef['item_label'] ?? 'Item') ?> <span class="num"></span></strong>
                <button type="button" class="abtn abtn-danger abtn-sm" data-action="remove-item"><i class="fas fa-trash"></i> Remove</button>
              </div>
              <?php foreach ($rdef['fields'] as $field => $fdef): ?>
              <div class="bns-block-field">
                <label><?= htmlspecialchars($fdef['label']) ?></label>
                <?php if (($fdef['type'] ?? 'text') === 'image'): ?>
                  <div class="bns-imgfield">
                    <div class="bns-imgfield-preview is-empty"><span>No image</span></div>
                    <div class="bns-imgfield-body">
                      <input type="text" name="rep[<?= htmlspecialchars($rname) ?>][__IDX__][<?= htmlspecialchars($field) ?>]"
                             class="aform-control" value="" placeholder="/uploads/example.jpg">
                      <div class="bns-imgfield-actions">
                        <button type="button" class="abtn abtn-primary abtn-sm" data-action="choose"><i class="fas fa-images"></i> Choose image</button>
                        <button type="button" class="abtn abtn-outline abtn-sm" data-action="clear"><i class="fas fa-xmark"></i> Clear</button>
                      </div>
                    </div>
                  </div>
                <?php elseif (($fdef['type'] ?? 'text') === 'rich'): ?>
                  <textarea data-rich name="rep[<?= htmlspecialchars($rname) ?>][__IDX__][<?= htmlspecialchars($field) ?>]"
                            class="aform-control" rows="6"></textarea>
                <?php elseif (($fdef['type'] ?? 'text') === 'lines'): ?>
                  <textarea name="rep[<?= htmlspecialchars($rname) ?>][__IDX__][<?= htmlspecialchars($field) ?>]"
                            class="aform-control bns-lines" rows="4" placeholder="One item per line"></textarea>
                <?php else: ?>
                  <input type="text" name="rep[<?= htmlspecialchars($rname) ?>][__IDX__][<?= htmlspecialchars($field) ?>]"
                         class="aform-control" value="">
                <?php endif; ?>
                <?php if (!empty($fdef['hint'])): ?><span class="bns-hint"><?= $fdef['hint'] ?></span><?php endif; ?>
              </div>
              <?php endforeach; ?>
            </div>
          </template>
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
