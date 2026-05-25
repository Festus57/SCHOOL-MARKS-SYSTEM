<?php
session_start();
include '../includes/connection.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

/* =========================
SCHOOL SETTINGS
========================= */

$school_name = "";
$school_detail = "";
$school_logo = "";
$school_level = "";

/* =========================
SAVE SCHOOL SETTINGS
========================= */

if(isset($_POST['save_school'])){

    $school_name = mysqli_real_escape_string($conn,$_POST['school_name']);
    $school_detail = mysqli_real_escape_string($conn,$_POST['school_detail']);
    $school_level = mysqli_real_escape_string($conn,$_POST['school_level']);

    $logo = $_FILES['school_logo']['name'];
    $tmp = $_FILES['school_logo']['tmp_name'];

    if($logo != ''){

        $folder = "../uploads/".$logo;

        move_uploaded_file($tmp,$folder);

        mysqli_query($conn,"DELETE FROM school_settings");

        mysqli_query($conn,

        "INSERT INTO school_settings(

        school_name,
        school_detail,
        school_logo,
        school_level

        )

        VALUES(

        '$school_name',
        '$school_detail',
        '$logo',
        '$school_level'

        )");

    }else{

        mysqli_query($conn,"DELETE FROM school_settings");

        mysqli_query($conn,

        "INSERT INTO school_settings(

        school_name,
        school_detail,
        school_level

        )

        VALUES(

        '$school_name',
        '$school_detail',
        '$school_level'

        )");
    }
}

/* =========================
LOAD SETTINGS
========================= */

$settings = mysqli_query($conn,
"SELECT * FROM school_settings LIMIT 1");

if(mysqli_num_rows($settings) > 0){

    $set = mysqli_fetch_assoc($settings);

    $school_name = $set['school_name'] ?? '';
    $school_detail = $set['school_detail'] ?? '';
    $school_logo = $set['school_logo'] ?? '';
    $school_level = $set['school_level'] ?? '';
}

/* =========================
FILTERS
========================= */

$class_id = $_GET['class_id'] ?? '';
$term = $_GET['term'] ?? '';
$year = $_GET['year'] ?? '';
$level = $_GET['level'] ?? '';

/* =========================
LOAD CLASSES
========================= */

