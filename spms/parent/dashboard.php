<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];
$sid = $p['student_id'];

$child = null;
if ($sid) {
    $child = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT s.*,c.class_name FROM students s LEFT JOIN classes c ON s.class_id=c.class_id WHERE s.student_id='$sid'"));
}

$anns        = mysqli_query($conn,"SELECT * FROM spms_announcements ORDER BY created_at DESC LIMIT 5");
$my_req      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='pending'"))['c'];
$replied     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='replied'"))['c'];
$total_req   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid'"))['c'];
// Report requests
$rr_pending  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests WHERE parent_id='$pid' AND status='pending'"))['c'];
$rr_ready    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests WHERE parent_id='$pid' AND status='ready'"))['c'];
$rr_total    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests WHERE parent_id='$pid'"))['c'];
$rr_recent   = mysqli_query($conn,"SELECT * FROM spms_report_requests WHERE parent_id='$pid' ORDER BY created_at DESC LIMIT 3");
$hour        = (int)date('H');
$greet       = $hour<12?'Good Morning':($hour<17?'Good Afternoon':'Good Evening');
$cur         = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dashboard — SPMS Parent</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
<?php ob_start(); include 'parent_style.css.php'; echo ob_get_clean(); ?>
</style>
</head>
<body>
<?php include 'parent_sidebar.php'; ?>

