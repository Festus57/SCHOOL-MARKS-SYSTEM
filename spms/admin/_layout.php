<?php
// Include at top of every admin page AFTER all PHP logic
// Provides: sidebar, topbar, styles
require_once '../config/auth.php';
require_admin();
$a        = spms_admin();
$cur_page = basename($_SERVER['PHP_SELF']);

$pending_req  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE status='pending'"))['c'];
$unread_msgs  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_messages WHERE sender='parent' AND is_read=0"))['c'];
$unread_comms = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_comments WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)"))['c'];
$pending_rr   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests WHERE status='pending'"))['c'];

$nav = [
    ['dashboard.php',     'fa-tachometer-alt','Dashboard',    0],
    ['announcements.php', 'fa-bullhorn',      'Announcements',0],
    ['requests.php',      'fa-inbox',         'Requests',     $pending_req],
    ['parents.php',       'fa-users',         'Parents',      0],
    ['comments.php',      'fa-comment-dots',  'Comments',     $unread_comms],
    ['messages.php',      'fa-comments',      'Messages',     $unread_msgs],
    ['report_requests.php','fa-file-download', 'Report Requests', $pending_rr],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>SPMS Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*  { font-family:'Outfit',sans-serif; box-sizing:border-box; }
body{ background:#0f0f1a; margin:0; font-size:13px; color:white; }
#sb { position:fixed;top:0;left:0;height:100vh;width:220px;
      background:#12122a;border-right:1px solid #1e1e3f;
      display:flex;flex-direction:column;z-index:50;
      box-shadow:4px 0 20px rgba(0,0,0,.4); }
#sb::-webkit-scrollbar{width:3px;}
#sb::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);}
#main{ margin-left:220px;min-height:100vh;display:flex;flex-direction:column;width:calc(100% - 220px); }
#topbar{ background:#12122a;border-bottom:1px solid #1e1e3f;padding:14px 24px;
         display:flex;align-items:center;justify-content:space-between;
         position:sticky;top:0;z-index:40; }
.nl { display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;
      color:rgba(255,255,255,.55);text-decoration:none;font-size:13px;font-weight:500;
      transition:.2s;margin:1px 0; }
