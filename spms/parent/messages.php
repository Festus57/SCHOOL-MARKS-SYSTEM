<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];

// Send message
if (isset($_POST['send'])) {
    $msg = mysqli_real_escape_string($conn, trim($_POST['message']));
    if ($msg) {
        mysqli_query($conn,
            "INSERT INTO spms_messages (parent_id, sender, message)
             VALUES ('$pid', 'parent', '$msg')");
    }
    header("Location: messages.php"); exit();
}

// Mark admin messages as read when parent opens chat
mysqli_query($conn,
    "UPDATE spms_messages SET is_read=1
     WHERE parent_id='$pid' AND sender='admin' AND is_read=0");

// Load conversation
$msgs = [];
$res  = mysqli_query($conn,
    "SELECT * FROM spms_messages WHERE parent_id='$pid' ORDER BY created_at ASC");
while ($r = mysqli_fetch_assoc($res)) $msgs[] = $r;

$cur = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Messages — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
<?php ob_start(); include 'parent_style.css.php'; echo ob_get_clean(); ?>
.bubble-parent {
    background:linear-gradient(135deg,#4338ca,#6366f1);
    color:white; border-radius:18px 18px 4px 18px;
    padding:10px 14px; max-width:70%;
    font-size:13px; line-height:1.5;
    box-shadow:0 2px 8px rgba(99,102,241,.3);
}
.bubble-admin {
    background:#1e1e38; color:rgba(255,255,255,.85);
    border:1px solid #2a2a4e;
    border-radius:18px 18px 18px 4px;
    padding:10px 14px; max-width:70%;
    font-size:13px; line-height:1.5;
}
.chat-time { font-size:10px; color:rgba(255,255,255,.3); margin-top:4px; }
#chatBox::-webkit-scrollbar { width:4px; }
#chatBox::-webkit-scrollbar-thumb { background:rgba(255,255,255,.1); border-radius:4px; }
</style>
</head>
<body>
<?php include 'parent_sidebar.php'; ?>

<div id="main">
  <!-- TOPBAR -->
  <div id="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button onclick="document.getElementById('sb').classList.toggle('open')"
              style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer" class="mob-menu-btn">
        <i class="fa fa-bars"></i>
      </button>
      <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
      <span style="color:rgba(255,255,255,.3);font-size:12px">· Messages</span>
    </div>
    <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
  </div>

  <div class="page-content" style="display:flex;flex-direction:column;height:calc(100vh - 53px)">

    <!-- CHAT HEADER -->
    <div style="background:#1a1a2e;border:1px solid #252545;border-radius:18px 18px 0 0;padding:16px 20px;display:flex;align-items:center;gap:14px;flex-shrink:0">
      <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">🛡️</div>
      <div>
        <p style="font-weight:800;color:white;font-size:15px;margin:0">School Administration</p>
        <p style="color:rgba(255,255,255,.4);font-size:12px;margin:2px 0 0">SPMS Admin · Send any question or concern</p>
      </div>
      <div style="margin-left:auto;text-align:right">
        <span style="background:rgba(74,222,128,.2);color:#4ade80;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700">
          <span style="width:6px;height:6px;background:#4ade80;border-radius:50%;display:inline-block;margin-right:4px;vertical-align:middle"></span>
          Online
        </span>
      </div>
    </div>

    <!-- MESSAGES AREA -->
    <div id="chatBox" style="flex:1;overflow-y:auto;background:#12122a;border-left:1px solid #252545;border-right:1px solid #252545;padding:20px;display:flex;flex-direction:column;gap:14px;min-height:0">

      <?php if (empty($msgs)): ?>
      <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px">
        <div style="font-size:56px;margin-bottom:12px">💬</div>
        <p style="color:white;font-weight:700;font-size:16px;margin:0 0 6px">Start a Conversation</p>
        <p style="color:rgba(255,255,255,.4);font-size:13px;max-width:280px;line-height:1.5">Send a message to the school administration. Ask questions, report issues, or request information.</p>
      </div>
      <?php endif; ?>

      <?php foreach ($msgs as $m):
        $is_me = $m['sender'] === 'parent';
      ?>
      <div style="display:flex;justify-content:<?= $is_me?'flex-end':'flex-start' ?>;align-items:flex-end;gap:8px">
        <?php if (!$is_me): ?>
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;margin-bottom:2px">🛡️</div>
        <?php endif; ?>

        <div style="display:flex;flex-direction:column;align-items:<?= $is_me?'flex-end':'flex-start' ?>">
          <?php if (!$is_me): ?>
          <span style="color:rgba(255,255,255,.35);font-size:10px;margin-bottom:4px;padding-left:4px">School Admin</span>
          <?php endif; ?>
          <div class="<?= $is_me?'bubble-parent':'bubble-admin' ?>">
            <?= nl2br(h($m['message'])) ?>
          </div>
          <span class="chat-time" style="<?= $is_me?'text-align:right':'text-align:left' ?>;padding:0 4px">
            <?= date('d M, H:i', strtotime($m['created_at'])) ?>
          </span>
        </div>

        <?php if ($is_me): ?>
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#6366f1);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:13px;flex-shrink:0;margin-bottom:2px">
          <?= strtoupper(substr($p['fullname'],0,1)) ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- SEND FORM -->
    <form method="POST"
          style="background:#1a1a2e;border:1px solid #252545;border-radius:0 0 18px 18px;padding:14px 16px;display:flex;gap:10px;align-items:flex-end;flex-shrink:0">
      <textarea name="message" rows="2" required class="inp"
                style="flex:1;resize:none;border-radius:14px"
                placeholder="Type your message to the school..."></textarea>
      <button type="submit" name="send"
              style="background:linear-gradient(135deg,#4338ca,#6366f1);color:white;border:none;border-radius:14px;padding:10px 18px;font-weight:700;font-size:13px;cursor:pointer;transition:.2s;flex-shrink:0;display:flex;align-items:center;gap:6px;height:fit-content"
              onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
        <i class="fa fa-paper-plane"></i> Send
      </button>
    </form>

  </div>

  <div style="background:#12122a;border-top:1px solid #1e1e3f;padding:14px 24px;text-align:center;color:rgba(255,255,255,.2);font-size:12px">
    © <?= date('Y') ?> SPMS · School Parent Management System
  </div>
</div>
</div>

<script>
  var cb = document.getElementById('chatBox');
  if (cb) cb.scrollTop = cb.scrollHeight;
</script>
</body>
</html>
