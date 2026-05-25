<?php
session_start();
include '../includes/connection.php';

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM teachers WHERE email='$email'");

    if(mysqli_num_rows($query) > 0){

        $teacher = mysqli_fetch_assoc($query);

        if(password_verify($password, $teacher['password'])){

            $_SESSION['teacher_id'] = $teacher['teacher_id'];
            $_SESSION['teacher_name'] = $teacher['fullname'];

            header("Location: dashboard.php");
            exit();

        }else{
            $error = "Wrong Password";
        }

    }else{
        $error = "Teacher Not Found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Login</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg,#065f46,#10b981,#6ee7b7);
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
    color:#ecfdf5;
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
                👨‍🏫
            </div>

            <h1 class="text-4xl font-bold text-white">
                Teacher Login
            </h1>

            <p class="text-green-100 mt-2 text-sm">
                Welcome Back Teacher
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
                    class="w-full bg-white text-green-700 hover:bg-green-100 font-semibold py-4 rounded-2xl transition duration-300 shadow-lg">

                Login As Teacher

            </button>

        </form>

        <div class="text-center mt-6">

            <a href="../index.php"
               class="text-white hover:text-green-100 text-sm transition">

                ← Back To Home

            </a>

        </div>

    </div>

</div>

</body>
</html>