<!-- MAIN -->
<div id="main">

  <!-- TOPBAR -->
  <div id="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button onclick="document.getElementById('sb').classList.toggle('open')"
              style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer;display:none" class="mob-menu-btn">
        <i class="fa fa-bars"></i>
      </button>
      <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
      <span style="color:rgba(255,255,255,.3);font-size:12px">· Parent Dashboard</span>
    </div>
    <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
  </div>

  <div class="page-content">

    <!-- READY REPORTS ALERT on dashboard -->
    <?php
    $dash_rr = mysqli_query($conn,"SELECT * FROM spms_report_requests WHERE parent_id='$pid' AND status='ready' ORDER BY updated_at DESC");
    if (mysqli_num_rows($dash_rr) > 0):
    ?>
    <div style="background:linear-gradient(135deg,rgba(22,163,74,.15),rgba(74,222,128,.08));border:2px solid rgba(74,222,128,.35);border-radius:18px;padding:18px 20px;margin-bottom:20px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
        <span style="font-size:22px">📬</span>
        <p style="color:#4ade80;font-weight:900;font-size:15px;margin:0">Your report<?= mysqli_num_rows($dash_rr)>1?'s are':' is'?> ready!</p>
        <a href="my_reports.php" style="margin-left:auto;color:#4ade80;font-size:12px;font-weight:600;text-decoration:none">View All →</a>
      </div>
      <?php while ($drr = mysqli_fetch_assoc($dash_rr)): ?>
      <div style="display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.05);border-radius:12px;padding:10px 14px;margin-bottom:8px;flex-wrap:wrap">
        <span style="font-size:16px">📄</span>
        <div style="flex:1;min-width:0">
          <p style="font-weight:700;color:white;font-size:13px;margin:0"><?= htmlspecialchars($drr['report_type']) ?></p>
          <?php if ($drr['admin_note']): ?>
          <p style="color:rgba(255,255,255,.5);font-size:11px;margin:2px 0 0"><?= htmlspecialchars($drr['admin_note']) ?></p>
          <?php endif; ?>
        </div>
        <?php if ($drr['file_path']): ?>
        <a href="../assets/report_files/<?= htmlspecialchars($drr['file_path']) ?>"
           download="<?= htmlspecialchars($drr['file_name'] ?? 'report') ?>"
           style="background:rgba(74,222,128,.25);color:#4ade80;border:1px solid rgba(74,222,128,.3);padding:7px 16px;border-radius:10px;font-weight:700;font-size:12px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;flex-shrink:0">
          <i class="fa fa-download"></i> Download
        </a>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- HERO BANNER -->
    <div class="hero-banner">
      <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.05);border-radius:50%"></div>
      <div style="position:absolute;bottom:-60px;left:-20px;width:150px;height:150px;background:rgba(255,255,255,.04);border-radius:50%"></div>
      <div style="position:relative;z-index:2">
        <p style="color:rgba(255,255,255,.6);font-size:13px"><?= $greet ?> 👋</p>
        <h2 style="color:white;font-size:28px;font-weight:900;margin:4px 0"><?= h(explode(' ',$p['fullname'])[0]) ?></h2>
        <p style="color:rgba(255,255,255,.55);font-size:13px">Welcome to your parent portal</p>
        <?php if($child): ?>
        <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);padding:8px 16px;border-radius:14px;margin-top:14px">
          <span style="font-size:20px">👶</span>
          <div>
            <span style="font-weight:700;color:white;font-size:13px"><?= h($child['fullname']) ?></span>
            <span style="color:rgba(255,255,255,.5);font-size:12px;margin-left:8px"><?= h($child['class_name']??'—') ?></span>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-grid">
      <a href="announcements.php" class="stat-card" style="border-color:#3730a3">
        <div style="font-size:28px;margin-bottom:8px">📢</div>
        <div style="font-size:24px;font-weight:900;color:#a78bfa">—</div>
        <div class="stat-label">Announcements</div>
      </a>
      <a href="requests.php" class="stat-card" style="border-color:#78350f">
        <div style="font-size:28px;margin-bottom:8px">❓</div>
        <div style="font-size:24px;font-weight:900;color:#fb923c"><?= $total_req ?></div>
        <div class="stat-label">My Requests</div>
      </a>
      <a href="requests.php" class="stat-card" style="border-color:#14532d">
        <div style="font-size:28px;margin-bottom:8px">✅</div>
        <div style="font-size:24px;font-weight:900;color:#4ade80"><?= $replied ?></div>
        <div class="stat-label">Replies</div>
      </a>
      <?php if($my_req>0): ?>
      <a href="requests.php" class="stat-card" style="border-color:#7f1d1d">
        <div style="font-size:28px;margin-bottom:8px">⏳</div>
        <div style="font-size:24px;font-weight:900;color:#f87171"><?= $my_req ?></div>
        <div class="stat-label">Pending</div>
      </a>
      <?php endif; ?>
    </div>

    <!-- ANNOUNCEMENTS + SHORTCUT GRID -->
    <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

      <!-- ANNOUNCEMENTS LIST -->
      <div class="dcard">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
          <h3 style="color:white;font-weight:800;font-size:15px">📢 Latest Announcements</h3>
          <a href="announcements.php" style="color:#818cf8;font-size:12px;text-decoration:none;font-weight:600">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px">
        <?php $ac=0; while($ann=mysqli_fetch_assoc($anns)): $ac++;
          $icons=['general'=>'📣','exam'=>'📝','event'=>'🎉','fee'=>'💰','discipline'=>'⚠️','other'=>'📌'];
          $ico=$icons[$ann['type']]??'📣';
          $cnt=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_comments WHERE announcement_id='{$ann['id']}'"))['c'];
        ?>
        <a href="announcements.php?id=<?= $ann['id'] ?>" class="ann-item">
          <div class="ann-icon"><?= $ico ?></div>
          <div style="flex:1;min-width:0">
            <p style="font-weight:600;color:white;font-size:13px;margin:0 0 3px"><?= h($ann['title']) ?></p>
            <p style="color:rgba(255,255,255,.4);font-size:11px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= h(mb_substr($ann['content'],0,70)) ?></p>
            <div style="display:flex;gap:12px;margin-top:4px">
              <span style="color:rgba(255,255,255,.3);font-size:11px"><?= time_ago($ann['created_at']) ?></span>
              <?php if($cnt>0): ?><span style="color:#818cf8;font-size:11px"><i class="fa fa-comment" style="margin-right:3px"></i><?= $cnt ?></span><?php endif; ?>
            </div>
          </div>
          <i class="fa fa-chevron-right" style="color:rgba(255,255,255,.2);font-size:11px;flex-shrink:0"></i>
        </a>
        <?php endwhile; if(!$ac): ?>
        <div style="text-align:center;padding:32px;color:rgba(255,255,255,.3)">
          <div style="font-size:36px;margin-bottom:8px">📭</div>
          <p style="font-size:13px">No announcements yet.</p>
        </div>
        <?php endif; ?>
        </div>
      </div>

      <!-- RIGHT COLUMN -->
      <div style="display:flex;flex-direction:column;gap:16px">

        <!-- Quick actions -->
        <div class="dcard">
          <h3 style="color:white;font-weight:800;font-size:14px;margin-bottom:14px">⚡ Quick Actions</h3>
          <div style="display:flex;flex-direction:column;gap:8px">
            <a href="announcements.php" class="quick-link"><i class="fa fa-bullhorn"></i> School Announcements</a>
            <a href="requests.php?new=1" class="quick-link" style="color:#4ade80"><i class="fa fa-plus-circle"></i> New Request</a>
            <a href="requests.php" class="quick-link"><i class="fa fa-inbox"></i> My Requests</a>
            <a href="my_reports.php" class="quick-link" style="color:#60a5fa"><i class="fa fa-file-alt"></i> Report Requests
              <?php if($rr_ready>0): ?><span style="margin-left:auto;background:rgba(74,222,128,.25);color:#4ade80;padding:1px 6px;border-radius:20px;font-size:10px;font-weight:700"><?=$rr_ready?> ready</span><?php endif;?>
            </a>
            <a href="reports.php" class="quick-link" style="color:#a78bfa"><i class="fa fa-chart-bar"></i> Get Reports</a>
            <?php if($replied>0): ?>
            <a href="requests.php?tab=replied" class="quick-link" style="color:#4ade80">
              <i class="fa fa-reply"></i> View Replies (<?= $replied ?>)
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Submit request card -->
        <div style="background:linear-gradient(135deg,#2e1065,#4c1d95,#5b21b6);border-radius:16px;padding:20px;border:1px solid #5b21b6">
          <p style="color:white;font-weight:800;font-size:14px;margin:0 0 6px">Have a question?</p>
          <p style="color:rgba(255,255,255,.55);font-size:12px;margin:0 0 14px">Submit a request to the school administration directly.</p>
          <a href="requests.php?new=1"
             style="display:block;background:white;color:#4c1d95;font-weight:700;text-align:center;padding:10px;border-radius:10px;font-size:13px;text-decoration:none">
            Submit Request →
          </a>
        </div>

      </div>
    </div>

  </div><!-- end page-content -->

  <div style="background:#12122a;border-top:1px solid #1e1e3f;padding:14px 24px;text-align:center;color:rgba(255,255,255,.25);font-size:12px">
    © <?= date('Y') ?> SPMS · School Parent Management System
  </div>
</div><!-- end main -->
</div><!-- end flex -->
</body>
</html>
