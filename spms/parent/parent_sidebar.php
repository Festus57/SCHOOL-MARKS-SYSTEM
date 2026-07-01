<?php
$cur         = basename($_SERVER['PHP_SELF']);
$p           = spms_parent();
$pid         = $p['id'];
$pending_req = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='pending'"))['c'];
$replied_cnt = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='replied'"))['c'];
?>
<div style="display:flex;min-height:100vh;width:100%;overflow-x:hidden">
<!-- Overlay for mobile sidebar -->
<div id="sb-overlay" onclick="document.getElementById('sb').classList.remove('open');document.body.classList.remove('sb-open')"></div>
<nav id="sb">

  <!-- Logo -->
  <div style="padding:18px 14px 14px;border-bottom:1px solid #1e1e3f">
    <div style="display:flex;align-items:center;gap:10px">
      <div style="width:38px;height:38px;background:linear-gradient(135deg,#4338ca,#7c3aed);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">🏫</div>
      <div>
        <p style="font-weight:900;color:white;font-size:14px;line-height:1.1">SPMS</p>
        <p style="color:rgba(255,255,255,.35);font-size:11px">Parent Portal</p>
      </div>
    </div>
  </div>

  <!-- Nav -->
  <div style="padding:10px 8px;flex:1;overflow-y:auto">
    <p class="sec">Navigation</p>
    <a href="dashboard.php"     class="nl <?= $cur==='dashboard.php'    ?'active':'' ?>"><i class="fa fa-home"></i> Dashboard</a>
    <a href="announcements.php" class="nl <?= $cur==='announcements.php'?'active':'' ?>"><i class="fa fa-bullhorn"></i> Announcements</a>
    <a href="reports.php"       class="nl <?= $cur==='reports.php'      ?'active':'' ?>"><i class="fa fa-chart-bar"></i> Get Reports</a>

    <p class="sec" style="margin-top:10px">My Activity</p>
    <a href="requests.php" class="nl <?= $cur==='requests.php'?'active':'' ?>">
      <i class="fa fa-question-circle"></i> My Requests
      <?php if($pending_req>0): ?>
      <span style="margin-left:auto;background:rgba(248,113,113,.25);color:#f87171;padding:1px 8px;border-radius:20px;font-size:11px;font-weight:700"><?= $pending_req ?></span>
      <?php endif; ?>
    </a>
    <?php if($replied_cnt>0): ?>
    <a href="requests.php?tab=replied" class="nl">
      <i class="fa fa-reply" style="color:#4ade80"></i>
      <span style="color:#4ade80;font-weight:600">School Replies (<?= $replied_cnt ?>)</span>
    </a>
    <?php endif; ?>

    <?php
    // Unread messages from admin
    $unread_msgs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_messages WHERE parent_id='$pid' AND sender='admin' AND is_read=0"))['c'];
    // Ready report requests
    $ready_rr    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests WHERE parent_id='$pid' AND status='ready'"))['c'];
    ?>
    <a href="messages.php" class="nl <?= $cur==='messages.php'?'active':'' ?>">
      <i class="fa fa-comments"></i> Message School
      <?php if($unread_msgs>0): ?>
      <span style="margin-left:auto;background:rgba(74,222,128,.25);color:#4ade80;padding:1px 8px;border-radius:20px;font-size:11px;font-weight:700"><?= $unread_msgs ?></span>
      <?php endif; ?>
    </a>
    <a href="my_reports.php" class="nl <?= $cur==='my_reports.php'?'active':'' ?>">
      <i class="fa fa-file-alt"></i> Report Requests
      <?php if($ready_rr>0): ?>
      <span style="margin-left:auto;background:rgba(74,222,128,.25);color:#4ade80;padding:1px 8px;border-radius:20px;font-size:11px;font-weight:700"><?= $ready_rr ?> ready</span>
      <?php endif; ?>
    </a>
  </div>

  <!-- User footer -->
  <div style="padding:12px 8px;border-top:1px solid #1e1e3f">
    <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;margin-bottom:4px">
      <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;color:white;flex-shrink:0">
        <?= strtoupper(substr($p['fullname'],0,1)) ?>
      </div>
      <div style="min-width:0">
        <p style="font-weight:600;color:white;font-size:12.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= h($p['fullname']) ?></p>
        <p style="color:rgba(255,255,255,.35);font-size:11px">Parent Account</p>
      </div>
    </div>
    <a href="../logout.php" class="nl" style="color:#f87171"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>

</nav>
