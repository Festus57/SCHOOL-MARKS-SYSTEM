<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

// Create uploads directory if missing
$upload_dir = __DIR__ . '/../assets/report_files/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

$success = $error = '';

// ── UPLOAD FILE & UPDATE STATUS ──────────────────────────────
if (isset($_POST['upload_report'])) {
    $rid       = (int)$_POST['req_id'];
    $status    = $_POST['status'];
    $note      = mysqli_real_escape_string($conn, trim($_POST['admin_note']));
    $file_name = '';
    $file_path = '';

    // Handle file upload
    if (!empty($_FILES['report_file']['name'])) {
        $orig     = basename($_FILES['report_file']['name']);
        $ext      = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $allowed  = ['pdf','doc','docx','xls','xlsx','jpg','jpeg','png'];

        if (!in_array($ext, $allowed)) {
            $error = "File type not allowed. Allowed: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG.";
        } elseif ($_FILES['report_file']['size'] > 10 * 1024 * 1024) {
            $error = "File too large. Maximum size is 10MB.";
        } else {
            $file_name = $orig;
            $file_path = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
            if (!move_uploaded_file($_FILES['report_file']['tmp_name'], $upload_dir . $file_path)) {
                $error = "File upload failed. Check server permissions.";
                $file_path = '';
            }
        }
    }

    if (!$error) {
        if ($file_path) {
            $fn = mysqli_real_escape_string($conn, $file_name);
            $fp = mysqli_real_escape_string($conn, $file_path);
            mysqli_query($conn,
                "UPDATE spms_report_requests
                 SET status='$status', admin_note='$note', file_name='$fn', file_path='$fp'
                 WHERE id=$rid");
        } else {
            mysqli_query($conn,
                "UPDATE spms_report_requests
                 SET status='$status', admin_note='$note'
                 WHERE id=$rid");
        }
        $success = "Report request updated successfully.";
    }
}

// ── DELETE REQUEST ────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $rid = (int)$_GET['delete'];
    // Also delete file if exists
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT file_path FROM spms_report_requests WHERE id=$rid"));
    if ($row && $row['file_path'] && file_exists($upload_dir . $row['file_path'])) {
        unlink($upload_dir . $row['file_path']);
    }
    mysqli_query($conn,"DELETE FROM spms_report_requests WHERE id=$rid");
    header("Location: report_requests.php?deleted=1"); exit();
}

// ── LOAD DATA ─────────────────────────────────────────────────
$filter = $_GET['status'] ?? 'all';
$where  = $filter === 'all' ? '' : "WHERE r.status='".mysqli_real_escape_string($conn,$filter)."'";

$requests = mysqli_query($conn,
    "SELECT r.*, p.fullname as parent_name, p.phone as parent_phone
     FROM spms_report_requests r
     JOIN spms_parents p ON r.parent_id = p.id
     $where
     ORDER BY
       CASE r.status WHEN 'pending' THEN 0 WHEN 'processing' THEN 1 WHEN 'ready' THEN 2 ELSE 3 END,
       r.created_at DESC");

$counts = [];
foreach (['all','pending','processing','ready','rejected'] as $s) {
    $w = $s === 'all' ? '' : "WHERE status='$s'";
    $counts[$s] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_report_requests $w"))['c'];
}

$status_colors = [
    'pending'    => ['rgba(251,191,36,.15)','#fbbf24'],
    'processing' => ['rgba(96,165,250,.15)','#60a5fa'],
    'ready'      => ['rgba(74,222,128,.15)','#4ade80'],
    'rejected'   => ['rgba(248,113,113,.15)','#f87171'],
];

$cur_page = 'report_requests.php';
require_once '_layout.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px">
  <div>
    <h1 style="font-size:22px;font-weight:900;margin:0">📋 Parent Report Requests</h1>
    <p style="color:rgba(255,255,255,.4);font-size:13px;margin:5px 0 0">
      Review requests, upload reports and notify parents
    </p>
  </div>
  <div style="background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.3);border-radius:12px;padding:8px 16px;text-align:center">
    <p style="font-size:22px;font-weight:900;color:#a78bfa;margin:0"><?= $counts['pending'] ?></p>
    <p style="color:rgba(255,255,255,.4);font-size:11px;margin:0">Pending</p>
  </div>
</div>

<?php if ($success): ?>
<div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:14px 18px;border-radius:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
  <i class="fa fa-check-circle" style="font-size:16px"></i> <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:#f87171;padding:14px 18px;border-radius:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
  <i class="fa fa-times-circle" style="font-size:16px"></i> <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
<div style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:#f87171;padding:12px 18px;border-radius:14px;margin-bottom:20px">
  🗑️ Request deleted.
</div>
<?php endif; ?>

<!-- STATUS FILTER TABS -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
  <?php foreach (['all'=>'All','pending'=>'Pending','processing'=>'Processing','ready'=>'Ready','rejected'=>'Rejected'] as $k=>$v): ?>
  <a href="report_requests.php?status=<?=$k?>"
     style="padding:8px 18px;border-radius:12px;font-size:12px;font-weight:700;text-decoration:none;transition:.2s;display:flex;align-items:center;gap:6px;
            <?= $filter===$k?'background:linear-gradient(135deg,#312e81,#4338ca);color:white':'background:#1a1a2e;color:rgba(255,255,255,.5);border:1px solid #252545' ?>">
    <?=$v?>
    <span style="background:rgba(255,255,255,.15);padding:1px 7px;border-radius:20px;font-size:10px"><?=$counts[$k]?></span>
  </a>
  <?php endforeach; ?>
</div>

<!-- REQUESTS LIST -->
<?php $rc=0; while ($req = mysqli_fetch_assoc($requests)): $rc++;
  [$sbg,$scol] = $status_colors[$req['status']] ?? ['rgba(148,163,184,.1)','#94a3b8'];
?>
<div class="dcard" style="margin-bottom:14px">
  <div style="display:grid;grid-template-columns:1fr auto;gap:16px;align-items:start">

    <!-- LEFT: Request info -->
    <div>
      <!-- Parent info + status -->
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;flex-wrap:wrap">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:14px;color:white;flex-shrink:0">
          <?= strtoupper(substr($req['parent_name'],0,1)) ?>
        </div>
        <div>
          <p style="font-weight:700;color:white;font-size:14px;margin:0"><?= htmlspecialchars($req['parent_name']) ?></p>
          <?php if ($req['parent_phone']): ?>
          <p style="color:rgba(255,255,255,.4);font-size:11px;margin:1px 0 0"><?= htmlspecialchars($req['parent_phone']) ?></p>
          <?php endif; ?>
        </div>
        <span style="background:<?=$sbg?>;color:<?=$scol?>;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700">
          <?= ucfirst($req['status']) ?>
        </span>
        <?php if ($req['status']==='pending'): ?>
        <span style="background:rgba(251,191,36,.1);color:#fbbf24;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:600;border:1px solid rgba(251,191,36,.2)">
          ⏳ Awaiting your action
        </span>
        <?php endif; ?>
      </div>

      <!-- Report details -->
      <div style="background:rgba(255,255,255,.04);border:1px solid #252545;border-radius:12px;padding:12px 14px;margin-bottom:12px">
        <div style="display:flex;gap:16px;flex-wrap:wrap">
          <div>
            <p style="color:rgba(255,255,255,.3);font-size:10px;font-weight:700;text-transform:uppercase;margin:0 0 2px">Report Type</p>
            <p style="color:white;font-weight:700;font-size:14px;margin:0"><?= htmlspecialchars($req['report_type']) ?></p>
          </div>
          <?php if ($req['description']): ?>
          <div>
            <p style="color:rgba(255,255,255,.3);font-size:10px;font-weight:700;text-transform:uppercase;margin:0 0 2px">Details</p>
            <p style="color:rgba(255,255,255,.6);font-size:13px;margin:0"><?= htmlspecialchars($req['description']) ?></p>
          </div>
          <?php endif; ?>
          <div>
            <p style="color:rgba(255,255,255,.3);font-size:10px;font-weight:700;text-transform:uppercase;margin:0 0 2px">Requested</p>
            <p style="color:rgba(255,255,255,.5);font-size:12px;margin:0"><?= date('d M Y H:i',strtotime($req['created_at'])) ?></p>
          </div>
        </div>
      </div>

      <!-- Current file if any -->
      <?php if ($req['file_path'] && $req['status']==='ready'): ?>
      <div style="background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.2);border-radius:12px;padding:10px 14px;margin-bottom:12px;display:flex;align-items:center;gap:10px">
        <i class="fa fa-file-alt" style="color:#4ade80;font-size:16px"></i>
        <div style="flex:1;min-width:0">
          <p style="color:#4ade80;font-weight:600;font-size:13px;margin:0"><?= htmlspecialchars($req['file_name']) ?></p>
          <p style="color:rgba(255,255,255,.35);font-size:11px;margin:0">Uploaded report file</p>
        </div>
        <a href="../assets/report_files/<?= htmlspecialchars($req['file_path']) ?>"
           target="_blank"
           style="background:rgba(74,222,128,.2);color:#4ade80;padding:6px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none">
          <i class="fa fa-eye mr-1"></i> Preview
        </a>
      </div>
      <?php endif; ?>

      <!-- Admin note if any -->
      <?php if ($req['admin_note']): ?>
      <div style="background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);border-radius:12px;padding:10px 14px;margin-bottom:12px">
        <p style="color:#818cf8;font-size:10px;font-weight:700;text-transform:uppercase;margin:0 0 4px">Your Previous Note:</p>
        <p style="color:rgba(255,255,255,.6);font-size:13px;margin:0"><?= nl2br(htmlspecialchars($req['admin_note'])) ?></p>
      </div>
      <?php endif; ?>

      <!-- ACTION FORM -->
      <details <?= $req['status']==='pending'?'open':'' ?> style="margin-top:4px">
        <summary style="color:#a78bfa;font-size:13px;font-weight:600;cursor:pointer;padding:8px 0;list-style:none;display:flex;align-items:center;gap:6px">
          <i class="fa fa-upload" style="font-size:12px"></i>
          <?= $req['status']==='pending'?'Upload Report & Respond':'Update / Re-upload' ?>
          <i class="fa fa-chevron-down" style="font-size:10px;margin-left:auto"></i>
        </summary>
        <form method="POST" enctype="multipart/form-data"
              style="background:rgba(255,255,255,.04);border:1px solid #252545;border-radius:12px;padding:16px;margin-top:8px;display:flex;flex-direction:column;gap:12px">
          <input type="hidden" name="req_id" value="<?= $req['id'] ?>">

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div>
              <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">
                Upload Report File
                <span style="font-weight:400;text-transform:none;color:rgba(255,255,255,.3)"> (PDF, DOC, DOCX, XLS, JPG — max 10MB)</span>
              </label>
              <input type="file" name="report_file" class="inp" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                     style="background:#1e1e38;color:rgba(255,255,255,.7)">
            </div>
            <div>
              <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">
                Update Status <span style="color:#f87171">*</span>
              </label>
              <select name="status" class="inp" required>
                <option value="processing" <?=$req['status']==='processing'?'selected':''?>>🔄 Processing</option>
                <option value="ready"      <?=$req['status']==='ready'     ?'selected':''?>>✅ Ready (file uploaded)</option>
                <option value="rejected"   <?=$req['status']==='rejected'  ?'selected':''?>>❌ Rejected</option>
              </select>
            </div>
          </div>

          <div>
            <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">
              Note to Parent
            </label>
            <textarea name="admin_note" class="inp" rows="2"
                      placeholder="Optional message to the parent (e.g. 'Your Term 1 report is attached.' or reason for rejection...)"><?= htmlspecialchars($req['admin_note']??'') ?></textarea>
          </div>

          <div>
            <button type="submit" name="upload_report" class="btn-p">
              <i class="fa fa-paper-plane"></i> Send to Parent
            </button>
          </div>
        </form>
      </details>
    </div>

    <!-- RIGHT: Delete -->
    <div>
      <a href="report_requests.php?delete=<?=$req['id']?>"
         style="background:rgba(248,113,113,.1);color:#f87171;border:1px solid rgba(248,113,113,.2);padding:8px 12px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:5px"
         onclick="return confirm('Delete this request?')">
        <i class="fa fa-trash"></i>
      </a>
    </div>

  </div>
</div>
<?php endwhile; ?>

<?php if (!$rc): ?>
<div class="dcard" style="text-align:center;padding:60px">
  <div style="font-size:52px;margin-bottom:16px">📭</div>
  <p style="font-weight:700;color:rgba(255,255,255,.5);font-size:15px;margin:0 0 6px">No report requests</p>
  <p style="color:rgba(255,255,255,.3);font-size:13px">
    <?= $filter==='all'?'No parents have submitted report requests yet.':'No '.$filter.' requests found.' ?>
  </p>
</div>
<?php endif; ?>

<?php require_once '_layout_end.php'; ?>