$classes = mysqli_query($conn,
"SELECT * FROM classes
ORDER BY class_name ASC");

/* =========================
LOAD SUBJECTS
========================= */

$subject_array = [];

$teacher_id = $_SESSION['teacher_id'];

if($class_id != '' && $term != '' && $year != ''){
    $teacher_id = $_SESSION['teacher_id'];

    $subjects = mysqli_query($conn,

    "SELECT DISTINCT

    subjects.subject_id,
    subjects.subject_name

    FROM teacher_subjects

    JOIN subjects
    ON teacher_subjects.subject_id = subjects.subject_id

    WHERE teacher_subjects.teacher_id='$teacher_id'
    AND teacher_subjects.class_id='$class_id'
    AND teacher_subjects.academic_year='$year'

    ORDER BY subjects.subject_name ASC
    ");

    while($sub = mysqli_fetch_assoc($subjects)){

        $subject_array[] = $sub;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Class Results</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Outfit',sans-serif;
    box-sizing:border-box;
}

body{
    background:#eef2ff;
    margin:0;
    padding:0;
    color:#1e293b;
}

.page-container{
    max-width:1900px;
    margin:auto;
    padding:18px;
}

.card-box{
    background:white;
    border-radius:28px;
    padding:22px;
    margin-bottom:20px;
    box-shadow:0 10px 35px rgba(15,23,42,0.06);
    border:1px solid #e2e8f0;
}

.title{
    font-size:22px;
    font-weight:800;
    color:#1e3a8a;
}

.sub-title{
    font-size:12px;
    color:#64748b;
    margin-top:4px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:14px;
}

.input{
    width:100%;
    border:1px solid #cbd5e1;
    border-radius:18px;
    padding:13px 14px;
    outline:none;
    font-size:12px;
    background:#f8fafc;
}

.input:focus{
    border-color:#2563eb;
    background:white;
}

.btn{
    border:none;
    border-radius:18px;
    padding:13px;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn-blue{
    background:#1d4ed8;
    color:white;
}

.btn-blue:hover{
    background:#1e40af;
}

.btn-green{
    background:#16a34a;
    color:white;
}

.btn-green:hover{
    background:#15803d;
}

.print-area{
    background:white;
    border-radius:30px;
    padding:35px;
    border:1px solid #dbeafe;
    box-shadow:0 10px 30px rgba(15,23,42,0.05);
}

.school-header{
    text-align:center;
    border-bottom:2px solid #e2e8f0;
    padding-bottom:25px;
    margin-bottom:25px;
}

.school-logo{
    width:95px;
    height:95px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #dbeafe;
    margin:auto;
    margin-bottom:14px;
}

.school-name{
    font-size:30px;
    font-weight:900;
    color:#1e3a8a;
    text-transform:uppercase;
}

.school-detail{
    font-size:11px;
    color:#64748b;
    margin-top:6px;
}

.report-title{
    font-size:18px;
    font-weight:700;
    margin-top:18px;
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
    gap:10px;
    margin-top:20px;
}

.info-box{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    padding:12px;
    border-radius:18px;
}

.info-label{
    font-size:10px;
    color:#64748b;
}

.info-value{
    font-size:13px;
    font-weight:700;
    color:#0f172a;
}

.table-wrapper{
    overflow:auto;
    border-radius:20px;
    border:1px solid #dbeafe;
    margin-top:25px;
}

.result-table{
    width:100%;
    min-width:1800px;
    border-collapse:collapse;
}

.result-table th{
    background:#1e3a8a;
    color:white;
    padding:10px;
    border:1px solid #dbeafe;
    font-size:11px;
    text-align:center;
}

.result-table td{
    padding:9px;
    border:1px solid #e2e8f0;
    font-size:11px;
    text-align:center;
}

.student-col{
    text-align:left !important;
    min-width:220px;
    background:#f8fafc;
    color:#1e3a8a;
    font-weight:700;
    position:sticky;
    left:0;
}

.total-box{
    color:#2563eb;
    font-weight:800;
}

.avg-box{
    color:#7c3aed;
    font-weight:800;
}

.grade-badge{
    background:#fef3c7;
    color:#92400e;
    padding:5px 12px;
    border-radius:999px;
    font-size:10px;
    font-weight:700;
}

.pass-badge{
    background:#dcfce7;
    color:#166534;
    padding:5px 12px;
    border-radius:999px;
    font-size:10px;
    font-weight:700;
}

.fail-badge{
    background:#fee2e2;
    color:#dc2626;
    padding:5px 12px;
    border-radius:999px;
    font-size:10px;
    font-weight:700;
}

.summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:16px;
    margin-top:25px;
}

.summary-card{
    border-radius:24px;
    padding:22px;
    border:1px solid #e2e8f0;
}

.summary-title{
    font-size:11px;
    color:#64748b;
}

.summary-number{
    font-size:32px;
    font-weight:900;
    margin-top:10px;
}

@media print{

    body{
        background:white;
    }

    .no-print{
        display:none;
    }

    .print-area{
        border:none;
        box-shadow:none;
        padding:0;
    }

    .result-table{
        min-width:100%;
    }

    .result-table th{
        font-size:9px;
    }

    .result-table td{
        font-size:9px;
    }
}

</style>

</head>

<body>

          <!-- HEADER -->
<div class="w-full bg-blue-900 border-b border-blue-100 shadow-sm mb-4">

    <div class="max-w-7xl mx-auto px-4 md:px-6 py-5">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <!-- LEFT SIDE -->

            <div>

                <h1 class="text-2xl md:text-3xl font-semibold text-white">
                    Teacher Dashboard
                </h1>

                <p class="text-blue-200 mt-1 text-sm">
                    Welcome back,
                    <?php echo $_SESSION['teacher_name']; ?>
                </p>

            </div>

            <!-- RIGHT SIDE -->

            <div>

                <a href="dashboard.php"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm transition shadow-sm">

                    Back to Dashboard

                </a>

            </div>

        </div>

    </div>

</div>

<div class="page-container">
    <!-- =========================
SCHOOL INFORMATION
========================= -->

<div class="card-box no-print">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>

            <h1 class="title">
                School Information
            </h1>

            <p class="sub-title">
                Configure school logo, school type and institution details
            </p>

        </div>

        <?php if($school_logo != ''){ ?>

        <div class="flex justify-center md:justify-end">

            <img src="../uploads/<?= $school_logo ?>"
                 class="w-20 h-20 rounded-full object-cover border-4 border-blue-100 shadow-lg">

        </div>

        <?php } ?>

    </div>

    <form method="POST"
          enctype="multipart/form-data"
          class="form-grid">

        <!-- LOGO -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Logo

            </label>

            <input type="file"
                   name="school_logo"
                   class="input">

        </div>

        <!-- SCHOOL NAME -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Name

            </label>

            <input type="text"
                   name="school_name"
                   value="<?= $school_name ?>"
                   placeholder="Ex: Rushaki College"
                   class="input"
                   required>

        </div>

        <!-- SCHOOL LEVEL -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Level

            </label>

            <select name="school_level"
                    class="input"
                    required>

                <option value="">
                    Select Level
                </option>

                <option value="Primary"

                <?= ($school_level == 'Primary') ? 'selected' : '' ?>>

                    Primary

                </option>

                <option value="Secondary"

                <?= ($school_level == 'Secondary') ? 'selected' : '' ?>>

                    Secondary

                </option>

                <option value="Primary & Secondary"

                <?= ($school_level == 'Primary & Secondary') ? 'selected' : '' ?>>

                    Primary & Secondary

                </option>

            </select>

        </div>

        <!-- SCHOOL DETAIL -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Details

            </label>

            <input type="text"
                   name="school_detail"
                   value="<?= $school_detail ?>"
                   placeholder="Ex: Excellence in Education"
                   class="input"
                   required>

        </div>
        
                <!-- SCHOOL DETAIL -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Email

            </label>

            <input type="text"
                   name="school_detail"
                   value="<?= $school_detail ?>"
                   placeholder="Ex: Excellence in Education"
                   class="input"
                   required>

        </div>

                <!-- SCHOOL DETAIL -->

        <div>

            <label class="block text-[11px] font-semibold text-slate-600 mb-2">

                School Phone number

            </label>

            <input type="text"
                   name="school_detail"
                   value="<?= $school_detail ?>"
                   placeholder="Ex: Excellence in Education"
                   class="input"
                   required>

        </div>

        <!-- BUTTON -->

        <div class="flex items-end">

            <button type="submit"
                    name="save_school"
                    class="btn btn-blue w-full">

                Save School Info

            </button>

        </div>

    </form>

</div>

<!-- FILTER AREA -->

<div class="card-box no-print">

<h1 class="title">
Generate Class Results
</h1>

<p class="sub-title">
Generate class academic report according to academic year
</p>

<form method="GET" class="form-grid mt-6">

<select name="class_id" class="input" required>

<option value="">
Select Class
</option>

<?php while($class = mysqli_fetch_assoc($classes)){ ?>

<option value="<?= $class['class_id'] ?>"

<?= ($class_id == $class['class_id']) ? 'selected' : '' ?>>

<?= $class['class_name'] ?>

</option>

<?php } ?>

</select>

<!-- LOAD LEVELS -->

<?php

$levels = mysqli_query($conn,
"SELECT * FROM levels ORDER BY level_name ASC");

?>

<!-- LEVEL SELECT -->

<select name="level"
        class="input"
        required>

    <option value="">
        Select Level
    </option>

    <?php while($lvl = mysqli_fetch_assoc($levels)){ ?>

    <option value="<?= $lvl['level_name'] ?>"

    <?= ($level == $lvl['level_name']) ? 'selected' : '' ?>>

        <?= $lvl['level_name'] ?>

    </option>

    <?php } ?>

</select>

<select name="term" class="input" required>

<option value="">
Select Term
</option>

<option value="Term 1"
<?= ($term == 'Term 1') ? 'selected' : '' ?>>
Term 1
</option>

<option value="Term 2"
<?= ($term == 'Term 2') ? 'selected' : '' ?>>
Term 2
</option>

<option value="Term 3"
<?= ($term == 'Term 3') ? 'selected' : '' ?>>
Term 3
</option>

</select>

<input type="text"
       name="year"
       value="<?= $year ?>"
       placeholder="2025-2026"
       class="input"
       required>

<button type="submit"
        class="btn btn-blue">

Generate Result

</button>

</form>

</div>

<?php
if($class_id != '' && $term != '' && $year != ''){

$class_query = mysqli_query($conn,
"SELECT * FROM classes
WHERE class_id='$class_id'");

$class_row = mysqli_fetch_assoc($class_query);

$students = mysqli_query($conn,

"SELECT * FROM students

WHERE class_id='$class_id'
AND academic_year='$year'

ORDER BY fullname ASC
");

$total_students = mysqli_num_rows($students);

$total_promoted = 0;
$total_failed = 0;
?>

<div class="print-area">

<div class="school-header">

<?php if($school_logo != ''){ ?>

<img src="../uploads/<?= $school_logo ?>"
     class="school-logo">

<?php } ?>

<h1 class="school-name">

<?= $school_name ?>

</h1>

<p class="school-detail">

<?= $school_detail ?>

</p>

<h2 class="report-title">
STUDENT ACADEMIC REPORT
</h2>

<div class="info-grid">

<div class="info-box">

<div class="info-label">
Class
</div>

<div class="info-value">
<?= $class_row['class_name'] ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
Level
</div>

<div class="info-value">
<?= $level ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
Term
</div>

<div class="info-value">
<?= $term ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
Academic Year
</div>

<div class="info-value">
<?= $year ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
School Type
</div>

<div class="info-value">
<?= $school_level ?>
</div>

</div>

</div>

</div>

<div class="table-wrapper">

<table class="result-table">

<tr>

<th rowspan="2">
Student Name
</th>

<?php foreach($subject_array as $subject){ ?>

<th colspan="5">

<?= $subject['subject_name'] ?>

</th>

<?php } ?>

<th rowspan="2">
Total
</th>

<th rowspan="2">
Average
</th>

<th rowspan="2">
Grade
</th>

<th rowspan="2">
Decision
</th>

</tr>

<tr>

<?php foreach($subject_array as $subject){ ?>

<th>T1/30marks</th>
<th>T2/30marks</th>
<th>T3/40marks</th>
<th>Exam/100marks</th>
<th>Final%</th>

<?php } ?>

</tr>

<?php while($student = mysqli_fetch_assoc($students)){ ?>

<?php

$total_marks = 0;
$subject_count = 0;

?>

<tr>

<td class="student-col">

<?= $student['fullname'] ?>

</td>

<?php foreach($subject_array as $subject){ ?>

<?php

$subject_id = $subject['subject_id'];

$mark_query = mysqli_query($conn,

"SELECT marks.*

FROM marks

INNER JOIN teacher_subjects

ON marks.subject_id = teacher_subjects.subject_id

WHERE marks.student_id='{$student['student_id']}'

AND marks.subject_id='$subject_id'

AND marks.term='$term'

AND marks.academic_year='$year'



AND teacher_subjects.class_id='$class_id'

AND teacher_subjects.academic_year='$year'

LIMIT 1
");
if(mysqli_num_rows($mark_query) > 0){

    $mark = mysqli_fetch_assoc($mark_query);

    $test1 = $mark['test1'];
    $test2 = $mark['test2'];
    $test3 = $mark['test3'];
    $exam = $mark['exam'];
    $final_mark = $mark['final_mark'];

}else{

    $test1 = '-';
    $test2 = '-';
    $test3 = '-';
    $exam = '-';
    $final_mark = 0;
}
if($final_mark > 0){

    $total_marks += $final_mark;
    $subject_count++;
}

?>

<td><?= $test1 ?></td>
<td><?= $test2 ?></td>
<td><?= $test3 ?></td>
<td><?= $exam ?></td>
<td><?= $final_mark ?></td>
 
<?php } ?>

<?php

$average = 0;

if($subject_count > 0){

    $average = round($total_marks / $subject_count,1);
}

if($average >= 80){

    $grade = "A";

}elseif($average >= 70){

    $grade = "B";

}elseif($average >= 60){

    $grade = "C";

}elseif($average >= 50){

    $grade = "D";

}else{

    $grade = "F";
}

if($average >= 50){

    $decision = "PROMOTED";
    $total_promoted++;

}else{

    $decision = "FAILED";
    $total_failed++;
}

?>

<td class="total-box">

<?= $total_marks ?>

</td>

<td class="avg-box">

<?= $average ?>%

</td>

<td>

<span class="grade-badge">

<?= $grade ?>

</span>

</td>

<td>

<?php if($decision == "PROMOTED"){ ?>

<span class="pass-badge">

PROMOTED

</span>

<?php } else { ?>

<span class="fail-badge">

FAILED

</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<div class="summary-grid">

<div class="summary-card bg-green-50">

<div class="summary-title">
Promoted Students
</div>

<div class="summary-number text-green-700">

<?= $total_promoted ?>

</div>

</div>

<div class="summary-card bg-red-50">

<div class="summary-title">
Failed Students
</div>

<div class="summary-number text-red-700">

<?= $total_failed ?>

</div>

</div>

<div class="summary-card bg-blue-50">

<div class="summary-title">
Total Students
</div>

<div class="summary-number text-blue-700">

<?= $total_students ?>

</div>

</div>

</div>

<div class="mt-8 flex justify-end no-print">

<button onclick="window.print()"
        class="btn btn-green">

Print Result

</button>

</div>

</div>

<?php } ?>

</div>

</body>
</html>