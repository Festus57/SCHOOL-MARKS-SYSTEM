<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();

// Toggle status
if (isset($_GET['toggle'])) {
    $id  = (int)$_GET['toggle'];
    $cur = mysqli_fetch_assoc(mysqli_query($conn,"SELECT status FROM spms_parents WHERE id=$id"));
    $ns  = $cur['status']==='active' ? 'inactive' : 'active';
    mysqli_query($conn,"UPDATE spms_parents SET status='$ns' WHERE id=$id");
    header("Location: parents.php"); exit();
}
// Delete parent
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM spms_parents WHERE id=$id");
    header("Location: parents.php?deleted=1"); exit();
}

$search = mysqli_real_escape_string($conn, trim($_GET['search'] ?? ''));
$where  = $search ? "WHERE p.fullname LIKE '%$search%' OR p.phone LIKE '%$search%' OR p.username LIKE '%$search%'" : '';

$parents = mysqli_query($conn,
    "SELECT p.*, s.fullname as child_name, c.class_name,
        (SELECT COUNT(*) FROM spms_requests WHERE parent_id=p.id) as req_count,
        (SELECT COUNT(*) FROM spms_messages  WHERE parent_id=p.id AND sender='parent') as msg_count
     FROM spms_parents p
     LEFT JOIN students s ON p.student_id = s.student_id
     LEFT JOIN classes  c ON s.class_id   = c.class_id
     $where
     ORDER BY p.created_at DESC");

$total = mysqli_num_rows($parents);
require_once '_layout.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
  <div>
    <h1 style="font-size:22px;font-weight:900;margin:0">👨‍👩‍👧 Parents</h1>
    <p style="color:rgba(255,255,255,.4);font-size:13px;margin:4px 0 0">Registered parents and their linked children</p>
  </div>
  <div style="background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.3);border-radius:12px;padding:8px 16px;text-align:center">
    <p style="font-size:22px;font-weight:900;color:#a78bfa;margin:0"><?= $total ?></p>
    <p style="color:rgba(255,255,255,.4);font-size:11px;margin:0">Total</p>
  </div>
</div>

<?php if (isset($_GET['deleted'])): ?>
<div style="background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.3);color:#f87171;padding:12px 16px;border-radius:12px;margin-bottom:18px">🗑️ Parent deleted.</div>
<?php endif; ?>

<!-- SEARCH -->
<form method="GET" style="margin-bottom:20px;display:flex;gap:10px">
  <input type="text" name="search" class="inp" style="flex:1;max-width:360px"
         placeholder="Search by name, phone or username..." value="<?= htmlspecialchars($search) ?>">
  <button type="submit" class="btn-p"><i class="fa fa-search"></i> Search</button>
  <?php if ($search): ?>
  <a href="parents.php" class="btn-g"><i class="fa fa-times"></i> Clear</a>
  <?php endif; ?>
</form>

<!-- TABLE -->
<div class="dcard" style="padding:0;overflow:hidden">
  <div style="overflow-x:auto">
    <table class="dtable">
      <thead>
        <tr>
          <th>#</th>
          <th>Parent Name</th>
          <th>Username</th>
          <th>Phone</th>
          <th>Child</th>
          <th>Class</th>
          <th>Requests</th>
          <th>Messages</th>
          <th>Joined</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php $i=1; while ($row = mysqli_fetch_assoc($parents)): ?>
      <tr>
        <td style="color:rgba(255,255,255,.3)"><?= $i++ ?></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;flex-shrink:0">
              <?= strtoupper(substr($row['fullname'],0,1)) ?>
            </div>
            <span style="font-weight:700;color:white"><?= htmlspecialchars($row['fullname']) ?></span>
          </div>
        </td>
        <td style="font-family:monospace;font-size:12px;color:rgba(255,255,255,.5)"><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
        <td style="font-weight:600;color:#a78bfa"><?= htmlspecialchars($row['child_name'] ?? '—') ?></td>
        <td>
          <?php if ($row['class_name']): ?>
          <span class="badge b-b"><?= htmlspecialchars($row['class_name']) ?></span>
          <?php else: ?>
          <span style="color:rgba(255,255,255,.3);font-size:12px">—</span>
          <?php endif; ?>
        </td>
        <td>
          <a href="requests.php?filter=all&search=<?= urlencode($row['fullname']) ?>"
             style="color:#fb923c;font-weight:700;text-decoration:none;font-size:13px">
            <?= $row['req_count'] ?>
          </a>
        </td>
        <td>
          <a href="messages.php?pid=<?= $row['id'] ?>"
             style="color:#60a5fa;font-weight:700;text-decoration:none;font-size:13px">
            <?= $row['msg_count'] ?>
          </a>
        </td>
        <td style="color:rgba(255,255,255,.35);font-size:11px"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
        <td>
          <span class="badge <?= $row['status']==='active'?'b-g':'b-r' ?>"><?= $row['status'] ?></span>
        </td>
        <td>
          <div style="display:flex;gap:6px;flex-wrap:nowrap">
            <a href="parents.php?toggle=<?= $row['id'] ?>"
               style="<?= $row['status']==='active'?'background:rgba(251,191,36,.15);color:#fbbf24':'background:rgba(74,222,128,.15);color:#4ade80' ?>;padding:5px 10px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none">
              <?= $row['status']==='active'?'Deactivate':'Activate' ?>
            </a>
            <a href="messages.php?pid=<?= $row['id'] ?>"
               style="background:rgba(96,165,250,.15);color:#60a5fa;padding:5px 10px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none">
              <i class="fa fa-comment"></i>
            </a>
            <a href="parents.php?delete=<?= $row['id'] ?>"
               style="background:rgba(248,113,113,.15);color:#f87171;padding:5px 10px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none"
               onclick="return confirm('Delete parent <?= htmlspecialchars(addslashes($row['fullname'])) ?>? This cannot be undone.')">
              <i class="fa fa-trash"></i>
            </a>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php if ($total === 0): ?>
      <tr>
        <td colspan="11" style="text-align:center;padding:50px;color:rgba(255,255,255,.3)">
          <div style="font-size:40px;margin-bottom:10px">👥</div>
          <?= $search ? "No parents matching \"$search\"." : 'No parents registered yet.' ?>
        </td>
      </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '_layout_end.php'; ?>
