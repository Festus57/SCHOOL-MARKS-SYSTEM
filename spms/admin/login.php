<?php
require_once '../config/db.php';
require_once '../config/auth.php';
if(spms_admin()){ header("Location: dashboard.php"); exit(); }
$error='';
if(isset($_POST['login'])){
    $un=trim($_POST['username']);
    $pw=$_POST['password'];
    $eu=mysqli_real_escape_string($conn,$un);
    $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM spms_admins WHERE username='$eu'"));
    if($r&&password_verify($pw,$r['password'])){
        $_SESSION['spms_admin']=['id'=>$r['id'],'fullname'=>$r['fullname'],'username'=>$r['username']];
        header("Location: dashboard.php"); exit();
    } else { $error="Invalid username or password."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><title>Admin Login — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800;900&display=swap" rel="stylesheet">
<style>*{font-family:'Outfit',sans-serif;}body{background:linear-gradient(135deg,#1e1b4b,#312e81,#4338ca);}
.inp{width:100%;padding:13px;border-radius:12px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:white;outline:none;font-size:14px;}
.inp::placeholder{color:rgba(255,255,255,.4);}.inp:focus{background:rgba(255,255,255,.15);border-color:white;}</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<div style="background:rgba(255,255,255,.08);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.15)" class="w-full max-w-sm rounded-3xl p-8 shadow-2xl">
  <div class="text-center mb-7">
    <div class="text-5xl mb-3">🛡️</div>
    <h1 class="text-2xl font-black text-white">Admin Login</h1>
    <p class="text-indigo-300 text-sm mt-1">SPMS Administration</p>
  </div>
  <?php if($error):?><div class="bg-red-500/15 border border-red-400/30 text-red-200 p-3 rounded-xl mb-4 text-sm">⚠️ <?=h($error)?></div><?php endif;?>
  <form method="POST" class="space-y-4">
    <div><label class="text-indigo-200 text-xs font-semibold block mb-1.5">Username</label><input type="text" name="username" class="inp" required></div>
    <div><label class="text-indigo-200 text-xs font-semibold block mb-1.5">Password</label><input type="password" name="password" class="inp" required></div>
    <button type="submit" name="login" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl transition">Login →</button>
  </form>
  <div class="text-center mt-4"><a href="../index.php" class="text-white/30 hover:text-white/60 text-xs">← Back to Portal</a></div>
  <p class="text-center text-white/20 text-xs mt-2">Default: spms_admin / password</p>
</div>
</body></html>
