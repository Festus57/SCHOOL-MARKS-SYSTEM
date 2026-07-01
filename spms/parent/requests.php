<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];

if (isset($_POST['submit'])) {
    $sub = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $msg = mysqli_real_escape_string($conn, trim($_POST['message']));
    $cat = $_POST['category'];
    if ($sub && $msg) {
        mysqli_query($conn,"INSERT INTO spms_requests (parent_id,subject,message,category) VALUES ('$pid','$sub','$msg','$cat')");
        header("Location: requests.php?sent=1"); exit();
    }
}

$tab      = $_GET['tab'] ?? 'all';
$show_new = isset($_GET['new']);
$where    = $tab === 'replied' ? "WHERE parent_id='$pid' AND status='replied'" : "WHERE parent_id='$pid'";
$requests = [];
$res = mysqli_query($conn,"SELECT * FROM spms_requests $where ORDER BY created_at DESC");
while ($r = mysqli_fetch_assoc($res)) $requests[] = $r;

$cat_icons  = ['academic'=>'📚','fees'=>'💰','discipline'=>'⚠️','general'=>'💬','other'=>'📌'];
$stat_map   = [
    'pending' => ['b-y','Pending'],
    'read'    => ['b-b','Read'],
    'replied' => ['b-g','Replied'],
    'closed'  => ['b-v','Closed'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>My Requests — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style><?php include 'parent_style.css.php'; ?></style>
</head>
<body>
<?php include 'parent_sidebar.php'; ?>

<div id="main">
  <div id="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button onclick="document.getElementById('sb').classList.toggle('open')" style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer" class="mob-menu-btn"><i class="fa fa-bars"></i></button>
      <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
      <span style="color:rgba(255,255,255,.3);font-size:12px">· My Requests</span>
    </div>
    <button onclick="document.getElementById('newForm').classList.toggle('hidden')"
            class="btn-p" style="font-size:12px;padding:8px 16px">
      <i class="fa fa-plus"></i> New Request
    </button>
  </div>

  <div class="page-content">

    <?php if (isset($_GET['sent'])): ?>
    <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:14px 18px;border-radius:14px;margin-bottom:18px;display:flex;align-items:center;gap:10px">
      <i class="fa fa-check-circle" style="font-size:16px"></i>
      Request submitted successfully! The school will review and reply soon.
    </div>
    <?php endif; ?>

    <!-- NEW REQUEST FORM -->
    <div id="newForm" class="dcard <?= $show_new?'':'hidden' ?>" style="margin-bottom:20px">
      <h3 style="color:white;font-weight:800;font-size:15px;margin-bottom:16px">📤 Submit a Request or Problem</h3>
      <form method="POST" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div>
          <label style="color:rgba(255,255,255,.6);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Side of your problem *</label>
          <input type="text" name="subject" class="inp" placeholder="Brief Marks,child,report,fees" required>
        </div>
        <div>
          <label style="color:rgba(255,255,255,.6);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Category</label>
          <select name="category" class="inp">
            <option value="general">General</option>
            <option value="academic">Academic</option>
            <option value="fees">Fees</option>
            <option value="discipline">Discipline</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div style="grid-column:1/-1">
          <label style="color:rgba(255,255,255,.6);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Message *</label>
          <textarea name="message" rows="4" class="inp" required placeholder="Describe your request or problem in detail..."></textarea>
        </div>
        <div style="grid-column:1/-1">
          <button type="submit" name="submit" class="btn-p"><i class="fa fa-paper-plane"></i> Submit Request</button>
        </div>
      </form>
    </div>

    <!-- TABS -->
    <div style="display:flex;gap:8px;margin-bottom:18px">
      <a href="requests.php" style="padding:8px 18px;border-radius:12px;font-size:12px;font-weight:700;text-decoration:none;transition:.2s;
         <?= $tab==='all'?'background:linear-gradient(135deg,#4338ca,#6366f1);color:white':'background:#1a1a2e;color:rgba(255,255,255,.5);border:1px solid #252545' ?>">
        All Requests
      </a>
      <a href="requests.php?tab=replied" style="padding:8px 18px;border-radius:12px;font-size:12px;font-weight:700;text-decoration:none;transition:.2s;
         <?= $tab==='replied'?'background:rgba(74,222,128,.2);color:#4ade80;border:1px solid rgba(74,222,128,.3)':'background:#1a1a2e;color:rgba(255,255,255,.5);border:1px solid #252545' ?>">
        Replies
      </a>
    </div>

    <!-- REQUESTS LIST -->
    <div style="display:flex;flex-direction:column;gap:12px">
    <?php foreach ($requests as $req):
      [$bc,$bl] = $stat_map[$req['status']] ?? ['b-v','Unknown'];
      $ico       = $cat_icons[$req['category']] ?? '📌';
    ?>
    <div class="dcard">
      <div style="display:flex;align-items:flex-start;gap:14px">
        <div style="width:42px;height:42px;background:rgba(99,102,241,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0"><?= $ico ?></div>
        <div style="flex:1;min-width:0">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
            <span style="font-weight:700;color:white;font-size:14px"><?= h($req['subject']) ?></span>
            <span class="badge <?= $bc ?>"><?= $bl ?></span>
            <span class="badge b-v" style="text-transform:capitalize"><?= $req['category'] ?></span>
          </div>
          <p style="color:rgba(255,255,255,.45);font-size:12.5px;line-height:1.5;margin:0 0 6px"><?= h(mb_substr($req['message'],0,150)) ?><?= strlen($req['message'])>150?'…':'' ?></p>
          <p style="color:rgba(255,255,255,.25);font-size:11px"><?= time_ago($req['created_at']) ?></p>

          <?php if ($req['admin_reply']): ?>
          <div style="margin-top:12px;background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.2);border-radius:12px;padding:12px 14px">
            <p style="color:#4ade80;font-weight:700;font-size:11px;margin-bottom:5px;text-transform:uppercase;letter-spacing:.5px">
              🏫 School Reply
            </p>
            <p style="color:rgba(255,255,255,.7);font-size:13px;line-height:1.5"><?= nl2br(h($req['admin_reply'])) ?></p>
            <?php if ($req['replied_at']): ?>
            <p style="color:rgba(255,255,255,.25);font-size:11px;margin-top:5px"><?= time_ago($req['replied_at']) ?></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

    <?php if (empty($requests)): ?>
    <div style="text-align:center;padding:60px 20px;background:#1a1a2e;border-radius:16px;border:1px solid #252545">
      <div style="font-size:48px;margin-bottom:12px">📭</div>
      <p style="color:rgba(255,255,255,.5);font-size:14px;font-weight:600">No requests yet</p>
      <p style="color:rgba(255,255,255,.3);font-size:12px;margin-top:4px">Click "+ New Request" to submit a question or concern.</p>
    </div>
    <?php endif; ?>
    </div>

  </div>
  <div style="background:#12122a;border-top:1px solid #1e1e3f;padding:14px 24px;text-align:center;color:rgba(255,255,255,.2);font-size:12px">
    © <?= date('Y') ?> SPMS · School Parent Management System
  </div>
</div>
</div>
</body>
</html>
