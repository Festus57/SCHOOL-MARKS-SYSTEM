<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['food_user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Determine base path for assets
$base = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Food Stock Management</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* { font-family: 'Outfit', sans-serif; }
body { font-size: 13px; background: #f0fdf4; }

input, select, textarea {
    width: 100%; padding: 10px 12px; border-radius: 10px;
    background: #f1f5f9; border: 1px solid #e2e8f0;
    outline: none; font-size: 13px; transition: 0.3s;
}
input:focus, select:focus, textarea:focus {
    border-color: #16a34a; background: white;
}
button { padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: 500; transition: 0.3s; }

table { width: 100%; border-collapse: collapse; font-size: 13px; }
table thead { background: #f0fdf4; }
table thead th { padding: 14px; text-align: left; color: #14532d; font-weight: 600; }
table tbody td { padding: 12px 14px; }
table tbody tr { background: white; transition: 0.2s; }
table tbody tr:hover { background: #f0fdf4; }
table, th, td, tr { border: none; }

.card { background: white; padding: 20px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }

.edit-btn { background: #16a34a; color: white; padding: 6px 12px; border-radius: 7px; font-size: 12px; text-decoration: none; }
.edit-btn:hover { background: #15803d; }
.delete-btn { background: #dc2626; color: white; padding: 6px 12px; border-radius: 7px; font-size: 12px; text-decoration: none; }
.delete-btn:hover { background: #b91c1c; }
.view-btn { background: #2563eb; color: white; padding: 6px 12px; border-radius: 7px; font-size: 12px; text-decoration: none; }
.view-btn:hover { background: #1d4ed8; }

.sidebar-link { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 10px; transition: 0.2s; font-size: 13px; color: white; text-decoration: none; }
.sidebar-link:hover { background: rgba(255,255,255,0.15); }
.sidebar-link.active { background: rgba(255,255,255,0.2); font-weight: 600; }

.badge-green { background: #dcfce7; color: #16a34a; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-red { background: #fee2e2; color: #dc2626; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-yellow { background: #fef9c3; color: #ca8a04; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-blue { background: #dbeafe; color: #2563eb; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
</style>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
