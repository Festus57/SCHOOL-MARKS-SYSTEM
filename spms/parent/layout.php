<?php
// Shared parent layout — include at TOP of every parent page AFTER all PHP logic
$cur = basename($_SERVER['PHP_SELF']);
$p   = spms_parent();
$pid = $p['id'] ?? 0;
$pending_req = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='pending'"))['c'];
$replied     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM spms_requests WHERE parent_id='$pid' AND status='replied'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>SPMS — Parent Portal</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ── Base ── */
*  { font-family:'Outfit',sans-serif; box-sizing:border-box; }
body{ margin:0; background:#f5f7ff; min-height:100vh; font-size:13px; }

/* ── Sidebar ── */
#sb {
    position:fixed; top:0; left:0; height:100vh; width:240px;
    background:linear-gradient(180deg,#1e1b4b 0%,#2d2b5e 60%,#3730a3 100%);
    display:flex; flex-direction:column; z-index:50;
    box-shadow:4px 0 24px rgba(0,0,0,.18);
    transition:.3s;
}
#sb::-webkit-scrollbar{width:3px;}
#sb::-webkit-scrollbar-thumb{background:rgba(255,255,255,.15);}
#sb-inner{ overflow-y:auto; flex:1; }

/* ── Nav links ── */
.nl {
    display:flex; align-items:center; gap:10px; padding:10px 15px;
    border-radius:12px; color:rgba(255,255,255,.65);
    text-decoration:none; font-size:13px; font-weight:500;
    transition:.2s; margin:1px 0;
}
.nl:hover { background:rgba(255,255,255,.12); color:#fff; }
.nl.active { background:rgba(255,255,255,.18); color:#fff; font-weight:700; }
.nl i { width:16px; text-align:center; font-size:13px; }
.sec { font-size:9px; color:rgba(255,255,255,.3); text-transform:uppercase;
       letter-spacing:1.5px; padding:10px 15px 4px; font-weight:700; }

/* ── Main content ── */
#main { margin-left:240px; min-height:100vh; display:flex; flex-direction:column; }

/* ── Topbar ── */
#topbar {
    background:white; border-bottom:1px solid #e8edf5;
    padding:14px 24px; display:flex; align-items:center;
    justify-content:space-between; position:sticky; top:0; z-index:40;
    box-shadow:0 1px 8px rgba(0,0,0,.04);
}

/* ── Cards ── */
.card {
    background:white; border-radius:18px; padding:20px;
    border:1px solid #e8edf5; box-shadow:0 2px 16px rgba(99,102,241,.04);
    transition:.2s;
}
.card:hover { box-shadow:0 4px 24px rgba(99,102,241,.1); }

/* ── Badges ── */
.badge {
    display:inline-flex; align-items:center; padding:3px 10px;
    border-radius:20px; font-size:11px; font-weight:600;
}
.b-indigo { background:#eef2ff; color:#4f46e5; }
.b-green  { background:#dcfce7; color:#16a34a; }
.b-red    { background:#fee2e2; color:#dc2626; }
.b-yellow { background:#fef9c3; color:#854d0e; }
.b-orange { background:#ffedd5; color:#c2410c; }
.b-purple { background:#ede9fe; color:#7c3aed; }
.b-gray   { background:#f1f5f9; color:#475569; }

/* ── Input ── */
.inp {
    width:100%; padding:10px 14px; border-radius:10px;
    background:#f8faff; border:1px solid #e2e8f0;
    outline:none; font-size:13px; transition:.3s;
}
.inp:focus { border-color:#6366f1; background:white;
             box-shadow:0 0 0 3px rgba(99,102,241,.1); }

/* ── Button ── */
.btn-p { background:linear-gradient(135deg,#4f46e5,#6366f1); color:white;
         padding:10px 20px; border-radius:12px; font-weight:700;
         font-size:13px; text-decoration:none; border:none; cursor:pointer;
         transition:.2s; display:inline-flex; align-items:center; gap:6px; }
.btn-p:hover { opacity:.9; transform:translateY(-1px); }
.btn-ghost { background:#f1f5f9; color:#475569; padding:9px 18px;
             border-radius:12px; font-weight:600; font-size:12px;
             text-decoration:none; border:none; cursor:pointer; transition:.2s; }
.btn-ghost:hover { background:#e2e8f0; }

@media(max-width:768px){
    #sb{ transform:translateX(-100%); }
    #sb.open{ transform:translateX(0); }
    #main{ margin-left:0; }
}
</style>
</head>
<body>

<div class="flex min-h-screen">

<!-- ═══ SIDEBAR ═══ -->
<nav id="sb">
    <!-- Logo area -->
    <div style="padding:20px 16px 16px; border-bottom:1px solid rgba(255,255,255,.1)">
        <div class="flex items-center gap-3">
            <div style="width:40px;height:40px;background:rgba(255,255,255,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🏫</div>
            <div>
                <p style="font-weight:900;color:white;font-size:14px;line-height:1.2">SPMS</p>
                <p style="color:rgba(255,255,255,.45);font-size:11px">Parent Portal</p>
            </div>
        </div>
    </div>

    <!-- Nav links -->
    <div id="sb-inner" style="padding:10px 8px;flex:1">
        <p class="sec">Main</p>
        <a href="dashboard.php"     class="nl <?= $cur==='dashboard.php'?'active':'' ?>">
            <i class="fa fa-home"></i> Dashboard
        </a>
        <a href="announcements.php" class="nl <?= $cur==='announcements.php'?'active':'' ?>">
            <i class="fa fa-bullhorn"></i> Announcements
        </a>
        <p class="sec" style="margin-top:8px">Requests</p>
        <a href="requests.php"      class="nl <?= $cur==='requests.php'?'active':'' ?>">
            <i class="fa fa-question-circle"></i> My Requests
            <?php if($pending_req>0): ?>
            <span class="ml-auto" style="background:rgba(239,68,68,.3);color:#fca5a5;padding:2px 7px;border-radius:20px;font-size:11px;font-weight:700"><?= $pending_req ?></span>
            <?php endif; ?>
        </a>
        <?php if($replied>0): ?>
        <a href="requests.php?tab=replied" class="nl">
            <i class="fa fa-reply" style="color:#4ade80"></i>
            <span style="color:#4ade80;font-weight:600">Replies (<?= $replied ?>)</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- User footer -->
    <div style="padding:12px 8px;border-top:1px solid rgba(255,255,255,.1)">
        <div class="flex items-center gap-3" style="padding:8px;margin-bottom:4px">
            <div style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;color:white;flex-shrink:0">
                <?= strtoupper(substr($p['fullname'],0,1)) ?>
            </div>
            <div style="min-width:0">
                <p style="font-weight:600;color:white;font-size:12.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= h($p['fullname']) ?></p>
                <p style="color:rgba(255,255,255,.4);font-size:11px">Parent Account</p>
            </div>
        </div>
        <a href="../logout.php" class="nl" style="color:#f87171">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>
<!-- END SIDEBAR -->

<!-- ═══ MAIN ═══ -->
<div id="main">
    <!-- Topbar -->
    <div id="topbar">
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('sb').classList.toggle('open')"
                    class="md:hidden text-gray-500" style="background:none;border:none;cursor:pointer;font-size:18px">
                <i class="fa fa-bars"></i>
            </button>
            <div>
                <span style="font-weight:800;color:#4f46e5;font-size:15px">SPMS</span>
                <span style="color:#94a3b8;font-size:12px;margin-left:8px">· Parent Portal</span>
            </div>
        </div>
        <span style="color:#94a3b8;font-size:12px"><?= date('D, d M Y') ?></span>
    </div>

    <!-- Page content -->
    <div style="padding:24px;flex:1">
