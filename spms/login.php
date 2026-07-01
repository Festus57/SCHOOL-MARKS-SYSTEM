<?php
require_once 'config/db.php';
require_once 'config/auth.php';
if(spms_parent()){ header("Location: parent/dashboard.php"); exit(); }

$error='';
if(isset($_POST['login'])){
    $un=trim($_POST['username']);
    $pw=$_POST['password'];
    $eu=mysqli_real_escape_string($conn,$un);
    $r =mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM spms_parents WHERE username='$eu' AND status='active'"));
    if($r && password_verify($pw,$r['password'])){
        $_SESSION['spms_parent']=['id'=>$r['id'],'fullname'=>$r['fullname'],
            'username'=>$r['username'],'student_id'=>$r['student_id']];
        header("Location: parent/dashboard.php"); exit();
    } else { $error="Invalid username or password, or account inactive."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Parent Login — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{font-family:'Outfit',sans-serif;}
body{background:linear-gradient(135deg,#0f172a,#1e3a8a,#312e81);}
.glass{background:rgba(255,255,255,.07);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.15);}
.inp{width:100%;padding:13px 16px;border-radius:12px;background:rgba(255,255,255,.08);
     border:1px solid rgba(255,255,255,.15);color:white;outline:none;font-size:14px;transition:.3s;}
.inp::placeholder{color:rgba(255,255,255,.4);}
.inp:focus{background:rgba(255,255,255,.14);border-color:rgba(99,102,241,.8);}
</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<div class="glass w-full max-w-sm rounded-3xl shadow-2xl p-8">
  <div class="text-center mb-7">
    <a href="index.php" class="text-5xl block mb-3">🔑</a>
    <h1 class="text-2xl font-black text-white">Parent Login</h1>
    <p class="text-indigo-300 text-sm mt-1">SPMS — School Parent Portal</p>
  </div>
  <?php if($error): ?>
  <div class="bg-red-500/15 border border-red-400/30 text-red-200 p-3 rounded-xl mb-5 text-sm">⚠️ <?= h($error) ?></div>
  <?php endif; ?>
  <form method="POST" class="space-y-4">
    <div>
      <label class="text-indigo-200 text-xs font-semibold block mb-1.5">Username</label>
      <input type="text" name="username" class="inp" placeholder="Your username" required autofocus>
    </div>
    <div>
      <label class="text-indigo-200 text-xs font-semibold block mb-1.5">Password</label>
      <input type="password" name="password" class="inp" placeholder="Your password" required>
    </div>
    <button type="submit" name="login"
      class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl transition">
      Login to Dashboard →
    </button>
  </form>
  <div class="text-center mt-5 pt-4 border-t border-white/10 space-y-2">
    <p class="text-white/40 text-xs">No account? <a href="register.php" class="text-indigo-300 hover:text-white font-semibold">Register here →</a></p>
    <a href="index.php" class="text-white/30 hover:text-white/60 text-xs block">← Back to Portal</a>
  </div>
</div>
</body>
</html>
