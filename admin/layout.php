<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — School Marks System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
* { font-family: 'Outfit', sans-serif; }
body { font-size: 13px; background: #f5f7fb; margin: 0; }

/* inputs */
input, select, textarea {
    width: 100%; padding: 10px 12px; border-radius: 10px;
    background: #f1f5f9; border: 1px solid #e2e8f0;
    outline: none; font-size: 13px; transition: 0.3s;
}
input:focus, select:focus, textarea:focus { border-color: #2563eb; background: white; }

/* buttons */
button { padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: 500; transition: 0.3s; }

/* table */
table { width: 100%; border-collapse: collapse; font-size: 13px; }
table thead { background: #eff6ff; }
table thead th { padding: 14px; text-align: left; color: #1e3a8a; font-weight: 600; }
table tbody td { padding: 12px 14px; }
table tbody tr { background: white; transition: 0.2s; }
table tbody tr:hover { background: #f8fafc; }
table, th, td, tr { border: none; }

/* card */
.card { background: white; padding: 20px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }

/* action buttons */
.edit-btn   { background:#16a34a; color:white; padding:6px 12px; border-radius:7px; font-size:12px; text-decoration:none; display:inline-block; }
.edit-btn:hover { background:#15803d; }
.delete-btn { background:#dc2626; color:white; padding:6px 12px; border-radius:7px; font-size:12px; text-decoration:none; display:inline-block; }
.delete-btn:hover { background:#b91c1c; }

/* sidebar */
.sidebar-link { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:10px; transition:0.2s; font-size:13px; color:white; text-decoration:none; }
.sidebar-link:hover { background:rgba(255,255,255,0.12); }
.sidebar-link.active { background:rgba(255,255,255,0.18); font-weight:600; }

/* FIXED SIDEBAR */
#sidebar {
    position: fixed;
    top: 0; left: 0;
    height: 100vh;
    width: 240px;
    background: #1e3a8a;
    overflow-y: auto;
    z-index: 50;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s;
}
#sidebar::-webkit-scrollbar { width: 4px; }
#sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

#main-content {
    margin-left: 240px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

@media (max-width: 768px) {
    #sidebar { transform: translateX(-100%); }
    #sidebar.open { transform: translateX(0); }
    #main-content { margin-left: 0; }
}
</style>
</head>
<body>

<div class="flex">

<!-- ── FIXED SIDEBAR ── -->
<div id="sidebar" class="text-white p-5">

    <!-- Logo -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-lg">🏫</div>
            <div>
                <p class="font-bold text-sm leading-tight">School Marks</p>
                <p class="text-blue-300 text-xs">Management System</p>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 space-y-1">
        <p class="text-blue-400 text-xs font-semibold uppercase px-3 py-2">Main</p>

        <a href="dashboard.php" class="sidebar-link <?= $current_page==='dashboard.php'?'active':'' ?>">
            <i class="fa fa-tachometer-alt w-4"></i> Dashboard
        </a>
        <a href="students.php" class="sidebar-link <?= $current_page==='students.php'?'active':'' ?>">
            <i class="fa fa-users w-4"></i> Students
        </a>
        <a href="teachers.php" class="sidebar-link <?= $current_page==='teachers.php'?'active':'' ?>">
            <i class="fa fa-user-tie w-4"></i> Teachers
        </a>
        <a href="subjects.php" class="sidebar-link <?= $current_page==='subjects.php'?'active':'' ?>">
            <i class="fa fa-book w-4"></i> Subjects
        </a>

        <p class="text-blue-400 text-xs font-semibold uppercase px-3 py-2 mt-3">Classes</p>

        <a href="classes.php" class="sidebar-link <?= $current_page==='classes.php'?'active':'' ?>">
            <i class="fa fa-school w-4"></i> Classes
        </a>
        <a href="manage_classes.php" class="sidebar-link <?= $current_page==='manage_classes.php'?'active':'' ?>">
            <i class="fa fa-chalkboard w-4"></i> Manage Classes
        </a>
        <a href="levels.php" class="sidebar-link <?= $current_page==='levels.php'?'active':'' ?>">
            <i class="fa fa-layer-group w-4"></i> Levels
        </a>
        <a href="assign.php" class="sidebar-link <?= $current_page==='assign.php'?'active':'' ?>">
            <i class="fa fa-tasks w-4"></i> Assign Teacher
        </a>
    </nav>

    <!-- User + Logout -->
    <div class="mt-auto pt-4 border-t border-blue-700">
        <div class="flex items-center gap-3 px-2 mb-3">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center font-bold text-sm">
                <?= strtoupper(substr($_SESSION['fullname'] ?? 'A', 0, 1)) ?>
            </div>
            <div>
                <p class="text-sm font-semibold leading-tight"><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?></p>
                <p class="text-blue-300 text-xs">Administrator</p>
            </div>
        </div>
        <a href="../logout.php" class="sidebar-link hover:bg-red-600/40">
            <i class="fa fa-sign-out-alt w-4"></i> Logout
        </a>
    </div>

</div>
<!-- ── END SIDEBAR ── -->

<!-- ── MAIN CONTENT ── -->
<div id="main-content" class="flex-1">

    <!-- Topbar -->
    <div class="bg-white shadow-sm px-6 py-4 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <!-- Mobile menu toggle -->
            <button onclick="document.getElementById('sidebar').classList.toggle('open')"
                    class="md:hidden text-gray-600 p-1">
                <i class="fa fa-bars text-xl"></i>
            </button>
            <h1 class="text-lg font-bold text-blue-900">
                <?= htmlspecialchars($_SESSION['fullname'] ?? '') ?> — Admin Panel
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-400 hidden md:block"><?= date('D, d M Y') ?></span>
            <div class="w-9 h-9 bg-blue-700 text-white rounded-full flex items-center justify-center font-bold text-sm">
                <?= strtoupper(substr($_SESSION['fullname'] ?? 'A', 0, 1)) ?>
            </div>
        </div>
    </div>

    <!-- Page content -->
    <div class="p-6">
