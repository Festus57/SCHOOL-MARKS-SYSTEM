<?php
require_once 'config/db.php';
require_once 'config/auth.php';
if(spms_parent()) { header("Location: parent/dashboard.php"); exit(); }
if(spms_admin())  { header("Location: admin/dashboard.php");  exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>SPMS — School Parent Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>*{font-family:'Outfit',sans-serif;}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-900 flex items-center justify-center p-4">

<div class="w-full max-w-5xl">

  <!-- HERO HEADER -->
  <div class="text-center mb-10">
    <div class="inline-flex items-center justify-center w-20 h-20 bg-white/10 rounded-3xl mb-4 text-4xl backdrop-blur-sm border border-white/20">🏫</div>
    <h1 class="text-4xl md:text-5xl font-black text-white">SPMS</h1>
    <p class="text-blue-200 mt-2 text-lg">School Parent Management System</p>
    <p class="text-blue-300/70 text-sm mt-1">Stay connected with your child's school</p>
  </div>

  <!-- THREE CARDS -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    <!-- PARENT REGISTER -->
    <a href="register.php"
       class="group bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 hover:border-white/40
              rounded-2xl p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl block">
      <div class="w-14 h-14 bg-green-500/20 border border-green-400/30 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
        👨‍👩‍👧
      </div>
      <h2 class="text-xl font-black text-white mb-1">Parent Register</h2>
      <p class="text-blue-200/70 text-sm leading-relaxed">New parent? Register your account by verifying your child's enrollment.</p>
      <div class="mt-5 flex items-center gap-2 text-green-400 text-sm font-semibold">
        Get Started <i class="fa fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
      </div>
    </a>

    <!-- PARENT LOGIN -->
    <a href="login.php"
       class="group bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 hover:border-white/40
              rounded-2xl p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl block">
      <div class="w-14 h-14 bg-blue-500/20 border border-blue-400/30 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
        🔑
      </div>
      <h2 class="text-xl font-black text-white mb-1">Parent Login</h2>
      <p class="text-blue-200/70 text-sm leading-relaxed">Already registered? Login to view announcements, make requests, and more.</p>
      <div class="mt-5 flex items-center gap-2 text-blue-400 text-sm font-semibold">
        Login Now <i class="fa fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
      </div>
    </a>

    <!-- ADMIN LOGIN -->
    <a href="admin/login.php"
       class="group bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 hover:border-white/40
              rounded-2xl p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl block">
      <div class="w-14 h-14 bg-purple-500/20 border border-purple-400/30 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
        🛡️
      </div>
      <h2 class="text-xl font-black text-white mb-1">Admin Panel</h2>
      <p class="text-blue-200/70 text-sm leading-relaxed">School administrators manage announcements, requests, and parent communications.</p>
      <div class="mt-5 flex items-center gap-2 text-purple-400 text-sm font-semibold">
        Admin Login <i class="fa fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
      </div>
    </a>

  </div>

  <p class="text-center text-blue-300/40 text-xs mt-8">© <?= date('Y') ?> SPMS · School Parent Management System · Same school, better connection.</p>

</div>
</body>
</html>
