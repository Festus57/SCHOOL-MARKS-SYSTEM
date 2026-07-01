<?php
// Shared layout for all SPMS parent pages
// Include this AFTER all PHP logic is done, passing $page_title
$page_title = $page_title ?? 'Parent Portal';
$cur = basename($_SERVER['PHP_SELF']);

// Unread replies
$unread_replies = (int)mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM spms_requests WHERE parent_id='{$p['id']}' AND status='replied'"))['c'];
$pending_req = (int)mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM spms_requests WHERE parent_id='{$p['id']}' AND status='pending'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= h($page_title) ?> — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ─── Global reset ─────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }
* { font-family: 'Outfit', sans-serif; }

/* ─── Page background ──────────────────────────────────── */
body {
  margin: 0;
  min-height: 100vh;
  background: #f5f6fa;
  color: #1e293b;
  font-size: 13px;
}

/* ─── Sidebar ───────────────────────────────────────────── */
#sb {
  position: fixed;
  top: 0; left: 0;
  width: 240px;
  height: 100vh;
  background: linear-gradient(180deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
  display: flex;
  flex-direction: column;
  z-index: 50;
  box-shadow: 4px 0 24px rgba(49,46,129,.25);
  overflow-y: auto;
}
#sb::-webkit-scrollbar { width: 3px; }
#sb::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 3px; }

/* ─── Sidebar nav links ─────────────────────────────────── */
.nl {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 11px 16px;
  border-radius: 12px;
  color: rgba(255,255,255,.65);
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
  transition: .2s;
  margin: 1px 0;
}
.nl:hover { background: rgba(255,255,255,.12); color: #fff; }
.nl.active {
  background: rgba(255,255,255,.18);
  color: #fff;
  font-weight: 700;
  box-shadow: inset 3px 0 0 #a5b4fc;
}
.nl i { width: 18px; text-align: center; font-size: 13px; }

/* ─── Main content ──────────────────────────────────────── */
#main {
  margin-left: 240px;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* ─── Topbar ────────────────────────────────────────────── */
#topbar {
  background: white;
  border-bottom: 1px solid #e8edf5;
  padding: 14px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 40;
  box-shadow: 0 1px 8px rgba(0,0,0,.06);
}

/* ─── Content area ──────────────────────────────────────── */
#content {
  flex: 1;
  padding: 28px;
  background: #f5f6fa;
}

/* ─── Cards ─────────────────────────────────────────────── */
.card {
  background: white;
  border-radius: 18px;
  padding: 22px;
  box-shadow: 0 2px 16px rgba(49,46,129,.07);
  border: 1px solid #ede9fe;
}

