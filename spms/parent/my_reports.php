<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];

// Submit new report request
if (isset($_POST['request'])) {
    $rtype = mysqli_real_escape_string($conn, trim($_POST['report_type']));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    if ($rtype) {
        mysqli_query($conn,
            "INSERT INTO spms_report_requests (parent_id, report_type, description)
             VALUES ('$pid','$rtype','$desc')");
        header("Location: my_reports.php?sent=1"); exit();
    }
}

// Cancel request
if (isset($_GET['cancel'])) {
    $rid = (int)$_GET['cancel'];
    mysqli_query($conn,
        "DELETE FROM spms_report_requests
         WHERE id=$rid AND parent_id='$pid' AND status='pending'");
    header("Location: my_reports.php"); exit();
}

$requests = mysqli_query($conn,
    "SELECT * FROM spms_report_requests WHERE parent_id='$pid' ORDER BY created_at DESC");
$cur = 'my_reports.php';

$status_map = [
    'pending'    => ['b-y',  '⏳ Pending',    'Submitted – waiting for admin to process'],
    'processing' => ['b-b',  '🔄 Processing', 'Admin is preparing your report'],
    'ready'      => ['b-g',  '✅ Ready',       'Your report is ready to download'],
    'rejected'   => ['b-r',  '❌ Rejected',    'Admin could not process this request'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>My Report Requests — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
<?php ob_start(); include 'parent_style.css.php'; echo ob_get_clean(); ?>
</style>
</head>
<body>
<?php include 'parent_sidebar.php'; ?>

<div id="main">
  <div id="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button onclick="document.getElementById('sb').classList.toggle('open')"
              style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer" class="mob-menu-btn">
        <i class="fa fa-bars"></i>
      </button>
      <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
      <span style="color:rgba(255,255,255,.3);font-size:12px">· Report Requests</span>
    </div>
    <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
  </div>

  <div class="page-content">

    <!-- PAGE HEADER -->
    <div style="margin-bottom:20px">
      <h2 style="color:white;font-size:20px;font-weight:900;margin:0 0 4px">📄 My Report Requests</h2>
      <p style="color:rgba(255,255,255,.4);font-size:13px">Request a report from the school admin. They will prepare and upload it for you to download.</p>
    </div>

    <!-- SUCCESS -->
    <?php if (isset($_GET['sent'])): ?>
    <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:14px 18px;border-radius:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
      <i class="fa fa-check-circle" style="font-size:16px"></i>
      Request submitted! The admin will review and upload your report soon.
    </div>
    <?php endif; ?>

    <!-- READY REPORTS BANNER — shows prominently when admin has uploaded reports -->
    <?php
    $ready_reports = mysqli_query($conn,
        "SELECT * FROM spms_report_requests WHERE parent_id='$pid' AND status='ready' ORDER BY updated_at DESC");
    $ready_count   = mysqli_num_rows($ready_reports);
    if ($ready_count > 0):
    ?>
    <div style="background:linear-gradient(135deg,rgba(22,163,74,.2),rgba(74,222,128,.1));border:2px solid rgba(74,222,128,.4);border-radius:18px;padding:20px;margin-bottom:24px">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
        <div style="width:44px;height:44px;background:rgba(74,222,128,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">📬</div>
        <div>
          <p style="color:#4ade80;font-weight:900;font-size:16px;margin:0">
            <?= $ready_count ?> Report<?= $ready_count>1?'s are':' is'?> Ready to Download!
          </p>
          <p style="color:rgba(255,255,255,.5);font-size:12px;margin:3px 0 0">The school admin has uploaded your requested report<?= $ready_count>1?'s':'' ?>. Download below.</p>
        </div>
      </div>
      <?php while ($rr = mysqli_fetch_assoc($ready_reports)): ?>
      <div style="background:rgba(255,255,255,.06);border:1px solid rgba(74,222,128,.25);border-radius:14px;padding:14px 16px;margin-bottom:10px;display:flex;align-items:center;gap:14px;flex-wrap:wrap">
        <div style="font-size:18px">📄</div>
        <div style="flex:1;min-width:0">
          <p style="font-weight:700;color:white;font-size:14px;margin:0 0 2px"><?= htmlspecialchars($rr['report_type']) ?></p>
          <?php if ($rr['admin_note']): ?>
          <p style="color:rgba(255,255,255,.6);font-size:12px;margin:0 0 3px">
            <i class="fa fa-comment-alt" style="color:#818cf8;margin-right:4px"></i>
            <?= htmlspecialchars($rr['admin_note']) ?>
          </p>
          <?php endif; ?>
          <p style="color:rgba(255,255,255,.3);font-size:11px;margin:0">
            Ready since: <?= date('d M Y H:i', strtotime($rr['updated_at'])) ?>
          </p>
        </div>
        <?php if ($rr['file_path']): ?>
        <a href="../assets/report_files/<?= htmlspecialchars($rr['file_path']) ?>"
           download="<?= htmlspecialchars($rr['file_name'] ?? 'report') ?>"
           style="background:linear-gradient(135deg,#16a34a,#22c55e);color:white;padding:10px 20px;border-radius:12px;font-weight:700;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;flex-shrink:0;white-space:nowrap">
          <i class="fa fa-download"></i> Download
          <?php if ($rr['file_name']): ?>
          <span style="font-weight:400;font-size:11px;opacity:.8">(<?= htmlspecialchars($rr['file_name']) ?>)</span>
          <?php endif; ?>
        </a>
        <?php else: ?>
        <span style="color:rgba(255,255,255,.4);font-size:12px">No file attached</span>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- NEW REQUEST FORM -->
    <div class="dcard" style="margin-bottom:24px">
      <h3 style="color:white;font-weight:800;font-size:15px;margin:0 0 16px;display:flex;align-items:center;gap:8px">
        <i class="fa fa-plus-circle" style="color:#a78bfa"></i> Request a New Report
      </h3>
      <form method="POST" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div>
          <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
            Report Type <span style="color:#f87171">*</span>
          </label>
          <select name="report_type" class="inp" required>
            <option value="">-- Select Report Type --</option>
            <optgroup label="Academic Reports">
              <option value="Term 1 Report Card">Term 1 Report Card</option>
              <option value="Term 2 Report Card">Term 2 Report Card</option>
              <option value="Term 3 Report Card">Term 3 Report Card</option>
              <option value="Annual/Year Report">Annual / Year Report</option>
              <option value="Class Result Sheet">Class Result Sheet</option>
            </optgroup>
            <optgroup label="Other Documents">
              <option value="Fee Statement">Fee Statement / Balance</option>
              <option value="Attendance Report">Attendance Report</option>
              <option value="Discipline Record">Discipline Record</option>
              <option value="Enrollment Certificate">Enrollment Certificate</option>
              <option value="Other">Other (describe below)</option>
            </optgroup>
          </select>
        </div>
        <div>
          <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">
            Additional Details
          </label>
          <input type="text" name="description" class="inp"
                 placeholder="e.g. Term 1 2026, or specific requirements">
        </div>
        <div style="grid-column:1/-1">
          <button type="submit" name="request" class="btn-p">
            <i class="fa fa-paper-plane"></i> Submit Request
          </button>
        </div>
      </form>
    </div>

    <!-- HOW IT WORKS -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:24px">
      <?php foreach ([
        ['fa-paper-plane','#a78bfa','1. Submit','Choose report type and submit your request'],
        ['fa-cogs',       '#60a5fa','2. Admin Prepares','School admin reviews and uploads your report'],
        ['fa-download',   '#4ade80','3. Download','You receive notification and can download the file'],
      ] as [$ico,$col,$title,$desc]): ?>
      <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:16px;text-align:center">
        <i class="fa <?=$ico?>" style="font-size:22px;color:<?=$col?>;margin-bottom:8px;display:block"></i>
        <p style="font-weight:700;color:white;font-size:13px;margin:0 0 4px"><?=$title?></p>
        <p style="color:rgba(255,255,255,.4);font-size:11px;line-height:1.4"><?=$desc?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- MY REQUESTS LIST -->
    <div class="dcard">
      <h3 style="color:white;font-weight:800;font-size:15px;margin:0 0 16px">📋 My Requests History</h3>

      <?php $rc=0; while ($req = mysqli_fetch_assoc($requests)): $rc++;
        [$bc,$sl,$sh] = $status_map[$req['status']] ?? ['b-v','Unknown',''];
      ?>
      <div style="border:1px solid #252545;border-radius:14px;padding:16px;margin-bottom:12px;last-child:margin-bottom:0">
        <div style="display:flex;align-items:flex-start;gap:14px">

          <!-- Icon -->
          <div style="width:44px;height:44px;background:rgba(99,102,241,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">📄</div>

          <!-- Details -->
          <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
              <span style="font-weight:700;color:white;font-size:14px"><?= htmlspecialchars($req['report_type']) ?></span>
              <span class="badge <?=$bc?>"><?=$sl?></span>
            </div>
            <?php if ($req['description']): ?>
            <p style="color:rgba(255,255,255,.5);font-size:12px;margin:0 0 4px"><?= htmlspecialchars($req['description']) ?></p>
            <?php endif; ?>
            <p style="color:rgba(255,255,255,.25);font-size:11px;margin:0">
              Requested: <?= date('d M Y H:i', strtotime($req['created_at'])) ?>
              <?php if ($req['updated_at'] && $req['updated_at'] !== $req['created_at']): ?>
              · Updated: <?= date('d M Y H:i', strtotime($req['updated_at'])) ?>
              <?php endif; ?>
            </p>

            <!-- Admin note -->
            <?php if ($req['admin_note']): ?>
            <div style="background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);border-radius:10px;padding:10px 12px;margin-top:10px">
              <p style="color:#818cf8;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin:0 0 4px">
                🏫 Admin Note:
              </p>
              <p style="color:rgba(255,255,255,.7);font-size:13px;margin:0"><?= nl2br(htmlspecialchars($req['admin_note'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Download button if ready -->
            <?php if ($req['status'] === 'ready' && $req['file_path']): ?>
            <div style="margin-top:12px">
              <a href="../assets/report_files/<?= htmlspecialchars($req['file_path']) ?>"
                 download="<?= htmlspecialchars($req['file_name'] ?? 'report') ?>"
                 style="background:linear-gradient(135deg,#16a34a,#22c55e);color:white;padding:10px 20px;border-radius:12px;font-weight:700;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                <i class="fa fa-download"></i> Download Report
                <?php if ($req['file_name']): ?>
                <span style="font-weight:400;font-size:11px;opacity:.8">(<?= htmlspecialchars($req['file_name']) ?>)</span>
                <?php endif; ?>
              </a>
            </div>
            <?php endif; ?>
          </div>

          <!-- Cancel if pending -->
          <?php if ($req['status'] === 'pending'): ?>
          <a href="my_reports.php?cancel=<?=$req['id']?>"
             style="background:rgba(248,113,113,.1);color:#f87171;border:1px solid rgba(248,113,113,.2);padding:6px 12px;border-radius:10px;font-size:11px;font-weight:600;text-decoration:none;flex-shrink:0"
             onclick="return confirm('Cancel this request?')">
            <i class="fa fa-times"></i> Cancel
          </a>
          <?php endif; ?>

        </div>
      </div>
      <?php endwhile; ?>

      <?php if (!$rc): ?>
      <div style="text-align:center;padding:50px;color:rgba(255,255,255,.3)">
        <div style="font-size:48px;margin-bottom:12px">📭</div>
        <p style="font-weight:600;color:rgba(255,255,255,.4)">No report requests yet</p>
        <p style="font-size:12px;margin-top:4px">Use the form above to request your first report from the school.</p>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- page-content -->
  <div style="background:#12122a;border-top:1px solid #1e1e3f;padding:12px 24px;text-align:center;color:rgba(255,255,255,.2);font-size:12px">
    © <?= date('Y') ?> SPMS · School Parent Management System
  </div>
</div>
</div>

</body>
</html>
