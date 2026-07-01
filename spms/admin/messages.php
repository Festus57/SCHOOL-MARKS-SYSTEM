<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_admin();
$a   = spms_admin();
$aid = $a['id'];

// Send reply to a parent
if (isset($_POST['send'])) {
    $parent_id = (int)$_POST['parent_id'];
    $msg       = mysqli_real_escape_string($conn, trim($_POST['message']));
    if ($parent_id && $msg) {
        mysqli_query($conn,
            "INSERT INTO spms_messages (parent_id, sender, message)
             VALUES ('$parent_id', 'admin', '$msg')");
    }
    header("Location: messages.php?pid=$parent_id"); exit();
}

// Mark parent messages as read when admin opens their chat
$open_pid = (int)($_GET['pid'] ?? 0);
if ($open_pid) {
    mysqli_query($conn,
        "UPDATE spms_messages SET is_read=1
         WHERE parent_id='$open_pid' AND sender='parent' AND is_read=0");
}

// Load all parents who have messages, plus unread counts
$parents_with_msgs = [];
$res = mysqli_query($conn,
    "SELECT p.*,
        (SELECT COUNT(*) FROM spms_messages WHERE parent_id=p.id AND sender='parent' AND is_read=0) as unread,
        (SELECT message FROM spms_messages WHERE parent_id=p.id ORDER BY created_at DESC LIMIT 1) as last_msg,
        (SELECT created_at FROM spms_messages WHERE parent_id=p.id ORDER BY created_at DESC LIMIT 1) as last_time,
        (SELECT COUNT(*) FROM spms_messages WHERE parent_id=p.id) as total_msgs
     FROM spms_parents p
     WHERE (SELECT COUNT(*) FROM spms_messages WHERE parent_id=p.id) > 0
     ORDER BY unread DESC, last_time DESC");
while ($r = mysqli_fetch_assoc($res)) $parents_with_msgs[] = $r;

// Also get parents with no messages yet (so admin can start conversation)
$all_parents = mysqli_query($conn,"SELECT id,fullname FROM spms_parents WHERE status='active' ORDER BY fullname");

// Load conversation for selected parent
$chat_parent = null;
$chat_msgs   = [];
if ($open_pid) {
    $chat_parent = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT p.*,s.fullname as child_name,c.class_name
         FROM spms_parents p
         LEFT JOIN students s ON p.student_id=s.student_id
         LEFT JOIN classes c ON s.class_id=c.class_id
         WHERE p.id='$open_pid'"));
    $cr = mysqli_query($conn,
        "SELECT * FROM spms_messages WHERE parent_id='$open_pid' ORDER BY created_at ASC");
    while ($r = mysqli_fetch_assoc($cr)) $chat_msgs[] = $r;
}

function time_ago_m($dt){
    $diff=time()-strtotime($dt);
    if($diff<60)return $diff.'s';
    if($diff<3600)return floor($diff/60).'m';
    if($diff<86400)return floor($diff/3600).'h';
    return date('d M',strtotime($dt));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Messages — SPMS Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{font-family:'Outfit',sans-serif;box-sizing:border-box;}
body{background:#0f0f1a;margin:0;font-size:13px;color:white;}
#topbar{background:#12122a;border-bottom:1px solid #1e1e3f;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;}
.contact-item{display:flex;align-items:center;gap:10px;padding:12px 14px;cursor:pointer;transition:.2s;border-bottom:1px solid #1e1e3f;text-decoration:none;}
.contact-item:hover{background:#1e1e2e;}
.contact-item.active{background:#1e1e38;border-left:3px solid #6366f1;}
.bubble-admin{background:linear-gradient(135deg,#312e81,#4338ca);color:white;border-radius:18px 18px 4px 18px;padding:10px 14px;max-width:70%;font-size:13px;line-height:1.5;}
.bubble-parent{background:#1e1e38;color:rgba(255,255,255,.85);border:1px solid #2a2a4e;border-radius:18px 18px 18px 4px;padding:10px 14px;max-width:70%;font-size:13px;line-height:1.5;}
.inp{width:100%;padding:10px 14px;border-radius:10px;background:#1e1e38;border:1px solid #252545;color:white;outline:none;font-size:13px;}
.inp::placeholder{color:rgba(255,255,255,.3);}
.inp:focus{border-color:#6366f1;}
textarea.inp{resize:none;}
#chatBox::-webkit-scrollbar{width:4px;}
#chatBox::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:4px;}
</style>
</head>
<body>

<?php
// Inline admin sidebar
$cur_page = 'messages.php';
$pending_req = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE status='pending'"))['c'];
$total_unread = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_messages WHERE sender='parent' AND is_read=0"))['c'];
?>

<div style="display:flex;min-height:100vh">

  <!-- ADMIN SIDEBAR -->
  <aside style="width:220px;background:#12122a;border-right:1px solid #1e1e3f;position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:50">
    <div style="padding:18px 14px 14px;border-bottom:1px solid #1e1e3f;display:flex;align-items:center;gap:10px">
      <div style="width:36px;height:36px;background:linear-gradient(135deg,#4338ca,#7c3aed);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px">🛡️</div>
      <div><p style="font-weight:900;font-size:13px;color:white;margin:0">SPMS Admin</p><p style="color:rgba(255,255,255,.3);font-size:10px">Administration</p></div>
    </div>
    <nav style="flex:1;padding:10px 8px;overflow-y:auto">
      <?php foreach([
        ['dashboard.php','fa-tachometer-alt','Dashboard',false],
        ['announcements.php','fa-bullhorn','Announcements',false],
        ['requests.php','fa-inbox','Requests',$pending_req>0],
        ['messages.php','fa-comments','Messages',$total_unread>0],
        ['parents.php','fa-users','Parents',false],
        ['comments.php','fa-comment-dots','Comments',false],
      ] as [$href,$ico,$lbl,$badge]): $active=$cur_page===$href; ?>
      <a href="<?=$href?>" style="display:flex;align-items:center;gap:9px;padding:9px 13px;border-radius:10px;color:<?=$active?'#a78bfa':'rgba(255,255,255,.5)'?>;text-decoration:none;font-size:12.5px;font-weight:<?=$active?'700':'500'?>;background:<?=$active?'rgba(99,102,241,.15)':'none'?>;margin:1px 0;transition:.2s">
        <i class="fa <?=$ico?>" style="width:14px;text-align:center"></i> <?=$lbl?>
        <?php if($badge&&$cur_page!==$href): ?><span style="margin-left:auto;background:rgba(248,113,113,.25);color:#f87171;padding:1px 6px;border-radius:20px;font-size:10px;font-weight:700"><?=$cur_page==='requests.php'?$pending_req:$total_unread?></span><?php endif;?>
      </a>
      <?php endforeach; ?>
    </nav>
    <div style="padding:12px 8px;border-top:1px solid #1e1e3f">
      <a href="logout.php" style="display:flex;align-items:center;gap:9px;padding:9px 13px;border-radius:10px;color:#f87171;text-decoration:none;font-size:12.5px"><i class="fa fa-sign-out-alt" style="width:14px;text-align:center"></i> Logout</a>
    </div>
  </aside>

  <!-- MAIN -->
  <div style="margin-left:220px;flex:1;display:flex;flex-direction:column">

    <div id="topbar">
      <div style="display:flex;align-items:center;gap:10px">
        <span style="font-weight:800;color:#a78bfa;font-size:15px">Messages</span>
        <?php if($total_unread>0): ?>
        <span style="background:rgba(248,113,113,.2);color:#f87171;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700"><?= $total_unread ?> unread</span>
        <?php endif; ?>
      </div>
      <span style="color:rgba(255,255,255,.3);font-size:12px"><?= date('D, d M Y') ?></span>
    </div>

    <div style="display:flex;flex:1;height:calc(100vh - 53px);overflow:hidden">

      <!-- CONTACTS PANEL -->
      <div style="width:280px;background:#12122a;border-right:1px solid #1e1e3f;display:flex;flex-direction:column;flex-shrink:0">

        <!-- Start new conversation -->
        <div style="padding:12px 14px;border-bottom:1px solid #1e1e3f">
          <form method="GET" style="display:flex;gap:8px">
            <select name="pid" class="inp" style="flex:1;font-size:12px" onchange="this.form.submit()">
              <option value="">💬 Open conversation...</option>
              <?php mysqli_data_seek($all_parents,0); while($ap=mysqli_fetch_assoc($all_parents)): ?>
              <option value="<?=$ap['id']?>" <?=$open_pid==$ap['id']?'selected':''?>><?=htmlspecialchars($ap['fullname'])?></option>
              <?php endwhile; ?>
            </select>
          </form>
        </div>

        <!-- Parents with messages -->
        <div style="flex:1;overflow-y:auto">
          <?php if(empty($parents_with_msgs)): ?>
          <div style="padding:24px;text-align:center;color:rgba(255,255,255,.3)">
            <div style="font-size:32px;margin-bottom:8px">💬</div>
            <p style="font-size:12px">No messages yet.<br>Parents will appear here when they message you.</p>
          </div>
          <?php endif; ?>
          <?php foreach($parents_with_msgs as $pt): ?>
          <a href="messages.php?pid=<?=$pt['id']?>"
             class="contact-item <?=$open_pid==$pt['id']?'active':''?>">
            <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:14px;flex-shrink:0">
              <?=strtoupper(substr($pt['fullname'],0,1))?>
            </div>
            <div style="flex:1;min-width:0">
              <div style="display:flex;align-items:center;justify-content:space-between">
                <p style="font-weight:<?=$pt['unread']>0?'700':'600'?>;color:white;font-size:13px;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px"><?=htmlspecialchars($pt['fullname'])?></p>
                <span style="color:rgba(255,255,255,.3);font-size:10px;flex-shrink:0"><?=time_ago_m($pt['last_time'])?></span>
              </div>
              <p style="color:rgba(255,255,255,.4);font-size:11px;margin:2px 0 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars(mb_substr($pt['last_msg'],0,35))?></p>
            </div>
            <?php if($pt['unread']>0): ?>
            <span style="background:#f87171;color:white;border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0"><?=$pt['unread']?></span>
            <?php endif; ?>
          </a>
          <?php endforeach; ?>
        </div>

      </div><!-- end contacts -->

      <!-- CHAT PANEL -->
      <div style="flex:1;display:flex;flex-direction:column;background:#0f0f1a;overflow:hidden">

        <?php if($chat_parent): ?>

        <!-- Chat header -->
        <div style="background:#1a1a2e;border-bottom:1px solid #252545;padding:14px 18px;display:flex;align-items:center;gap:12px;flex-shrink:0">
          <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:15px;flex-shrink:0">
            <?=strtoupper(substr($chat_parent['fullname'],0,1))?>
          </div>
          <div>
            <p style="font-weight:800;color:white;font-size:14px;margin:0"><?=htmlspecialchars($chat_parent['fullname'])?></p>
            <p style="color:rgba(255,255,255,.4);font-size:11px;margin:2px 0 0">
              Parent · Child: <?=htmlspecialchars($chat_parent['child_name']??'Not linked')?>
              <?php if($chat_parent['class_name']): ?> · <?=htmlspecialchars($chat_parent['class_name'])?><?php endif;?>
            </p>
          </div>
          <div style="margin-left:auto">
            <span style="background:rgba(74,222,128,.15);color:#4ade80;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600"><?=count($chat_msgs)?> messages</span>
          </div>
        </div>

        <!-- Messages -->
        <div id="chatBox" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px">
          <?php if(empty($chat_msgs)): ?>
          <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px;color:rgba(255,255,255,.35)">
            <div style="font-size:48px;margin-bottom:12px">💬</div>
            <p style="font-weight:700;font-size:15px;color:rgba(255,255,255,.5)">Start the conversation</p>
            <p style="font-size:12px;margin-top:4px">Send a message to <?=htmlspecialchars($chat_parent['fullname'])?></p>
          </div>
          <?php endif; ?>
          <?php foreach($chat_msgs as $m):
            $is_admin = $m['sender'] === 'admin'; ?>
          <div style="display:flex;justify-content:<?=$is_admin?'flex-end':'flex-start'?>;align-items:flex-end;gap:8px">
            <?php if(!$is_admin): ?>
            <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#4338ca,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:11px;flex-shrink:0;margin-bottom:2px">
              <?=strtoupper(substr($chat_parent['fullname'],0,1))?>
            </div>
            <?php endif; ?>
            <div style="display:flex;flex-direction:column;align-items:<?=$is_admin?'flex-end':'flex-start'?>">
              <div class="<?=$is_admin?'bubble-admin':'bubble-parent'?>">
                <?=nl2br(htmlspecialchars($m['message']))?>
              </div>
              <span style="font-size:10px;color:rgba(255,255,255,.25);margin-top:3px;padding:0 4px">
                <?=date('d M, H:i',strtotime($m['created_at']))?>
                <?php if($is_admin&&$m['is_read']): ?><i class="fa fa-check-double" style="color:#818cf8;margin-left:4px;font-size:9px"></i><?php endif;?>
              </span>
            </div>
            <?php if($is_admin): ?>
            <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#312e81,#4338ca);display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;margin-bottom:2px">🛡️</div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Reply form -->
        <form method="POST" style="background:#1a1a2e;border-top:1px solid #252545;padding:12px 16px;display:flex;gap:10px;align-items:flex-end;flex-shrink:0">
          <input type="hidden" name="parent_id" value="<?=$chat_parent['id']?>">
          <textarea name="message" rows="2" class="inp" style="flex:1;resize:none;border-radius:12px" placeholder="Reply to <?=htmlspecialchars($chat_parent['fullname'])?>..." required></textarea>
          <button type="submit" name="send"
                  style="background:linear-gradient(135deg,#312e81,#4338ca);color:white;border:none;border-radius:12px;padding:10px 18px;font-weight:700;font-size:13px;cursor:pointer;display:flex;align-items:center;gap:6px;flex-shrink:0;height:fit-content">
            <i class="fa fa-paper-plane"></i> Reply
          </button>
        </form>

        <?php else: ?>
        <!-- No chat selected -->
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px;color:rgba(255,255,255,.3)">
          <div style="font-size:64px;margin-bottom:16px">💬</div>
          <p style="font-weight:700;font-size:18px;color:rgba(255,255,255,.5);margin:0 0 8px">Select a conversation</p>
          <p style="font-size:13px;line-height:1.5;max-width:300px">
            Parents who send you messages appear in the list on the left.<br>
            You can also start a conversation by selecting a parent above.
          </p>
          <?php if($total_unread>0): ?>
          <div style="margin-top:16px;background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.2);border-radius:14px;padding:12px 20px;color:#f87171">
            <i class="fa fa-envelope" style="margin-right:6px"></i>
            <?=$total_unread?> unread message<?=$total_unread>1?'s':''?> from parents
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>

      </div><!-- end chat panel -->

    </div><!-- end flex row -->

  </div><!-- end main -->
</div><!-- end flex -->

<script>
  var cb = document.getElementById('chatBox');
  if(cb) cb.scrollTop = cb.scrollHeight;
</script>
</body>
</html>
