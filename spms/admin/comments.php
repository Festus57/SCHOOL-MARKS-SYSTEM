<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

// Delete comment
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM spms_comments WHERE id=$id");
    header("Location: comments.php?deleted=1"); exit();
}
// Delete all comments on an announcement
if (isset($_GET['clear_ann'])) {
    $aid = (int)$_GET['clear_ann'];
    mysqli_query($conn,"DELETE FROM spms_comments WHERE announcement_id=$aid");
    header("Location: comments.php"); exit();
}

// Filter by announcement
$ann_filter = (int)($_GET['ann_id'] ?? 0);
$where = $ann_filter ? "WHERE c.announcement_id=$ann_filter" : '';

$comments = mysqli_query($conn,
    "SELECT c.*, p.fullname as parent_name, a.title as ann_title
     FROM spms_comments c
     JOIN spms_parents p ON c.parent_id = p.id
     JOIN spms_announcements a ON c.announcement_id = a.id
     $where
     ORDER BY c.created_at DESC");

$total = mysqli_num_rows($comments);

// All announcements for filter dropdown
$anns_list = mysqli_query($conn,
    "SELECT a.id, a.title, COUNT(c.id) as cc
     FROM spms_announcements a
     LEFT JOIN spms_comments c ON c.announcement_id = a.id
     GROUP BY a.id ORDER BY a.created_at DESC");

require_once '_layout.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px">
  <div>
    <h1 style="font-size:22px;font-weight:900;margin:0">💬 Comments</h1>
    <p style="color:rgba(255,255,255,.4);font-size:13px;margin:4px 0 0">Parent comments on school announcements</p>
  </div>
  <div style="background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.3);border-radius:12px;padding:8px 16px;text-align:center">
    <p style="font-size:22px;font-weight:900;color:#a78bfa;margin:0"><?= $total ?></p>
    <p style="color:rgba(255,255,255,.4);font-size:11px;margin:0">Total Comments</p>
  </div>
</div>

<?php if (isset($_GET['deleted'])): ?>
<div style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:#f87171;padding:12px 16px;border-radius:12px;margin-bottom:18px">🗑️ Comment deleted.</div>
<?php endif; ?>

<!-- FILTER + STATS ROW -->
<div style="display:grid;grid-template-columns:1fr auto;gap:14px;margin-bottom:20px;align-items:start">

  <!-- Filter by announcement -->
  <form method="GET" style="display:flex;gap:10px;align-items:center">
    <select name="ann_id" class="inp" style="flex:1;max-width:400px" onchange="this.form.submit()">
      <option value="">All Announcements</option>
      <?php while ($al = mysqli_fetch_assoc($anns_list)): ?>
      <option value="<?= $al['id'] ?>" <?= $ann_filter===$al['id']?'selected':'' ?>>
        <?= htmlspecialchars(mb_substr($al['title'],0,50)) ?> (<?= $al['cc'] ?> comments)
      </option>
      <?php endwhile; ?>
    </select>
    <?php if ($ann_filter): ?>
    <a href="comments.php" class="btn-g"><i class="fa fa-times"></i> Clear</a>
    <a href="comments.php?clear_ann=<?= $ann_filter ?>"
       class="btn-d"
       onclick="return confirm('Delete all comments on this announcement?')"
       style="text-decoration:none;display:inline-flex;align-items:center;gap:5px">
      <i class="fa fa-trash"></i> Clear All
    </a>
    <?php endif; ?>
  </form>

</div>

<!-- COMMENTS LIST -->
<?php if ($total === 0): ?>
<div class="dcard" style="text-align:center;padding:50px">
  <div style="font-size:48px;margin-bottom:12px">💬</div>
  <p style="color:rgba(255,255,255,.4)">No comments found.</p>
</div>
<?php else: ?>
<div style="display:flex;flex-direction:column;gap:10px">
<?php
mysqli_data_seek($comments, 0);
while ($cm = mysqli_fetch_assoc($comments)):
?>
<div class="dcard" style="display:flex;align-items:flex-start;gap:14px">

  <!-- Avatar -->
  <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:15px;flex-shrink:0">
    <?= strtoupper(substr($cm['parent_name'],0,1)) ?>
  </div>

  <div style="flex:1;min-width:0">
    <!-- Announcement link -->
    <div style="margin-bottom:6px">
      <span style="background:rgba(99,102,241,.15);color:#818cf8;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600">
        📢 <?= htmlspecialchars(mb_substr($cm['ann_title'],0,60)) ?><?= strlen($cm['ann_title'])>60?'…':'' ?>
      </span>
    </div>

    <!-- Comment content -->
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px">
      <span style="font-weight:700;color:white;font-size:13px"><?= htmlspecialchars($cm['parent_name']) ?></span>
      <span style="color:rgba(255,255,255,.3);font-size:11px"><?= date('d M Y, H:i', strtotime($cm['created_at'])) ?></span>
    </div>
    <div style="background:rgba(255,255,255,.04);border:1px solid #252545;border-radius:12px;padding:10px 14px">
      <p style="color:rgba(255,255,255,.75);font-size:13px;line-height:1.5;margin:0"><?= nl2br(htmlspecialchars($cm['comment'])) ?></p>
    </div>
  </div>

  <!-- Delete button -->
  <a href="comments.php?delete=<?= $cm['id'] ?><?= $ann_filter?"&ann_id=$ann_filter":'' ?>"
     class="btn-d"
     style="flex-shrink:0;text-decoration:none;display:inline-flex;align-items:center;gap:5px"
     onclick="return confirm('Delete this comment?')">
    <i class="fa fa-trash"></i>
  </a>

</div>
<?php endwhile; ?>
</div>
<?php endif; ?>

<?php require_once '_layout_end.php'; ?>
