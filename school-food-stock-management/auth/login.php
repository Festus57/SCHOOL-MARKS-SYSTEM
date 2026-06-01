<?php
session_start();
include '../config/db.php';

if (isset($_SESSION['food_user_id'])) {
    header("Location: ../dashboard/index.php");
    exit();
}

$error = '';

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $sql  = "SELECT * FROM food_users WHERE email = ? AND status = 'active'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['food_user_id']  = $user['id'];
            $_SESSION['food_role']     = $user['role'];
            $_SESSION['food_fullname'] = $user['fullname'];
            header("Location: ../dashboard/index.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No active account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – Food Stock System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
* { font-family: 'Outfit', sans-serif; }
body { background: linear-gradient(135deg, #14532d, #16a34a, #4ade80); }
.glass { background: rgba(255,255,255,0.15); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,0.25); }
.inp { width:100%; padding:13px 16px; border-radius:14px; background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3); color:white; outline:none; transition:0.3s; font-size:14px; }
.inp::placeholder { color:#d1fae5; }
.inp:focus { background:rgba(255,255,255,0.25); border-color:white; }
</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="glass w-full max-w-md rounded-3xl shadow-2xl p-8">

    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">🍽️</div>
        <h1 class="text-3xl font-bold text-white">Food Stock System</h1>
        <p class="text-green-100 mt-1 text-sm">School Food Stock Management</p>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-500/20 border border-red-300 text-white p-3 rounded-2xl mb-5 text-sm text-center">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-5">
            <label class="text-white text-sm block mb-2">Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" class="inp" required>
        </div>
        <div class="mb-6">
            <label class="text-white text-sm block mb-2">Password</label>
            <input type="password" name="password" placeholder="Enter your password" class="inp" required>
        </div>
        <button type="submit" name="login"
            class="w-full bg-white text-green-800 hover:bg-green-50 font-semibold py-4 rounded-2xl transition duration-300 shadow-lg text-sm">
            Login to System
        </button>
    </form>

    <div class="text-center mt-6 space-y-2">
        <p class="text-green-200 text-xs">Default: admin@foodstock.com / password</p>
        <a href="../../index.php" class="text-white hover:text-green-200 text-sm transition block">← Back to Main Portal</a>
    </div>

</div>
</body>
</html>
