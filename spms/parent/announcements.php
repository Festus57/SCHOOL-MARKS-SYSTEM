<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];

// Post comment
if (isset($_POST['submit_comment'])) {
    $ann_id = (int)$_POST['ann_id'];
    $txt    = mysqli_real_escape_string($conn, trim($_POST['comment']));
    if ($txt) mysqli_query($conn,"INSERT INTO spms_comments (announcement_id,parent_id,comment) VALUES ('$ann_id','$pid','$txt')");
    header("Location: announcements.php?id=$ann_id#comments"); exit();
}

// Single view
$view_id  = (int)($_GET['id'] ?? 0);
$ann      = null;
$comments = [];
if ($view_id) {
    $ann = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM spms_announcements WHERE id='$view_id'"));
    if ($ann) {
        $cr = mysqli_query($conn,"SELECT c.*,p.fullname FROM spms_comments c JOIN spms_parents p ON c.parent_id=p.id WHERE c.announcement_id='$view_id' ORDER BY c.created_at ASC");
        while ($r = mysqli_fetch_assoc($cr)) $comments[] = $r;
    }
}

// All announcements
$all = mysqli_query($conn,"SELECT a.*,(SELECT COUNT(*) FROM spms_comments sc WHERE sc.announcement_id=a.id) as cc FROM spms_announcements a ORDER BY a.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Announcements — SPMS</title>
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
      <button onclick="document.getElementById('sb').classList.toggle('open')" style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer" class="mob-menu-btn">
        <i class="fa fa-bars"></i>
      </button>
      <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
      <span style="color:rgba(255,255,255,.3);font-size:12px">· Announcements</span>
    </div>
    <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
  </div>

  <div class="page-content">

    <?php if ($ann): ?>
    <!-- ── SINGLE ANNOUNCEMENT ── -->
    <div style="margin-bottom:16px">
      <a href="announcements.php" style="color:#818cf8;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#1a1a2e;border-radius:10px;border:1px solid #252545">
        <i class="fa fa-arrow-left" style="font-size:11px"></i> Back to all
      </a>
    </div>

    <?php
    $icons = ['general'=>'📣','exam'=>'📝','event'=>'🎉','fee'=>'💰','discipline'=>'⚠️','other'=>'📌'];
    $ico   = $icons[$ann['type']] ?? '📣';
    $type_colors = ['general'=>'#818cf8','exam'=>'#c084fc','event'=>'#4ade80','fee'=>'#fb923c','discipline'=>'#f87171','other'=>'#94a3b8'];
    $tc = $type_colors[$ann['type']] ?? '#818cf8';
    ?>
    <div class="dcard" style="margin-bottom:20px">
      <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:14px">
        <div style="width:52px;height:52px;background:rgba(99,102,241,.2);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0"><?= $ico ?></div>
        <div>
          <span style="background:rgba(99,102,241,.2);color:<?= $tc ?>;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700"><?= ucfirst($ann['type']) ?></span>
          <h2 style="color:white;font-size:20px;font-weight:900;margin:6px 0 0"><?= h($ann['title']) ?></h2>
          <p style="color:rgba(255,255,255,.35);font-size:12px;margin-top:4px"><?= time_ago($ann['created_at']) ?></p>
        </div>
      </div>
      <div style="background:rgba(255,255,255,.03);border:1px solid #252545;border-radius:14px;padding:18px;color:rgba(255,255,255,.75);font-size:13px;line-height:1.7;white-space:pre-line">
        <?= nl2br(h($ann['content'])) ?>
      </div>
    </div>

    <!-- COMMENTS -->
    <div class="dcard" id="comments">
      <h3 style="color:white;font-weight:800;font-size:15px;margin-bottom:16px">
        💬 Comments (<?= count($comments) ?>)
      </h3>

      <?php foreach ($comments as $cm): ?>
      <div style="display:flex;align-items:flex-start;gap:10px;padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid #1e1e3f">
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:12px;flex-shrink:0">
          <?= strtoupper(substr($cm['fullname'],0,1)) ?>
        </div>
        <div style="flex:1;background:rgba(255,255,255,.04);border:1px solid #252545;border-radius:12px;padding:10px 14px">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px">
            <span style="font-weight:700;color:white;font-size:12.5px"><?= h($cm['fullname']) ?></span>
            <span style="color:rgba(255,255,255,.3);font-size:11px"><?= time_ago($cm['created_at']) ?></span>
          </div>
          <p style="color:rgba(255,255,255,.65);font-size:13px;line-height:1.5"><?= nl2br(h($cm['comment'])) ?></p>
        </div>
      </div>
      <?php endforeach; ?>

      <?php if (!$comments): ?>
      <p style="color:rgba(255,255,255,.3);text-align:center;padding:20px 0;font-size:13px">No comments yet. Be the first to comment.</p>
      <?php endif; ?>

      <!-- ADD COMMENT -->
      <form method="POST" style="display:flex;align-items:flex-start;gap:10px;margin-top:8px">
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:12px;flex-shrink:0">
          <?= strtoupper(substr($p['fullname'],0,1)) ?>
        </div>
        <div style="flex:1">
          <input type="hidden" name="ann_id" value="<?= $ann['id'] ?>">
          <textarea name="comment" rows="2" required class="inp" style="margin-bottom:8px" placeholder="Write a comment..."></textarea>
          <button type="submit" name="submit_comment" class="btn-p"><i class="fa fa-paper-plane"></i> Post Comment</button>
        </div>
      </form>
    </div>

    <?php else: ?>
    <!-- ── ALL ANNOUNCEMENTS ── -->
    <div style="margin-bottom:20px">
      <h2 style="color:white;font-size:20px;font-weight:900;margin:0 0 4px">📢 School Announcements</h2>
      <p style="color:rgba(255,255,255,.4);font-size:13px">Stay updated with school news, events and notices</p>
    </div>

    <div style="display:flex;flex-direction:column;gap:12px">
    <?php $ac=0; while ($a = mysqli_fetch_assoc($all)): $ac++;
      $ico  = $icons[$a['type']] ?? '📣';
      $tc   = $type_colors[$a['type']] ?? '#818cf8';
    ?>
    <a href="announcements.php?id=<?= $a['id'] ?>" class="ann-item" style="display:flex;align-items:center;gap:14px;padding:16px;border-radius:14px;text-decoration:none;background:#1a1a2e;border:1px solid #252545;transition:.2s"
       onmouseover="this.style.borderColor='#4338ca';this.style.background='#1e1e38'"
       onmouseout="this.style.borderColor='#252545';this.style.background='#1a1a2e'">
      <div style="width:44px;height:44px;border-radius:12px;background:rgba(99,102,241,.15);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0"><?= $ico ?></div>
      <div style="flex:1;min-width:0">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px">
          <span style="background:rgba(99,102,241,.2);color:<?= $tc ?>;padding:2px 9px;border-radius:20px;font-size:10px;font-weight:700"><?= ucfirst($a['type']) ?></span>
          <span style="color:rgba(255,255,255,.3);font-size:11px"><?= time_ago($a['created_at']) ?></span>
        </div>
        <p style="font-weight:700;color:white;font-size:13px;margin:0 0 2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= h($a['title']) ?></p>
        <p style="color:rgba(255,255,255,.4);font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= h(mb_substr($a['content'],0,80)) ?></p>
        <?php if ($a['cc']>0): ?>
        <span style="color:#818cf8;font-size:11px;margin-top:4px;display:inline-block"><i class="fa fa-comment" style="margin-right:3px"></i><?= $a['cc'] ?> comment<?= $a['cc']>1?'s':'' ?></span>
        <?php endif; ?>
      </div>
      <i class="fa fa-chevron-right" style="color:rgba(255,255,255,.2);font-size:12px;flex-shrink:0"></i>
    </a>
    <?php endwhile; if (!$ac): ?>
    <div style="text-align:center;padding:60px 20px;background:#1a1a2e;border-radius:16px;border:1px solid #252545">
      <div style="font-size:48px;margin-bottom:12px">📭</div>
      <p style="color:rgba(255,255,255,.5);font-size:14px">No announcements yet.</p>
    </div>
    <?php endif; ?>
    </div>
    <?php endif; ?>

  </div>
  <div style="background:#12122a;border-top:1px solid #1e1e3f;padding:14px 24px;text-align:center;color:rgba(255,255,255,.2);font-size:12px">
    © <?= date('Y') ?> SPMS · School Parent Management System
  </div>
</div>
</div>
</body>
</html>
