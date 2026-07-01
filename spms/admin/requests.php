<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

// Reply to request
if (isset($_POST['reply'])) {
    $id    = (int)$_POST['req_id'];
    $reply = mysqli_real_escape_string($conn, trim($_POST['reply_text']));
    if ($reply) {
        mysqli_query($conn,"UPDATE spms_requests SET admin_reply='$reply', status='replied', replied_at=NOW() WHERE id=$id");
    }
    header("Location: requests.php?replied=$id"); exit();
}
// Change status
if (isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $st = mysqli_real_escape_string($conn, $_GET['status']);
    mysqli_query($conn,"UPDATE spms_requests SET status='$st' WHERE id=$id");
    header("Location: requests.php"); exit();
}
// Delete
if (isset($_GET['delete'])) {
    mysqli_query($conn,"DELETE FROM spms_requests WHERE id=".(int)$_GET['delete']);
    header("Location: requests.php"); exit();
}
// Mark read
if (isset($_GET['read'])) {
    mysqli_query($conn,"UPDATE spms_requests SET status='read' WHERE id=".(int)$_GET['read']." AND status='pending'");
}

$filter = $_GET['filter'] ?? 'all';
$where  = $filter==='all' ? '' : "WHERE r.status='$filter'";
$reqs   = mysqli_query($conn,
    "SELECT r.*,p.fullname as parent_name FROM spms_requests r
     JOIN spms_parents p ON r.parent_id=p.id
     $where ORDER BY r.created_at DESC");

$counts = [];
foreach (['pending','read','replied','closed'] as $st) {
    $counts[$st] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE status='$st'"))['c'];
}
$counts['all'] = array_sum($counts);

$cat_icons=['academic'=>'📚','fees'=>'💰','discipline'=>'⚠️','general'=>'💬','other'=>'📌'];
$stat_map=['pending'=>['b-y','Pending'],'read'=>['b-b','Read'],'replied'=>['b-g','Replied'],'closed'=>['b-gr','Closed']];

// Open single request
$open_id = (int)($_GET['read'] ?? 0);

require_once '_layout.php';
?>

<div style="margin-bottom:20px">
  <h1 style="font-size:22px;font-weight:900;margin:0">📥 Requests</h1>
  <p style="color:rgba(255,255,255,.4);font-size:13px;margin:4px 0 0">Parent requests and problems sent to the school</p>
</div>

<?php if (isset($_GET['replied'])): ?>
<div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:12px;margin-bottom:18px">✅ Reply sent successfully.</div>
<?php endif; ?>

<!-- FILTER TABS -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
<?php foreach (['all'=>'All','pending'=>'Pending','read'=>'Read','replied'=>'Replied','closed'=>'Closed'] as $k=>$v): ?>
<a href="requests.php?filter=<?= $k ?>"
   style="padding:8px 18px;border-radius:12px;font-size:12px;font-weight:700;text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px;
          <?= $filter===$k?'background:linear-gradient(135deg,#312e81,#4338ca);color:white':'background:#1a1a2e;color:rgba(255,255,255,.5);border:1px solid #252545' ?>">
  <?= $v ?>
  <span style="background:rgba(255,255,255,.15);padding:1px 7px;border-radius:20px;font-size:10px"><?= $counts[$k] ?></span>
</a>
<?php endforeach; ?>
</div>

<!-- REQUESTS LIST -->
<div style="display:flex;flex-direction:column;gap:12px">
<?php $rc=0; while ($req = mysqli_fetch_assoc($reqs)): $rc++;
  [$bc,$bl] = $stat_map[$req['status']] ?? ['b-gr','Unknown'];
  $ico       = $cat_icons[$req['category']] ?? '📌';
?>
<div class="dcard">
  <div style="display:flex;align-items:flex-start;gap:14px">
    <div style="width:42px;height:42px;background:rgba(99,102,241,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0"><?= $ico ?></div>
    <div style="flex:1;min-width:0">
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
        <span style="font-weight:800;color:white;font-size:14px"><?= htmlspecialchars($req['subject']) ?></span>
        <span class="badge <?= $bc ?>"><?= $bl ?></span>
        <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.4);padding:2px 8px;border-radius:20px;font-size:10px;text-transform:capitalize"><?= $req['category'] ?></span>
      </div>
      <p style="color:rgba(255,255,255,.6);font-size:13px;line-height:1.5;margin:0 0 6px"><?= htmlspecialchars($req['message']) ?></p>
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <span style="color:rgba(255,255,255,.35);font-size:11px"><i class="fa fa-user" style="margin-right:4px"></i><?= htmlspecialchars($req['parent_name']) ?></span>
        <span style="color:rgba(255,255,255,.25);font-size:11px"><?= date('d M Y, H:i', strtotime($req['created_at'])) ?></span>
      </div>

      <?php if ($req['admin_reply']): ?>
      <div style="margin-top:12px;background:rgba(74,222,128,.07);border:1px solid rgba(74,222,128,.2);border-radius:12px;padding:12px 14px">
        <p style="color:#4ade80;font-weight:700;font-size:11px;margin:0 0 4px;text-transform:uppercase;letter-spacing:.5px">Your Reply:</p>
        <p style="color:rgba(255,255,255,.7);font-size:13px;line-height:1.5;margin:0"><?= nl2br(htmlspecialchars($req['admin_reply'])) ?></p>
        <p style="color:rgba(255,255,255,.25);font-size:11px;margin-top:5px"><?= date('d M Y, H:i', strtotime($req['replied_at'])) ?></p>
      </div>
      <?php else: ?>
      <!-- REPLY FORM -->
      <div style="margin-top:14px">
        <form method="POST" style="display:flex;gap:10px;align-items:flex-end">
          <input type="hidden" name="req_id" value="<?= $req['id'] ?>">
          <div style="flex:1">
            <label style="color:rgba(255,255,255,.4);font-size:11px;font-weight:600;display:block;margin-bottom:5px">Reply to this request:</label>
            <textarea name="reply_text" class="inp" rows="2" required placeholder="Type your reply..."></textarea>
          </div>
          <button type="submit" name="reply" class="btn-p" style="flex-shrink:0;height:fit-content">
            <i class="fa fa-reply"></i> Reply
          </button>
        </form>
      </div>
      <?php endif; ?>
    </div>

    <!-- ACTION BUTTONS -->
    <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0">
      <?php if ($req['status']==='pending'): ?>
      <a href="requests.php?status=read&id=<?= $req['id'] ?>" class="btn-g" style="font-size:11px;padding:6px 12px"><i class="fa fa-eye"></i> Mark Read</a>
      <?php endif; ?>
      <?php if ($req['status']!=='closed'): ?>
      <a href="requests.php?status=closed&id=<?= $req['id'] ?>" style="background:rgba(148,163,184,.1);color:#94a3b8;padding:6px 12px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px"><i class="fa fa-times-circle"></i> Close</a>
      <?php endif; ?>
      <a href="requests.php?delete=<?= $req['id'] ?>" class="btn-d" style="font-size:11px;padding:6px 12px;text-decoration:none;display:flex;align-items:center;gap:5px"
         onclick="return confirm('Delete this request?')"><i class="fa fa-trash"></i></a>
    </div>
  </div>
</div>
<?php endwhile; if (!$rc): ?>
<div class="dcard" style="text-align:center;padding:50px">
  <div style="font-size:48px;margin-bottom:12px">📭</div>
  <p style="color:rgba(255,255,255,.4)">No <?= $filter==='all'?'':$filter.' ' ?>requests found.</p>
</div>
<?php endif; ?>
</div>

<?php require_once '_layout_end.php'; ?>
