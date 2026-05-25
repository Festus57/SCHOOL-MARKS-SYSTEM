<?php
include '../includes/connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);


/* =========================================
GET VALUES (SAFE)
========================================= */

$class_id    = $_GET['class_id'] ?? '';
$year        = $_GET['year'] ?? '';
$student_id  = $_GET['student_id'] ?? '';
$report_type = $_GET['report_type'] ?? '';
$term        = $_GET['term'] ?? '';

$class_id   = trim($class_id);
$year       = trim($year);
$student_id = trim($student_id);
$term       = trim($term);


/* =========================================
SCHOOL (1 QUERY ONLY)
========================================= */

$school = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM school_settings LIMIT 1")
);


/* =========================================
CLASS INFO (FIXED WARNING)
========================================= */

$class_info = null;

if (!empty($class_id)) {
$class_info = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT classes.*, levels.level_name
FROM classes
LEFT JOIN levels ON classes.level_id = levels.level_id
WHERE classes.class_id='$class_id'
LIMIT 1
"));
}

/* =========================================
STUDENTS
========================================= */

$students = mysqli_query($conn, "
SELECT student_id, fullname
FROM students
WHERE class_id='$class_id'
AND academic_year='$year'
ORDER BY fullname ASC
");

/* =========================================
GRADE FUNCTIONS
========================================= */

function grade($m){
if($m >= 80) return "A";
if($m >= 70) return "B";
if($m >= 60) return "C";
if($m >= 50) return "D";
return "F";
}

function remark($m){
if($m >= 80) return "Excellent";
if($m >= 70) return "Very Good";
if($m >= 60) return "Good";
if($m >= 50) return "Pass";
return "Fail";
}

/* =========================================
REPORT DATA (FIXED MAIN ISSUE)
========================================= */

$student = null;
$results = [];
$total_marks = 0;
$subject_count = 0;

if (!empty($student_id)) {

/* STUDENT INFO */
$student = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT students.*, classes.class_name, levels.level_name
FROM students
LEFT JOIN classes ON students.class_id = classes.class_id
LEFT JOIN levels ON students.level_id = levels.level_id
WHERE students.student_id='$student_id'
LIMIT 1
"));

/* =========================================
GET SUBJECTS FROM TEACHER ASSIGNMENT
========================================= */

$subjects_q = mysqli_query($conn, "
SELECT DISTINCT subjects.subject_id, subjects.subject_name
FROM teacher_subjects
INNER JOIN subjects ON teacher_subjects.subject_id = subjects.subject_id
WHERE teacher_subjects.class_id='$class_id'
AND teacher_subjects.academic_year='$year'
");

/* =========================================
GET ALL SUBJECTS OF CLASS + MARKS
FIXED VERSION
========================================= */

$results = [];
$total_marks = 0;
$subject_count = 0;

/*
IMPORTANT:
THIS LOADS SUBJECTS FROM teacher_subjects
BECAUSE SUBJECTS ARE ASSIGNED TO CLASS
THROUGH teacher_subjects TABLE
*/

$subjects_q = mysqli_query($conn, "

SELECT DISTINCT

subjects.subject_id,
subjects.subject_name

FROM teacher_subjects

INNER JOIN subjects
ON teacher_subjects.subject_id = subjects.subject_id

WHERE teacher_subjects.class_id='$class_id'
AND teacher_subjects.academic_year='$year'

ORDER BY subjects.subject_name ASC

");

/* LOOP SUBJECTS */

while($sub = mysqli_fetch_assoc($subjects_q)){

    $sid = $sub['subject_id'];

    /* TERM FILTER */

    $where_term = "";

    if($report_type == 'term' && $term != ''){

        $where_term = "AND term='$term'";
    }

    /* LOAD MARKS */

    $mark_q = mysqli_query($conn, "

    SELECT *

    FROM marks

    WHERE student_id='$student_id'
    AND subject_id='$sid'
    AND academic_year='$year'

    $where_term

    LIMIT 1

    ");

    $mark = mysqli_fetch_assoc($mark_q);

    /* IF NO MARKS FOUND */

    if(!$mark){

        $mark = [

            'test1' => 0,
            'test2' => 0,
            'test3' => 0,
            'exam' => 0,
            'final_mark' => 0,
            'grade' => '-'

        ];
    }

    /* ADD SUBJECT NAME */

    $mark['subject_name'] = $sub['subject_name'];

    /* SAVE RESULT */

    $results[] = $mark;

    /* TOTAL */

    $total_marks += $mark['final_mark'];

    $subject_count++;
}
}

/* =========================================
FINAL CALCULATION
========================================= */

$average = ($subject_count > 0)
    ? round($total_marks / $subject_count, 1)
    : 0;

$overall_grade = grade($average);




?>
<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Student Report Card</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
background:#e5e7eb;
font-family:Arial,sans-serif;
}

.report-card{
background:white;
max-width:1200px;
margin:auto;
padding:25px;
border:3px solid #111827;
position:relative;
}

.table{
width:100%;
border-collapse:collapse;
}

.table th{
background:#1e3a8a;
color:white;
padding:10px;
font-size:13px;
border:1px solid #000;
}

.table td{
padding:10px;
font-size:13px;
border:1px solid #000;
text-align:center;
}

.input{
width:100%;
padding:14px;
border-radius:12px;
border:1px solid #cbd5e1;
outline:none;
background:#f8fafc;
}

.input:focus{
border-color:#2563eb;
background:white;
}

.btn{
padding:14px;
border-radius:12px;
color:white;
font-weight:600;
transition:0.3s;
}

@media print{

.no-print{
display:none;
}

body{
background:white;
}

.report-card{
border:none;
padding:0;
}

}

</style>

</head>

<body>

<div class="">

<!-- HEADER -->

<div class="bg-gradient-to-r from-blue-900 to-indigo-800 p-8 text-white shadow-xl mb-8 no-print">

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

<div>

<h1 class="text-4xl font-black">
Student Report System
</h1>

<p class="text-blue-100 mt-2">

Generate printable report cards

</p>

</div>

<div class="flex gap-3">

<a href="dashboard.php"
class="bg-red-800 hover:bg-red-600 px-5 py-3 rounded-2xl">

Back to Dashboard

</a>

<button onclick="window.print()"
class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-2xl">

Print Report

</button>

</div>

</div>

</div>

<!-- CLASS INFO -->

<?php if($class_info){ ?>

<div class="bg-white rounded-3xl p-6 shadow-sm mb-8 no-print">

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

<div class="bg-blue-50 rounded-2xl p-5">

<p class="text-gray-500 text-xs mb-2">
Class
</p>

<h2 class="font-bold text-blue-900 text-lg">

<?= $class_info['class_name'] ?>

</h2>

</div>

<div class="bg-purple-50 rounded-2xl p-5">

<p class="text-gray-500 text-xs mb-2">
Level
</p>

<h2 class="font-bold text-purple-800 text-lg">

<?= $class_info['level_name'] ?>

</h2>

</div>

<div class="bg-green-50 rounded-2xl p-5">

<p class="text-gray-500 text-xs mb-2">
Academic Year
</p>

<h2 class="font-bold text-green-700 text-lg">

<?= $year ?>

</h2>

</div>

</div>

</div>

<?php } ?>

<!-- FILTER -->

<div class="bg-white rounded-3xl p-6 shadow-sm mb-8 no-print">

<form method="GET"
class="grid grid-cols-1 md:grid-cols-5 gap-4">

<input type="hidden"
name="class_id"
value="<?= $class_id ?>">

<input type="hidden"
name="year"
value="<?= $year ?>">

<!-- STUDENT -->

<select name="student_id"
class="input"
required>

<option value="">
Select Student
</option>

<?php while($std = mysqli_fetch_assoc($students)){ ?>

<option value="<?= $std['student_id'] ?>"

<?= ($student_id == $std['student_id']) ? 'selected' : '' ?>>

<?= $std['fullname'] ?>

</option>

<?php } ?>

</select>

<!-- REPORT TYPE -->

<select name="report_type"
class="input"
required>

<option value="">
Select Report Type
</option>

<option value="term"
<?= ($report_type == 'term') ? 'selected' : '' ?>>

Term Report

</option>

<option value="year"
<?= ($report_type == 'year') ? 'selected' : '' ?>>

Year Report

</option>

</select>

<!-- TERM -->

<select name="term"
class="input">

<option value="">
Select Term
</option>

<option value="Term 1">
Term 1
</option>

<option value="Term 2">
Term 2
</option>

<option value="Term 3">
Term 3
</option>

</select>

<button type="submit"
class="btn bg-blue-700 hover:bg-blue-800">

Generate Report

</button>

</form>

</div>

<?php if($student){ ?>

<!-- REPORT CARD -->

<div class="report-card">

<!-- SCHOOL HEADER -->

<div class="flex items-center justify-between border-b-4 border-black pb-5 mb-5">

<div class="flex items-center gap-5">

<?php if(!empty($school['school_logo'])){ ?>

<img src="../uploads/<?= $school['school_logo'] ?>"
class="w-24 h-24 rounded-full object-cover border-4 border-yellow-400">

<?php } ?>

<div>

<h1 class="text-5xl font-black tracking-wide">
REPORT CARD
</h1>

<h2 class="text-2xl font-bold mt-2">

<?= $school['school_name'] ?? 'School Name' ?>

</h2>

<p class="text-gray-500 mt-1">

<?= $school['school_detail'] ?? '' ?>

</p>

</div>

</div>

<div class="text-right">

<p class="font-bold">
Academic Year:
<?= $year ?>
</p>

<p class="font-bold mt-2">

<?= ($report_type == 'year')
? 'Year Report'
: $term ?>

</p>

</div>

</div>

<!-- STUDENT INFO -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

<div class="border-b border-black pb-2">
<b>Student Name:</b>
<?= $student['fullname'] ?>
</div>

<div class="border-b border-black pb-2">
<b>Gender:</b>
<?= $student['gender'] ?>
</div>

<div class="border-b border-black pb-2">
<b>Student ID:</b>
<?= $student['student_id'] ?>
</div>

<div class="border-b border-black pb-2">
<b>Class:</b>
<?= $student['class_name'] ?>
</div>

<div class="border-b border-black pb-2">
<b>Level:</b>
<?= $student['level_name'] ?>
</div>

<div class="border-b border-black pb-2">
<b>Year:</b>
<?= $year ?>
</div>

</div>

<!-- RESULT TABLE -->

<div class="overflow-auto">

<table class="table">

<tr>

<th rowspan="2">
Subject
</th>

<th colspan="3">
Tests
</th>

<th rowspan="2">
Exam
</th>

<th rowspan="2">
Total Test
</th>

<th rowspan="2">
Final %
</th>

<th rowspan="2">
Grade
</th>

<th rowspan="2">
Remark
</th>

</tr>

<tr>

<th>
Test 1
</th>

<th>
Test 2
</th>

<th>
Test 3
</th>

</tr>

<?php if(!empty($results)){ ?>

<?php foreach($results as $r){ ?>

<tr>
<td align="left"><?= $r['subject_name'] ?></td>
<td><?= $r['test1'] ?? 0 ?>/30</td>
<td><?= $r['test2'] ?? 0 ?>/30</td>
<td><?= $r['test3'] ?? 0 ?>/40</td>
<td><?= $r['exam'] ?? 0 ?></td>
<td><?= $r['test1'] + $r['test2'] + $r['test3'] ?></td>
<td class="font-bold text-blue-800"><?= $r['final_mark'] ?>%</td>
<td class="font-bold"><?= grade($r['final_mark']) ?></td>
<td><?= remark($r['final_mark']) ?></td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="9" style="text-align:center; color:red;">
No results found for this student
</td>
</tr>

<?php } ?>

</table>

</div>

<!-- SUMMARY -->

<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mt-8">

<div class="bg-blue-50 rounded-2xl p-6 text-center border">

<p class="text-gray-500">
Total Marks
</p>

<h1 class="text-4xl font-black text-blue-800 mt-2">

<?= $total_marks ?>

</h1>

</div>

<div class="bg-green-50 rounded-2xl p-6 text-center border">

<p class="text-gray-500">
Average
</p>

<h1 class="text-4xl font-black text-green-700 mt-2">

<?= $average ?>%

</h1>

</div>

<div class="bg-yellow-50 rounded-2xl p-6 text-center border">

<p class="text-gray-500">
Overall Grade
</p>

<h1 class="text-4xl font-black text-yellow-700 mt-2">

<?= $overall_grade ?>

</h1>

</div>

<div class="bg-purple-50 rounded-2xl p-6 text-center border">

<p class="text-gray-500">
Remarks
</p>

<h1 class="text-2xl font-black text-purple-700 mt-2">

<?= remark($average) ?>

</h1>

</div>

</div>

<!-- ATTENDANCE -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-10">

<div class="border rounded-2xl p-5">

<p class="text-gray-500 mb-2">
Days Present
</p>

<h2 class="text-3xl font-bold">
____
</h2>

</div>

<div class="border rounded-2xl p-5">

<p class="text-gray-500 mb-2">
Days Absent
</p>

<h2 class="text-3xl font-bold">
____
</h2>

</div>

<div class="border rounded-2xl p-5">

<p class="text-gray-500 mb-2">
Attendance %
</p>

<h2 class="text-3xl font-bold">
____
</h2>

</div>

</div>

<!-- COMMENTS -->

<div class="mt-10">

<h2 class="text-xl font-bold mb-4">
Teacher Remarks
</h2>

<div class="border-b border-black h-10 mb-5"></div>
<div class="border-b border-black h-10 mb-5"></div>
<div class="border-b border-black h-10 mb-5"></div>

</div>

<!-- SIGNATURE -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-14">

<div>

<p class="font-bold mb-10">
Class Teacher Signature
</p>

<div class="border-b border-black"></div>

</div>

<div>

<p class="font-bold mb-10">
Head Teacher Signature
</p>

<div class="border-b border-black"></div>

</div>

<div>

<p class="font-bold mb-10">
School Stamp
</p>

<div class="border-b border-black"></div>

</div>

</div>

</div>

<?php } ?>

</div>

</body>
</html>