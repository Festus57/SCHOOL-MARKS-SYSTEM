<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['food_user_id'])) {
    header("Location: ../auth/login.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>School Food Stock Management</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
* { font-family:'Outfit',sans-serif; box-sizing:border-box; }
body { font-size:13px; background:#f0fdf4; margin:0; }

/* ── Fixed Sidebar ── */
#food-sb {
    position:fixed; top:0; left:0; height:100vh; width:240px;
    background:linear-gradient(180deg,#14532d 0%,#166534 60%,#15803d 100%);
    display:flex; flex-direction:column; z-index:50;
    box-shadow:3px 0 16px rgba(0,0,0,.15);
    overflow-y:auto;
    scrollbar-width:none; -ms-overflow-style:none;
    transition:transform .3s ease;
}
#food-sb::-webkit-scrollbar { display:none; }

/* ── Main content ── */
#food-main {
    margin-left:240px; min-height:100vh;
    display:flex; flex-direction:column;
    width:calc(100% - 240px);
}

/* ── Mobile overlay ── */
#food-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.55); z-index:49;
}

/* ── Sidebar nav ── */
.sl {
    display:flex; align-items:center; gap:10px; padding:9px 14px;
    border-radius:10px; color:rgba(255,255,255,.75); text-decoration:none;
    font-size:13px; font-weight:500; transition:.2s; margin:1px 0;
}
.sl:hover  { background:rgba(255,255,255,.15); color:#fff; }
.sl.active { background:rgba(255,255,255,.2);  color:#fff; font-weight:700; }
.sl i { width:16px; text-align:center; }
.sl-sec {
    font-size:9px; color:rgba(255,255,255,.4); text-transform:uppercase;
    letter-spacing:1.5px; padding:8px 14px 3px; font-weight:700;
}

/* ── Topbar ── */
#food-topbar {
    background:white; border-bottom:1px solid #dcfce7;
    padding:13px 24px; display:flex; align-items:center;
    justify-content:space-between; position:sticky; top:0; z-index:40;
    box-shadow:0 1px 6px rgba(0,0,0,.04);
}

/* ── Page content ── */
.food-content { padding:24px; flex:1; }

/* ── Cards ── */
.card {
    background:white; border-radius:16px; padding:20px;
    box-shadow:0 2px 12px rgba(0,0,0,.05); border:1px solid #dcfce7;
}

/* ── Tables ── */
table { width:100%; border-collapse:collapse; font-size:13px; }
table thead th {
    background:#14532d; color:white;
    padding:12px 14px; text-align:left; font-size:12px; font-weight:600;
}
table thead th:first-child { border-radius:8px 0 0 0; }
table thead th:last-child  { border-radius:0 8px 0 0; }
table tbody td { padding:11px 14px; border-bottom:1px solid #f0fdf4; }
table tbody tr { background:white; transition:.15s; }
table tbody tr:hover { background:#f0fdf4; }

/* ── Inputs ── */
input, select, textarea {
    width:100%; padding:10px 13px; border-radius:10px;
    background:#f0fdf4; border:1px solid #bbf7d0;
    outline:none; font-size:13px; transition:.3s;
}
input:focus, select:focus, textarea:focus { border-color:#16a34a; background:white; }
button { padding:8px 14px; border-radius:8px; font-size:12px; font-weight:500; transition:.3s; }

/* ── Action buttons ── */
.edit-btn   { background:#16a34a; color:white; padding:6px 12px; border-radius:7px; font-size:12px; text-decoration:none; display:inline-block; }
.edit-btn:hover   { background:#15803d; }
.delete-btn { background:#dc2626; color:white; padding:6px 12px; border-radius:7px; font-size:12px; text-decoration:none; display:inline-block; }
.delete-btn:hover { background:#b91c1c; }
.view-btn   { background:#2563eb; color:white; padding:6px 12px; border-radius:7px; font-size:12px; text-decoration:none; display:inline-block; }
.view-btn:hover   { background:#1d4ed8; }

/* ── Badges ── */
.badge-green  { background:#dcfce7; color:#16a34a; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-red    { background:#fee2e2; color:#dc2626; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-yellow { background:#fef9c3; color:#ca8a04; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-blue   { background:#dbeafe; color:#2563eb; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-orange { background:#ffedd5; color:#c2410c; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }

/* ── Responsive ── */
@media (max-width:1024px) {
    #food-sb   { width:210px; }
    #food-main { margin-left:210px; width:calc(100% - 210px); }
}
@media (max-width:768px) {
    #food-sb           { transform:translateX(-100%); width:260px; }
    #food-sb.open      { transform:translateX(0); }
    #food-sb.open ~ #food-overlay { display:block; }
    #food-main         { margin-left:0 !important; width:100% !important; }
    .food-content      { padding:14px; }
    .mob-menu          { display:block !important; }
    table              { display:block; overflow-x:auto; }
    table thead th,
    table tbody td     { font-size:11px; padding:9px 10px; white-space:nowrap; }
    .card              { padding:14px; border-radius:12px; }
    #food-topbar       { padding:10px 14px; }
    /* Stack two-col forms */
    .grid, [class*="grid-cols"] { grid-template-columns:1fr !important; }
}
@media (max-width:480px) {
    .food-content { padding:10px; }
    #food-topbar  { padding:9px 12px; }
    .card         { border-radius:10px; }
}
</style>
</head>
<body>
<div style="display:flex;min-height:100vh;width:100%;overflow-x:hidden">
<!-- Mobile overlay: click to close sidebar -->
<div id="food-overlay" onclick="document.getElementById('food-sb').classList.remove('open');this.style.display='none'"></div>
