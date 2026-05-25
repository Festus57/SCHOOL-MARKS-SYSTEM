<?php
session_start();
include '../includes/connection.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

$classes = mysqli_query($conn,"SELECT * FROM classes");
$subjects = mysqli_query($conn,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Select Marks</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>
*{
    font-family: 'Outfit', sans-serif;
}
body{
    background:#f1f5f9;
    font-size:13px;
}
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
select,input{
    width:100%;
    padding:10px;
    border-radius:10px;
    background:#f1f5f9;
    border:1px solid #e2e8f0;
}
</style>

</head>

<body>

<div class="max-w-3xl mx-auto p-6">

<div class="card">

<h1 class="text-2xl font-semibold text-blue-800 mb-5">
Select Marks Entry
</h1>

<form method="GET" action="enter_marks.php"
      class="space-y-4">

    <div>
        <label>Class</label>
        <select name="class_id" required>
            <option value="">Select Class</option>
            <?php while($c=mysqli_fetch_assoc($classes)){ ?>
            <option value="<?= $c['class_id'] ?>">
                <?= $c['class_name'] ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div>
        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">Select Subject</option>
            <?php while($s=mysqli_fetch_assoc($subjects)){ ?>
            <option value="<?= $s['subject_id'] ?>">
                <?= $s['subject_name'] ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div>
        <label>Term</label>
        <select name="term" required>
            <option>Term 1</option>
            <option>Term 2</option>
            <option>Term 3</option>
        </select>
    </div>

    <div>
        <label>Academic Year</label>
        <input type="text" name="year" placeholder="2026" required>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full">
        Continue
    </button>

</form>

</div>

</div>

</body>
</html>