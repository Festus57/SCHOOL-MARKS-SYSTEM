<?php
require_once 'config/db.php';
require_once 'config/auth.php';
if(spms_parent()) { header("Location: parent/dashboard.php"); exit(); }

$error=$success='';
$step=(int)($_POST['step']??1);
$child=null;

// ── STEP 1: Verify child enrollment ─────────────────────────
if(isset($_POST['verify'])){
    $cn = trim($_POST['child_name']);
    $ecn= mysqli_real_escape_string($conn,$cn);
    $res= mysqli_query($conn,
        "SELECT s.*,c.class_name FROM students s
         LEFT JOIN classes c ON s.class_id=c.class_id
         WHERE s.fullname LIKE '%$ecn%' LIMIT 1");
    $child=mysqli_fetch_assoc($res);
    if(!$child){ $error="No student named \"$cn\" found in our school records. Please check the spelling or contact the admin."; $step=1; }
    else $step=2;
}

// ── STEP 2: Create parent account ───────────────────────────
if(isset($_POST['register'])){
    $csid=(int)$_POST['child_student_id'];
    $fn  =mysqli_real_escape_string($conn,trim($_POST['fullname']));
    $ph  =mysqli_real_escape_string($conn,trim($_POST['phone']));
    $em  =mysqli_real_escape_string($conn,trim($_POST['email']));
    $un  =mysqli_real_escape_string($conn,trim($_POST['username']));
    $pw  =$_POST['password'];
    $cpw =$_POST['confirm'];

    // Re-fetch child for display
    $child=mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT s.*,c.class_name FROM students s LEFT JOIN classes c ON s.class_id=c.class_id WHERE s.student_id='$csid'"));

    if($pw!==$cpw){ $error="Passwords don't match."; $step=2; }
    elseif(strlen($pw)<6){ $error="Password must be at least 6 characters."; $step=2; }
    else{
        $taken=mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM spms_parents WHERE username='$un'"));
        if($taken){ $error="Username already taken. Choose another."; $step=2; }
        else{
            $hash=password_hash($pw,PASSWORD_DEFAULT);
            mysqli_query($conn,
                "INSERT INTO spms_parents (fullname,username,password,phone,email,student_id,status)
                 VALUES ('$fn','$un','$hash','$ph','$em','$csid','active')");
            $step=3;
            $success="Account created! You can now login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Parent Registration — SPMS</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{font-family:'Outfit',sans-serif;}
body{background:linear-gradient(135deg,#0f172a,#1e3a8a,#312e81);}
.glass{background:rgba(255,255,255,.07);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.15);}
.inp{width:100%;padding:12px 15px;border-radius:12px;background:rgba(255,255,255,.08);
     border:1px solid rgba(255,255,255,.15);color:white;outline:none;font-size:13px;transition:.3s;}
.inp::placeholder{color:rgba(255,255,255,.4);}
.inp:focus{background:rgba(255,255,255,.14);border-color:rgba(99,102,241,.8);}
.step-dot{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;}
</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 py-10">
<div class="glass w-full max-w-md rounded-3xl shadow-2xl p-8">

  <!-- LOGO -->
  <div class="text-center mb-6">
    <a href="index.php" class="text-4xl block mb-3">🏫</a>
    <h1 class="text-2xl font-black text-white">Parent Registration</h1>
    <p class="text-indigo-300 text-sm mt-1">SPMS — School Parent Management System</p>
  </div>

  <!-- STEP PROGRESS -->
  <div class="flex items-center justify-center gap-0 mb-7">
    <?php foreach([1=>'Verify Child',2=>'Your Info',3=>'Done'] as $s=>$lbl): ?>
    <div class="flex items-center <?= $s>1?'flex-1':'' ?>">
      <?php if($s>1): ?><div class="flex-1 h-px <?= $step>=$s?'bg-indigo-500':'bg-white/10' ?>"></div><?php endif; ?>
      <div class="flex flex-col items-center gap-1">
        <div class="step-dot <?= $step>$s?'bg-indigo-500 text-white':($step==$s?'bg-white text-indigo-900':'bg-white/10 text-white/40') ?>">
          <?= $step>$s?'✓':$s ?>
        </div>
        <span class="text-xs <?= $step>=$s?'text-indigo-300':'text-white/30' ?> hidden sm:block whitespace-nowrap"><?= $lbl ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if($error): ?>
  <div class="bg-red-500/15 border border-red-400/30 text-red-200 p-3 rounded-xl mb-5 text-sm flex items-start gap-2">
    <span class="shrink-0">⚠️</span><?= h($error) ?>
  </div>
  <?php endif; ?>

  <!-- STEP 1 -->
  <?php if($step==1): ?>
  <div>
    <h2 class="text-white font-bold text-lg mb-1">Verify Your Child</h2>
    <p class="text-indigo-300 text-xs mb-5">Enter your child's full name exactly as registered at the school to confirm enrollment.</p>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="step" value="1">
      <div>
        <label class="text-indigo-200 text-xs font-semibold block mb-1.5">Child's Full Name <span class="text-red-400">*</span></label>
        <input type="text" name="child_name" class="inp" placeholder="e.g. Amina John Doe" required autofocus>
        <p class="text-white/30 text-xs mt-1">Enter the name as it appears on school records</p>
      </div>
      <button type="submit" name="verify"
        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition text-sm">
        🔍 Verify Enrollment
      </button>
    </form>
  </div>

  <!-- STEP 2 -->
  <?php elseif($step==2 && $child): ?>
  <div>
    <!-- Child verified banner -->
    <div class="bg-green-500/15 border border-green-400/30 rounded-xl p-3 mb-5 flex items-center gap-3">
      <div class="text-2xl">✅</div>
      <div>
        <p class="text-green-300 font-bold text-sm"><?= h($child['fullname']) ?></p>
        <p class="text-green-400/70 text-xs">Class: <?= h($child['class_name']??'—') ?> · Enrollment confirmed</p>
      </div>
    </div>
    <h2 class="text-white font-bold text-lg mb-1">Create Your Account</h2>
    <p class="text-indigo-300 text-xs mb-5">Fill in your details to set up your parent account.</p>
    <form method="POST" class="space-y-3">
      <input type="hidden" name="step" value="2">
      <input type="hidden" name="child_student_id" value="<?= $child['student_id'] ?>">
      <div>
        <label class="text-indigo-200 text-xs font-semibold block mb-1">Full Name <span class="text-red-400">*</span></label>
        <input type="text" name="fullname" class="inp" placeholder="Your full name" required>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="text-indigo-200 text-xs font-semibold block mb-1">Phone</label>
          <input type="text" name="phone" class="inp" placeholder="+255...">
        </div>
        <div>
          <label class="text-indigo-200 text-xs font-semibold block mb-1">Email</label>
          <input type="email" name="email" class="inp" placeholder="optional">
        </div>
      </div>
      <div>
        <label class="text-indigo-200 text-xs font-semibold block mb-1">Username <span class="text-red-400">*</span></label>
        <input type="text" name="username" class="inp" placeholder="Choose a username" required>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="text-indigo-200 text-xs font-semibold block mb-1">Password <span class="text-red-400">*</span></label>
          <input type="password" name="password" class="inp" placeholder="Min 6 chars" required>
        </div>
        <div>
          <label class="text-indigo-200 text-xs font-semibold block mb-1">Confirm <span class="text-red-400">*</span></label>
          <input type="password" name="confirm" class="inp" placeholder="Repeat" required>
        </div>
      </div>
      <button type="submit" name="register"
        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition text-sm">
        🎉 Create Account
      </button>
    </form>
  </div>

  <!-- STEP 3 SUCCESS -->
  <?php elseif($step==3): ?>
  <div class="text-center py-4">
    <div class="text-7xl mb-4 animate-bounce">🎉</div>
    <h2 class="text-2xl font-black text-white mb-2">You're Registered!</h2>
    <p class="text-indigo-300 text-sm mb-6">Your parent account is active. Login now to access school announcements and more.</p>
    <a href="login.php"
       class="block w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition text-center">
      → Login Now
    </a>
  </div>
  <?php endif; ?>

  <?php if($step<3): ?>
  <div class="text-center mt-5 pt-4 border-t border-white/10 space-y-2">
    <p class="text-white/40 text-xs">Already have an account? <a href="login.php" class="text-indigo-300 hover:text-white font-semibold">Login →</a></p>
    <a href="index.php" class="text-white/30 hover:text-white/60 text-xs block transition">← Back to Portal</a>
  </div>
  <?php endif; ?>

</div>
</body>
</html>
