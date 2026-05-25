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
            $error = "Wrong Password";
        }

    }else{
        $error = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg,#1e3a8a,#2563eb,#60a5fa);
}

.glass{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(18px);
    border:1px solid rgba(255,255,255,0.2);
}

.input{
    width:100%;
    padding:14px;
    border-radius:16px;
    background: rgba(255,255,255,0.12);
    border:1px solid rgba(255,255,255,0.25);
    color:white;
    outline:none;
    transition:0.3s;
}

.input::placeholder{
    color:#e5e7eb;
}

.input:focus{
    background: rgba(255,255,255,0.2);
    border-color:white;
}

</style>

</head>

<body>

<div class="min-h-screen flex items-center justify-center p-4">

    <div class="glass w-full max-w-md rounded-3xl shadow-2xl p-8">

        <div class="text-center mb-8">

            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 text-5xl">
                👨‍💼
            </div>

            <h1 class="text-4xl font-bold text-white">
                Admin Login
            </h1>

            <p class="text-blue-100 mt-2 text-sm">
                School Marks Management System
            </p>

        </div>

        <?php
        if(isset($error)){
            echo "
            <div class='bg-red-500/20 border border-red-300 text-white p-3 rounded-2xl mb-5 text-sm'>
                $error
            </div>
            ";
        }
        ?>

        <form method="POST">

            <div class="mb-5">

                <label class="text-white text-sm block mb-2">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       placeholder="Enter your email"
                       class="input"
                       required>

            </div>

            <div class="mb-6">

                <label class="text-white text-sm block mb-2">
                    Password
                </label>

                <input type="password"
                       name="password"
                       placeholder="Enter your password"
                       class="input"
                       required>

            </div>

            <button type="submit"
                    name="login"
                    class="w-full bg-white text-blue-700 hover:bg-blue-100 font-semibold py-4 rounded-2xl transition duration-300 shadow-lg">

                Login As Admin

            </button>

        </form>

        <div class="text-center mt-6">

            <a href="index.php"
               class="text-white hover:text-blue-200 text-sm transition">

                ← Back To Home

            </a>

        </div>

    </div>

</div>

</body>
</html>