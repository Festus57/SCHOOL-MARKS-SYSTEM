<?php
session_start();
include 'includes/connection.php';

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $query = mysqli_query($conn, $sql);

    if(mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_assoc($query);

        if(password_verify($password, $row['password'])){

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['fullname'] = $row['fullname'];

            if($row['role'] == "admin"){
                header("Location: admin/dashboard.php");
                exit();
            }

            elseif($row['role'] == "teacher"){
                header("Location: teacher/dashboard.php");
                exit();
            }

            else{
                header("Location: student/dashboard.php");
                exit();
            }

        }else{
            $error = "Incorrect password.";
        }

    }else{
        $error = "Account not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — School Marks System</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
* { font-family: 'Outfit', sans-serif; font-size: 13px; }
body { 
    background-color: #f0f4f8;
    background-image: 
        radial-gradient(circle at 15% 50%, rgba(26, 5, 99, 0.04), transparent 25%),
        radial-gradient(circle at 85% 30%, rgba(37, 99, 235, 0.04), transparent 25%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}
.login-card {
    background: white;
    border-radius: 28px;
    box-shadow: 0 20px 40px -15px rgba(26, 5, 99, 0.15);
    border: 1px solid rgba(255,255,255,0.8);
    overflow: hidden;
    position: relative;
    width: 100%;
    max-width: 340px;
}
.input-field {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    outline: none;
    transition: all 0.3s ease;
    color: #1e293b;
    font-weight: 500;
}
.input-field::placeholder { color: #94a3b8; font-weight: 400; }
.input-field:focus {
    background: white;
    border-color: #1a0563;
    box-shadow: 0 0 0 4px rgba(26, 5, 99, 0.08);
}
.btn-login {
    background: #1a0563;
    color: white;
    padding: 16px;
    border-radius: 14px;
    font-weight: 700;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 14px;
    letter-spacing: 0.5px;
}
.btn-login:hover {
    background: #250983;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -8px rgba(26, 5, 99, 0.5);
}
</style>
</head>
<body class="p-4 sm:p-8">

<div class="login-card p-8 sm:p-10 z-10 relative mx-auto">
    
    <!-- Top Decoration -->
    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-[#1a0563] to-blue-500"></div>

    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-[#1a0563] text-white rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-[#1a0563]/30 transform rotate-3 transition hover:rotate-0">
            <i class="fa fa-graduation-cap text-3xl -rotate-3 transition hover:rotate-0"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-[#1a0563] tracking-tight" style="font-size: 24px;">Admin Login</h1>
        <p class="text-gray-500 font-semibold text-[11px] mt-1 uppercase tracking-wider">School Marks System</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-2xl mb-6 flex items-start gap-3">
            <i class="fa fa-exclamation-circle mt-0.5 text-lg"></i>
            <div>
                <p class="font-bold text-sm">Authentication Failed</p>
                <p class="text-xs mt-0.5 opacity-90"><?= $error ?></p>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-widest mb-2 ml-1">Email Address</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 transition group-focus-within:text-[#1a0563]">
                    <i class="fa fa-envelope text-sm"></i>
                </span>
                <input type="email" name="email" class="input-field pl-11" placeholder="e.g. admin@school.com" required>
            </div>
        </div>
        <div>
            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-widest mb-2 ml-1">Password</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 transition group-focus-within:text-[#1a0563]">
                    <i class="fa fa-lock text-sm"></i>
                </span>
                <input type="password" name="password" class="input-field pl-11" placeholder="••••••••" required>
            </div>
        </div>
        
        <div class="flex items-center justify-between mt-3 mb-8">
            <label class="flex items-center gap-2 cursor-pointer group">
                <div class="relative flex items-center justify-center">
                    <input type="checkbox" class="peer appearance-none w-4 h-4 border border-gray-300 rounded cursor-pointer checked:bg-[#1a0563] checked:border-[#1a0563] transition">
                    <i class="fa fa-check absolute text-white text-[10px] opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                </div>
                <span class="text-gray-500 font-semibold text-xs group-hover:text-gray-700 transition">Remember me</span>
            </label>
            <a href="#" class="text-[#1a0563] font-bold text-xs hover:underline">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn-login group relative overflow-hidden">
            <span class="relative z-10 flex items-center justify-center">
                Sign In <i class="fa fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
            </span>
            <div class="absolute inset-0 h-full w-full bg-white/20 scale-x-0 group-hover:scale-x-100 transition-transform origin-left rounded-14"></div>
        </button>
    </form>

</div>

</body>
</html>