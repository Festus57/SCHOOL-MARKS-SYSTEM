<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

// POST actions before any output
if (isset($_POST['save'])) {
    $title   = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $type    = $_POST['type'];
    $target  = $_POST['target'];
    $aid     = spms_admin()['id'];
    if ($title && $content) {
        mysqli_query($conn,"INSERT INTO spms_announcements (title,content,type,target,admin_id) VALUES ('$title','$content','$type','$target','$aid')");
    }
    header("Location: announcements.php?saved=1"); exit();
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM spms_announcements WHERE id=$id");
    header("Location: announcements.php?deleted=1"); exit();
}

$anns = mysqli_query($conn,
    "SELECT a.*, (SELECT COUNT(*) FROM spms_comments sc WHERE sc.announcement_id=a.id) as cc
     FROM spms_announcements a ORDER BY a.created_at DESC");

require_once '_layout.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
  <div>
    <h1 style="font-size:22px;font-weight:900;margin:0">📢 Announcements</h1>
    <p style="color:rgba(255,255,255,.4);font-size:13px;margin:4px 0 0">Post and manage school announcements for parents</p>
  </div>
  <button onclick="document.getElementById('newForm').classList.toggle('hidden')" class="btn-p">
    <i class="fa fa-plus"></i> New Announcement
  </button>
</div>

<?php if (isset($_GET['saved'])): ?>
<div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:12px;margin-bottom:18px">✅ Announcement posted successfully.</div>
<?php endif; ?>

<!-- NEW FORM -->
<div id="newForm" class="dcard hidden" style="margin-bottom:20px">
  <h3 style="font-weight:800;font-size:15px;margin:0 0 16px">Post New Announcement</h3>
  <form method="POST" style="display:flex;flex-direction:column;gap:14px">
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Title *</label>
      <input type="text" name="title" class="inp" placeholder="Announcement title" required>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div>
        <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Type</label>
        <select name="type" class="inp">
          <option value="general">General</option>
          <option value="exam">Exam</option>
          <option value="event">Event</option>
          <option value="fee">Fee</option>
          <option value="discipline">Discipline</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div>
        <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Target</label>
        <select name="target" class="inp">
          <option value="all">All</option>
          <option value="parents">Parents Only</option>
          <option value="public">Public</option>
        </select>
      </div>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Content *</label>
      <textarea name="content" class="inp" rows="5" placeholder="Write the announcement content..." required></textarea>
    </div>
    <div style="display:flex;gap:10px">
      <button type="submit" name="save" class="btn-p"><i class="fa fa-paper-plane"></i> Publish</button>
      <button type="button" onclick="document.getElementById('newForm').classList.add('hidden')" class="btn-g" style="background:rgba(255,255,255,.05);color:rgba(255,255,255,.5);border:none;cursor:pointer">Cancel</button>
    </div>
  </form>
</div>

<!-- ANNOUNCEMENTS LIST -->
<div style="display:flex;flex-direction:column;gap:12px">
<?php $cnt=0; while ($a = mysqli_fetch_assoc($anns)): $cnt++;
  $icons=['general'=>'📣','exam'=>'📝','event'=>'🎉','fee'=>'💰','discipline'=>'⚠️','other'=>'📌'];
  $ico = $icons[$a['type']] ?? '📣';
  $type_colors=['general'=>'#818cf8','exam'=>'#c084fc','event'=>'#4ade80','fee'=>'#fb923c','discipline'=>'#f87171','other'=>'#94a3b8'];
  $tc = $type_colors[$a['type']] ?? '#818cf8';
?>
<div class="dcard" style="display:flex;align-items:flex-start;gap:14px">
  <div style="width:44px;height:44px;background:rgba(99,102,241,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0"><?= $ico ?></div>
  <div style="flex:1;min-width:0">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
      <span style="background:rgba(99,102,241,.2);color:<?= $tc ?>;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700"><?= ucfirst($a['type']) ?></span>
      <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.4);padding:2px 10px;border-radius:20px;font-size:11px">→ <?= ucfirst($a['target']) ?></span>
      <?php if ($a['cc']>0): ?>
      <span style="color:#818cf8;font-size:11px"><i class="fa fa-comment" style="margin-right:3px"></i><?= $a['cc'] ?> comment<?= $a['cc']>1?'s':'' ?></span>
      <?php endif; ?>
    </div>
    <p style="font-weight:800;color:white;font-size:15px;margin:0 0 4px"><?= htmlspecialchars($a['title']) ?></p>
    <p style="color:rgba(255,255,255,.5);font-size:12.5px;line-height:1.5;margin:0 0 6px"><?= htmlspecialchars(mb_substr($a['content'],0,150)) ?><?= strlen($a['content'])>150?'…':'' ?></p>
    <p style="color:rgba(255,255,255,.25);font-size:11px"><?= date('d M Y, H:i', strtotime($a['created_at'])) ?></p>
  </div>
  <a href="announcements.php?delete=<?= $a['id'] ?>" class="btn-d"
     onclick="return confirm('Delete this announcement?')" style="flex-shrink:0">
    <i class="fa fa-trash"></i>
  </a>
</div>
<?php endwhile; if (!$cnt): ?>
<div class="dcard" style="text-align:center;padding:50px">
  <div style="font-size:48px;margin-bottom:12px">📭</div>
  <p style="color:rgba(255,255,255,.4)">No announcements yet. Post the first one!</p>
</div>
<?php endif; ?>
</div>

<?php require_once '_layout_end.php'; ?>
