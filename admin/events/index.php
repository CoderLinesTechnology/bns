<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/logger.php';
admin_start_session();
admin_check_auth();
$db = get_db();

// Save event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_event'])) {
    $id    = (int)($_POST['event_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $date  = $_POST['event_date'] ?? '';
    $loc   = trim($_POST['location'] ?? '');
    $pub   = isset($_POST['is_published']) ? 1 : 0;
    if ($id) {
        $db->prepare("UPDATE events SET title=?,description=?,event_date=?,location=?,is_published=? WHERE id=?")
           ->execute([$title,$desc,$date,$loc,$pub,$id]);
        log_action('EditEvent','events',$id,"Updated: $title");
    } else {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/','-',$title)) . '-' . time();
        $db->prepare("INSERT INTO events(title,slug,description,event_date,location,is_published) VALUES(?,?,?,?,?,?)")
           ->execute([$title,$slug,$desc,$date,$loc,$pub]);
        log_action('NewEvent','events',$db->lastInsertId(),"Created: $title");
    }
    header('Location: /admin/events/index.php?saved=1');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event'])) {
    $db->prepare("DELETE FROM events WHERE id=?")->execute([(int)$_POST['event_id']]);
    header('Location: /admin/events/index.php?deleted=1');
    exit;
}

$edit_event = null;
if (!empty($_GET['edit'])) { $s = $db->prepare("SELECT * FROM events WHERE id=? LIMIT 1"); $s->execute([(int)$_GET['edit']]); $edit_event = $s->fetch(); }
$events = $db->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll();
$admin_page_title = 'Events';
include __DIR__ . '/../header.php';
?>
<?php if (!empty($_GET['saved'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Event saved.</div><?php endif; ?>
<?php if (!empty($_GET['deleted'])): ?><div class="aalert aalert-success mb-2"><i class="fas fa-check-circle"></i> Event deleted.</div><?php endif; ?>

<div class="grid-2a" style="align-items:start;">
  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-<?= $edit_event ? 'edit' : 'plus' ?>"></i> <?= $edit_event ? 'Edit Event' : 'New Event' ?></h3>
      <?php if ($edit_event): ?><a href="?" class="abtn abtn-outline abtn-sm"><i class="fas fa-plus"></i> New</a><?php endif; ?>
    </div>
    <div class="acard-body">
      <form method="POST">
        <input type="hidden" name="event_id" value="<?= $edit_event['id'] ?? 0 ?>">
        <div class="aform-group"><label>Event Title <span class="req">*</span></label><input type="text" name="title" class="aform-control" value="<?= htmlspecialchars($edit_event['title']??'') ?>" required></div>
        <div class="aform-group"><label>Date &amp; Time <span class="req">*</span></label><input type="datetime-local" name="event_date" class="aform-control" value="<?= $edit_event ? date('Y-m-d\TH:i',strtotime($edit_event['event_date'])) : '' ?>" required></div>
        <div class="aform-group"><label>Location</label><input type="text" name="location" class="aform-control" placeholder="e.g. BNS Office, Takoradi" value="<?= htmlspecialchars($edit_event['location']??'') ?>"></div>
        <div class="aform-group"><label>Description</label><textarea name="description" class="aform-control" rows="4"><?= htmlspecialchars($edit_event['description']??'') ?></textarea></div>
        <div class="aform-group" style="display:flex;align-items:center;gap:.6rem;">
          <input type="checkbox" name="is_published" id="ep" value="1" style="width:auto;" <?= ($edit_event['is_published']??0)?'checked':'' ?>>
          <label for="ep" style="margin:0;font-weight:500;">Publish event</label>
        </div>
        <button name="save_event" type="submit" class="abtn abtn-primary w-full"><i class="fas fa-save"></i> Save Event</button>
      </form>
    </div>
  </div>

  <div class="acard">
    <div class="acard-header"><h3><i class="fas fa-calendar-alt"></i> All Events</h3></div>
    <?php if (empty($events)): ?>
    <div class="empty-state"><i class="fas fa-calendar-times"></i><p>No events yet.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Date</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($events as $ev): ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($ev['title']) ?></td>
            <td class="text-sm"><?= date('M j, Y g:iA', strtotime($ev['event_date'])) ?></td>
            <td class="text-sm text-muted"><?= htmlspecialchars($ev['location'] ?: '—') ?></td>
            <td><span class="badge badge-<?= $ev['is_published'] ? 'approved' : 'reviewed' ?>"><?= $ev['is_published'] ? 'Live' : 'Draft' ?></span></td>
            <td><div style="display:flex;gap:.4rem;">
              <a href="?edit=<?= $ev['id'] ?>" class="abtn abtn-outline abtn-sm"><i class="fas fa-edit"></i></a>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                <button name="delete_event" type="submit" class="abtn abtn-danger abtn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </div></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