.nl:hover  { background:rgba(99,102,241,.15);color:white; }
.nl.active { background:rgba(99,102,241,.2);color:#a78bfa;font-weight:700; }
.nl i { width:16px;text-align:center;font-size:13px; }
.sec { font-size:9px;color:rgba(255,255,255,.25);text-transform:uppercase;
       letter-spacing:1.5px;padding:10px 14px 3px;font-weight:700; }
/* Cards */
.dcard { background:#1a1a2e;border-radius:16px;padding:20px;border:1px solid #252545; }
/* Inputs */
.inp { width:100%;padding:10px 14px;border-radius:10px;background:#1e1e38;
       border:1px solid #252545;color:white;outline:none;font-size:13px;transition:.3s; }
.inp::placeholder { color:rgba(255,255,255,.3); }
.inp:focus { border-color:#6366f1;background:#1e1e42; }
textarea.inp { resize:vertical; }
select.inp option { background:#1a1a2e; }
/* Buttons */
.btn-p { background:linear-gradient(135deg,#4338ca,#6366f1);color:white;padding:9px 18px;
         border-radius:10px;font-weight:700;font-size:13px;text-decoration:none;border:none;
         cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:.2s; }
.btn-p:hover { opacity:.9; }
.btn-d { background:rgba(239,68,68,.15);color:#f87171;padding:8px 14px;border-radius:10px;
         font-weight:600;font-size:12px;border:none;cursor:pointer;transition:.2s; }
.btn-d:hover { background:rgba(239,68,68,.25); }
.btn-g { background:rgba(74,222,128,.15);color:#4ade80;padding:8px 14px;border-radius:10px;
         font-weight:600;font-size:12px;border:none;cursor:pointer;transition:.2s;text-decoration:none;display:inline-flex;align-items:center;gap:6px; }
/* Table */
.dtable { width:100%;border-collapse:collapse;font-size:12.5px; }
.dtable thead th { background:#1e1e38;color:rgba(255,255,255,.5);padding:10px 13px;
                   text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px; }
.dtable tbody tr { border-bottom:1px solid #1e1e3f;transition:.15s; }
.dtable tbody tr:hover { background:#1e1e2e; }
.dtable tbody td { padding:10px 13px;color:rgba(255,255,255,.75); }
/* Badges */
.badge { display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.b-y { background:rgba(251,191,36,.15);color:#fbbf24; }
.b-g { background:rgba(74,222,128,.15);color:#4ade80; }
.b-r { background:rgba(248,113,113,.15);color:#f87171; }
.b-b { background:rgba(96,165,250,.15);color:#60a5fa; }
.b-v { background:rgba(167,139,250,.15);color:#a78bfa; }
.b-gr{ background:rgba(148,163,184,.15);color:#94a3b8; }
@media(max-width:1024px){
  #sb{width:200px;}
  #main{margin-left:200px;width:calc(100% - 200px);}
}
@media(max-width:768px){
  #sb{transform:translateX(-100%);width:260px;z-index:100;transition:transform .3s;}
  #sb.open{transform:translateX(0);}
  #sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99;}
  #sb.open+#sb-overlay{display:block;}
  #main{margin-left:0!important;width:100%!important;}
  .mob-btn{display:block!important;}
  .dcard{padding:14px;}
  .dtable{display:block;overflow-x:auto;}
  [style*="grid-template-columns"]{display:flex!important;flex-direction:column!important;}
  #topbar{padding:12px 16px;}
}
</style>
</head>
<body>
<div style="display:flex;min-height:100vh;width:100%">
<!-- Sidebar overlay for mobile -->
<div id="sb-overlay" onclick="document.getElementById('sb').classList.remove('open')" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99"></div>

<!-- SIDEBAR -->
<nav id="sb">
  <div style="padding:18px 14px 14px;border-bottom:1px solid #1e1e3f;display:flex;align-items:center;gap:10px">
    <div style="width:36px;height:36px;background:linear-gradient(135deg,#312e81,#4338ca);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px">🛡️</div>
    <div><p style="font-weight:900;font-size:14px;color:white;margin:0;line-height:1.1">SPMS</p><p style="color:rgba(255,255,255,.3);font-size:11px">Admin Panel</p></div>
  </div>
  <div style="flex:1;padding:10px 8px;overflow-y:auto">
    <p class="sec">Management</p>
    <?php foreach ($nav as [$href,$ico,$lbl,$cnt]): $active=$cur_page===$href; ?>
    <a href="<?= $href ?>" class="nl <?= $active?'active':'' ?>">
      <i class="fa <?= $ico ?>"></i> <?= $lbl ?>
      <?php if ($cnt>0): ?>
      <span style="margin-left:auto;background:rgba(248,113,113,.25);color:#f87171;padding:1px 7px;border-radius:20px;font-size:10px;font-weight:700"><?= $cnt ?></span>
      <?php endif; ?>
    </a>
    <?php endforeach; ?>
    <!-- Profile always shown -->
    <a href="profile.php" class="nl <?= $cur_page==='profile.php'?'active':'' ?>">
      <i class="fa fa-user-cog"></i> My Profile
    </a>
  </div>
  <div style="padding:12px 8px;border-top:1px solid #1e1e3f">
    <div style="display:flex;align-items:center;gap:8px;padding:8px;margin-bottom:4px">
      <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:12px">
        <?= strtoupper(substr($a['fullname'],0,1)) ?>
      </div>
      <div style="min-width:0"><p style="font-weight:600;color:white;font-size:12.5px;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($a['fullname']) ?></p><p style="color:rgba(255,255,255,.3);font-size:10px">Administrator</p></div>
    </div>
    <a href="logout.php" class="nl" style="color:#f87171"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>
<!-- END SIDEBAR -->

<div id="main">
<div id="topbar">
  <div style="display:flex;align-items:center;gap:10px">
    <button onclick="document.getElementById('sb').classList.toggle('open')" style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer;display:none" class="mob-btn"><i class="fa fa-bars"></i></button>
    <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS Admin</span>
  </div>
  <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
</div>
<div style="padding:24px;flex:1">
