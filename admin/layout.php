<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family: 'Outfit', sans-serif;
}

body{
    font-size: 13px;
    background: #f5f7fb;
}

/* INPUTS */

input,
select{
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    outline: none;
    font-size: 13px;
    transition: 0.3s;
}

input:focus,
select:focus{
    border-color: #2563eb;
    background: white;
}

/* BUTTONS */

button{
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    transition: 0.3s;
}

/* TABLE */

table{
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

table thead{
    background: #eff6ff;
}

table thead th{
    padding: 14px;
    text-align: left;
    color: #1e3a8a;
    font-weight: 600;
}

table tbody td{
    padding: 12px 14px;
}

table tbody tr{
    background: white;
    transition: 0.2s;
}

table tbody tr:hover{
    background: #f8fafc;
}

/* REMOVE LINES */

table,
th,
td,
tr{
    border: none;
}

/* CARD */

.card{
    background: rgba(12, 12, 12, 0.04);
    padding: 20px;
    padding-bottom: 40px;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}

/* ACTION BUTTONS */

.edit-btn{
    background: #16a34a;
    color: white;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 12px;
    text-decoration: none;
}

.edit-btn:hover{
    background: #15803d;
}

.delete-btn{
    background: #dc2626;
    color: white;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 12px;
    text-decoration: none;
}

.delete-btn:hover{
    background: #b91c1c;
}

/* SIDEBAR */

.sidebar-link{
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    transition: 0.2s;
    font-size: 13px;
}

.sidebar-link:hover{
    background: rgba(255,255,255,0.1);
}

</style>

</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white  p-5 hidden md:block">

        <h1 class="text-1xl font-bold mb-10">
            School Marks System
        </h1>

        <ul class="space-y-3">

          <ul class="space-y-3">

    <li>
        <a href="dashboard.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-home"></i>
            Dashboard
        </a>
    </li>

    <li>
        <a href="students.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-users"></i>
            Students
        </a>
    </li>

    <li>
        <a href="teachers.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-user-tie"></i>
            Teachers
        </a>
    </li>

    <li>
        <a href="subjects.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-book"></i>
            Subjects
        </a>
    </li>

    <li>
        <a href="classes.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-school"></i>
            Classes
        </a>
    </li>
     <li>
        <a href="manage_classes.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-school"></i>
          Manage  Classes
        </a>
    </li>

    <li>
        <a href="levels.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700">

            <i class="fa fa-layer-group"></i>
            Levels
        </a>
    </li>

    <li>
    <a href="assign.php"
       class="sidebar-link">

        <i class="fa fa-tasks"></i>
        Assign Teacher

    </a>
</li>

    <li>
        <a href="../logout.php"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-600">

            <i class="fa fa-sign-out-alt"></i>
            Logout
        </a>
    </li>

</ul>

        </ul>

    </div>

    <!-- Main Content -->
    <div class="flex-1">

        <!-- Navbar -->
        <div class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-blue-900">
                <?php echo $_SESSION['fullname']; ?> Dashboard
            </h1>

            <div class="font-semibold text-gray-700">
                <?php echo $_SESSION['fullname']; ?>
            </div>

        </div>

        <!-- Content -->
        <div class="p-6">
            