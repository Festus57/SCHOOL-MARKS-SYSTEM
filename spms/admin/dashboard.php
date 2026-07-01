<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

$total_parents  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_parents"))['c'];
$total_anns     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_announcements"))['c'];
$pending_req    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE status='pending'"))['c'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_comments"))['c'];
$unread_msgs    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_messages WHERE sender='parent' AND is_read=0"))['c'];

$recent_req     = mysqli_query($conn,
    "SELECT r.*,p.fullname FROM spms_requests r
     JOIN spms_parents p ON r.parent_id=p.id
     ORDER BY r.created_at DESC LIMIT 5");
$recent_parents = mysqli_query($conn,
    "SELECT p.*,s.fullname as child_name FROM spms_parents p
     LEFT JOIN students s ON p.student_id=s.student_id
     ORDER BY p.created_at DESC LIMIT 5");

require_once '_layout.php'; // outputs html,head,sidebar,topbar,page-content-open
$a = spms_admin();
?>

<!-- HERO -->
<div style="background:linear-gradient(135deg,#1e1b4b,#312e81,#4338ca);border-radius:20px;padding:28px;margin-bottom:24px;position:relative;overflow:hidden">
  <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:rgba(255,255,255,.05);border-radius:50%"></div>
  <div style="position:relative;z-index:2">
    <p style="color:rgba(255,255,255,.6);font-size:13px;margin:0 0 4px">Welcome back</p>
    <h2 style="color:white;font-size:26px;font-weight:900;margin:0 0 4px"><?= htmlspecialchars($a['fullname']) ?> 👋</h2>
    <p style="color:rgba(255,255,255,.5);font-size:13px;margin:0 0 16px">SPMS Administration · <?= date('l, d F Y') ?></p>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a href="announcements.php?new=1"
         style="background:white;color:#312e81;font-weight:700;padding:9px 18px;border-radius:12px;text-decoration:none;font-size:13px;display:inline-flex;align-items:center;gap:6px">
        <i class="fa fa-plus"></i> New Announcement
      </a>
      <a href="requests.php"
         style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:white;font-weight:600;padding:9px 18px;border-radius:12px;text-decoration:none;font-size:13px;display:inline-flex;align-items:center;gap:6px">
        Requests
        <?php if($pending_req>0): ?>
        <span style="background:#f87171;color:white;padding:1px 7px;border-radius:20px;font-size:10px;font-weight:700"><?= $pending_req ?></span>
        <?php endif; ?>
      </a>
      <a href="messages.php"
         style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:white;font-weight:600;padding:9px 18px;border-radius:12px;text-decoration:none;font-size:13px;display:inline-flex;align-items:center;gap:6px">
        Messages
        <?php if($unread_msgs>0): ?>
        <span style="background:#f87171;color:white;padding:1px 7px;border-radius:20px;font-size:10px;font-weight:700"><?= $unread_msgs ?></span>
        <?php endif; ?>
      </a>
    </div>
  </div>
</div>

<!-- STAT CARDS -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;margin-bottom:24px">
<?php $stats=[
  ['👨‍👩‍👧','Parents',  $total_parents, 'parents.php',      '#a78bfa','rgba(139,92,246,.15)'],
  ['📢','Announcements',$total_anns,   'announcements.php','#60a5fa','rgba(96,165,250,.15)'],
  ['❓','Pending Reqs', $pending_req,  'requests.php',     '#fb923c','rgba(251,146,60,.15)'],
  ['💬','Comments',     $total_comments,'comments.php',    '#4ade80','rgba(74,222,128,.15)'],
  ['✉️','Unread Msgs',  $unread_msgs,  'messages.php',     '#f87171','rgba(248,113,113,.15)'],
];
foreach ($stats as [$ico,$lbl,$val,$href,$color,$bg]): ?>
<a href="<?= $href ?>" style="background:#1a1a2e;border:1px solid #252545;border-radius:16px;padding:20px;text-decoration:none;transition:.2s;display:block"
   onmouseover="this.style.borderColor='<?= $color ?>'" onmouseout="this.style.borderColor='#252545'">
  <div style="width:44px;height:44px;background:<?= $bg ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:12px"><?= $ico ?></div>
  <p style="font-size:26px;font-weight:900;color:<?= $color ?>;margin:0 0 2px"><?= $val ?></p>
  <p style="color:rgba(255,255,255,.45);font-size:12px;margin:0;font-weight:600"><?= $lbl ?></p>
</a>
<?php endforeach; ?>
</div>

<!-- RECENT REQUESTS + RECENT PARENTS -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

  <!-- Recent requests -->
  <div class="dcard">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <h3 style="font-weight:800;font-size:15px;margin:0">📥 Recent Requests</h3>
      <a href="requests.php" style="color:#818cf8;font-size:12px;text-decoration:none;font-weight:600">View All →</a>
    </div>
    <?php $rc=0; while ($r = mysqli_fetch_assoc($recent_req)): $rc++;
      $stat_colors=['pending'=>'#fbbf24','read'=>'#60a5fa','replied'=>'#4ade80','closed'=>'#94a3b8'];
      $sc = $stat_colors[$r['status']] ?? '#94a3b8';
    ?>
    <div style="display:flex;align-items:flex-start;gap:10px;padding-bottom:12px;margin-bottom:12px;border-bottom:1px solid #1e1e3f;<?= $rc===5?'border:0;padding:0;margin:0':'' ?>">
      <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:12px;flex-shrink:0">
        <?= strtoupper(substr($r['fullname'],0,1)) ?>
      </div>
      <div style="flex:1;min-width:0">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:6px">
          <p style="font-weight:700;color:white;font-size:13px;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($r['subject']) ?></p>
          <span style="color:<?= $sc ?>;font-size:10px;font-weight:700;flex-shrink:0"><?= ucfirst($r['status']) ?></span>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:11px;margin:2px 0 0"><?= htmlspecialchars($r['fullname']) ?> · <?= date('d M', strtotime($r['created_at'])) ?></p>
      </div>
    </div>
    <?php endwhile; if (!$rc): ?><p style="color:rgba(255,255,255,.3);text-align:center;padding:20px;font-size:13px">No requests yet.</p><?php endif; ?>
  </div>

  <!-- Recent parents -->
  <div class="dcard">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <h3 style="font-weight:800;font-size:15px;margin:0">👨‍👩‍👧 Recent Parents</h3>
      <a href="parents.php" style="color:#818cf8;font-size:12px;text-decoration:none;font-weight:600">View All →</a>
    </div>
    <?php $pc=0; while ($r = mysqli_fetch_assoc($recent_parents)): $pc++; ?>
    <div style="display:flex;align-items:center;gap:10px;padding-bottom:12px;margin-bottom:12px;border-bottom:1px solid #1e1e3f;<?= $pc===5?'border:0;padding:0;margin:0':'' ?>">
      <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:12px;flex-shrink:0">
        <?= strtoupper(substr($r['fullname'],0,1)) ?>
      </div>
      <div style="flex:1;min-width:0">
        <p style="font-weight:700;color:white;font-size:13px;margin:0"><?= htmlspecialchars($r['fullname']) ?></p>
        <p style="color:rgba(255,255,255,.4);font-size:11px;margin:2px 0 0">
          Child: <?= htmlspecialchars($r['child_name'] ?? 'Not linked') ?>
        </p>
      </div>
      <span style="background:<?= $r['status']==='active'?'rgba(74,222,128,.15)':'rgba(248,113,113,.15)' ?>;color:<?= $r['status']==='active'?'#4ade80':'#f87171' ?>;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;flex-shrink:0">
        <?= $r['status'] ?>
      </span>
    </div>
    <?php endwhile; if (!$pc): ?><p style="color:rgba(255,255,255,.3);text-align:center;padding:20px;font-size:13px">No parents registered yet.</p><?php endif; ?>
  </div>

</div>

<?php require_once '_layout_end.php'; ?>
