<?php
session_start();
include '../includes/connection.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

/* GET ALL STUDENTS */
$students = mysqli_query($conn,"
SELECT * FROM students
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Results</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-6">

<h1 class="text-3xl font-bold text-blue-900 mb-6">
    Students Results Overview
</h1>

<?php while($student = mysqli_fetch_assoc($students)){ ?>

<?php
$student_id = $student['student_id'];

/* GET SUBJECT RESULTS */
$results = mysqli_query($conn,"
SELECT 
marks.*,
subjects.subject_name
FROM marks
JOIN subjects ON marks.subject_id = subjects.subject_id
WHERE marks.student_id='$student_id'
");

$total_all = 0;
$count = 0;
?>

<div class="bg-white p-5 rounded-2xl shadow mb-6">

    <h2 class="text-xl font-bold text-blue-800 mb-3">
        <?= $student['fullname'] ?>
    </h2>

    <table class="w-full text-sm">

        <thead class="bg-blue-50">
            <tr>
                <th class="p-2 text-left">Subject</th>
                <th class="p-2">Test Total</th>
                <th class="p-2">Exam</th>
                <th class="p-2">Final %</th>
                <th class="p-2">Grade</th>
            </tr>
        </thead>

        <tbody>

        <?php while($r = mysqli_fetch_assoc($results)){ 

            $total_all += $r['final_mark'];
            $count++;
        ?>

        <tr class="border-b">
            <td class="p-2"><?= $r['subject_name'] ?></td>
            <td class="p-2 text-center"><?= $r['test_total'] ?></td>
            <td class="p-2 text-center"><?= $r['exam'] ?></td>
            <td class="p-2 text-center font-bold text-green-700">
                <?= $r['final_mark'] ?>%
            </td>
            <td class="p-2 text-center">
                <span class="bg-blue-100 px-2 py-1 rounded">
                    <?= $r['grade'] ?>
                </span>
            </td>
        </tr>

        <?php } ?>

        </tbody>

    </table>

    <?php
    $overall = ($count > 0) ? $total_all / $count : 0;
    ?>

    <div class="mt-4 p-3 bg-gray-50 rounded-xl">
        <p class="text-gray-600">
            Overall Average:
            <span class="font-bold text-blue-800">
                <?= round($overall, 2) ?>%
            </span>
        </p>
    </div>

</div>

<?php } ?>

</div>

</body>
</html>