/* ─── Inputs ────────────────────────────────────────────── */
.inp {
  width: 100%;
  padding: 10px 14px;
  border-radius: 10px;
  background: #f8f7ff;
  border: 1px solid #ddd6fe;
  outline: none;
  font-size: 13px;
  transition: .25s;
  color: #1e293b;
}
.inp:focus { border-color: #6366f1; background: white; box-shadow: 0 0 0 3px rgba(99,102,241,.1); }

/* ─── Buttons ───────────────────────────────────────────── */
.btn {
  padding: 9px 18px;
  border-radius: 10px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  border: none;
  transition: .25s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.btn-primary { background: #4f46e5; color: white; }
.btn-primary:hover { background: #4338ca; }
.btn-ghost { background: #f1f5f9; color: #475569; }
.btn-ghost:hover { background: #e2e8f0; }

/* ─── Badges ────────────────────────────────────────────── */
.badge {
  display: inline-flex;
  align-items: center;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}

/* ─── Announcement item ─────────────────────────────────── */
.ann-item {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 16px;
  border-radius: 14px;
  background: #faf9ff;
  border: 1px solid #ede9fe;
  text-decoration: none;
  color: inherit;
  transition: .2s;
}
.ann-item:hover { background: #ede9fe; border-color: #a5b4fc; transform: translateY(-1px); }

/* ─── Mobile ────────────────────────────────────────────── */
@media (max-width: 768px) {
  #sb { transform: translateX(-100%); }
  #sb.open { transform: translateX(0); }
  #main { margin-left: 0; }
}
</style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<nav id="sb">

  <!-- Logo -->
  <div style="padding:20px 18px;border-bottom:1px solid rgba(255,255,255,.1)">
    <div style="display:flex;align-items:center;gap:12px">
      <div style="width:38px;height:38px;background:rgba(255,255,255,.15);border-radius:12px;
                  display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">🏫</div>
      <div>
        <p style="font-weight:900;color:white;font-size:14px;line-height:1.2">SPMS</p>
        <p style="color:rgba(255,255,255,.45);font-size:11px">Parent Portal</p>
      </div>
    </div>
  </div>

  <!-- Nav links -->
  <div style="flex:1;padding:12px;overflow-y:auto">
    <p style="color:rgba(255,255,255,.3);font-size:9px;font-weight:700;text-transform:uppercase;
              letter-spacing:1px;padding:8px 12px 4px">Navigation</p>

    <a href="dashboard.php" class="nl <?= $cur==='dashboard.php'?'active':'' ?>">
      <i class="fa fa-home"></i> Dashboard
    </a>
    <a href="announcements.php" class="nl <?= $cur==='announcements.php'?'active':'' ?>">
      <i class="fa fa-bullhorn"></i> Announcements
    </a>
    <a href="requests.php" class="nl <?= $cur==='requests.php'?'active':'' ?>">
      <i class="fa fa-question-circle"></i> My Requests
      <?php if($pending_req>0): ?>
      <span style="margin-left:auto;background:rgba(239,68,68,.25);color:#fca5a5;
                   padding:2px 7px;border-radius:20px;font-size:10px;font-weight:700">
        <?= $pending_req ?>
      </span>
      <?php endif; ?>
    </a>
    <?php if($unread_replies>0): ?>
    <a href="requests.php?tab=replied" class="nl">
      <i class="fa fa-reply" style="color:#6ee7b7"></i>
      <span style="color:#6ee7b7;font-weight:700">Replies (<?= $unread_replies ?>)</span>
    </a>
    <?php endif; ?>
  </div>

  <!-- User block -->
  <div style="padding:14px;border-top:1px solid rgba(255,255,255,.1)">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:0 4px">
      <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.15);
                  display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:900;
                  color:white;flex-shrink:0">
        <?= strtoupper(substr($p['fullname'],0,1)) ?>
      </div>
      <div style="min-width:0">
        <p style="color:white;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
          <?= h($p['fullname']) ?>
        </p>
        <p style="color:rgba(255,255,255,.4);font-size:11px">Parent</p>
      </div>
    </div>
    <a href="../logout.php" class="nl" style="color:#fca5a5">
      <i class="fa fa-sign-out-alt"></i> Logout
    </a>
  </div>

</nav>

<!-- ══ MAIN ══ -->
<div id="main">

  <!-- Topbar -->
  <div id="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <button onclick="document.getElementById('sb').classList.toggle('open')"
              style="display:none;background:none;border:none;cursor:pointer;padding:4px;color:#6366f1"
              id="menuBtn">
        <i class="fa fa-bars" style="font-size:18px"></i>
      </button>
      <div>
        <span style="font-weight:700;color:#312e81;font-size:15px"><?= h($page_title) ?></span>
      </div>
    </div>
    <div style="display:flex;align-items:center;gap:12px">
      <span style="color:#94a3b8;font-size:12px;font-weight:500"><?= date('D, d M Y') ?></span>
      <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#7c3aed);
                  display:flex;align-items:center;justify-content:center;color:white;font-weight:900;font-size:13px">
        <?= strtoupper(substr($p['fullname'],0,1)) ?>
      </div>
    </div>
  </div>

  <!-- Page content injected here -->
  <div id="content">
<script>
if(window.innerWidth<768) document.getElementById('menuBtn').style.display='block';
window.addEventListener('resize',function(){
  document.getElementById('menuBtn').style.display=window.innerWidth<768?'block':'none';
});
</script>
