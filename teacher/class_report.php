<?php
include '../includes/connection.php';

/* =========================
GET FILTERS
========================= */

$class_id = $_GET['class_id'] ?? '';
$term = $_GET['term'] ?? '';
$year = $_GET['year'] ?? '';

/* =========================
LOAD CLASSES
========================= */

$classes = mysqli_query($conn,
"SELECT * FROM classes ORDER BY class_name ASC");

/* =========================
LOAD LEVELS
========================= */

$levels = mysqli_query($conn,
"SELECT * FROM levels ORDER BY level_name ASC");

/* =========================
LOAD SUBJECTS (IF CLASS SELECTED)
========================= */

$subjects = [];

if($class_id != '' && $year != ''){

    $sub_q = mysqli_query($conn,
    "SELECT DISTINCT s.subject_id, s.subject_name
     FROM teacher_subjects ts
     JOIN subjects s ON ts.subject_id = s.subject_id
     WHERE ts.class_id='$class_id'
     AND ts.academic_year='$year'");

    while($row = mysqli_fetch_assoc($sub_q)){
        $subjects[] = $row;
    }
}

/* =========================
LOAD STUDENTS
========================= */

$students = [];

if($class_id != '' && $year != ''){

$students = mysqli_query($conn,
"SELECT * FROM students
 WHERE class_id='$class_id'
 AND academic_year='$year'
 ORDER BY fullname ASC");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Student Report</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
    font-family:Arial;
    background:#f1f5f9;
    font-size:13px;
}

/* PRINT */
@media print{
    .no-print{display:none;}
    body{background:white;}
}
</style>

</head>

<body>

<div class="max-w-7xl mx-auto p-5">

<!-- HEADER -->
<div class="bg-blue-900 text-white p-6 rounded-2xl mb-6 no-print">

    <h1 class="text-2xl font-bold">Student Report System</h1>
    <p class="text-blue-200 text-sm">Generate printable student academic reports</p>

</div>

<!-- FILTER -->
<div class="bg-white p-5 rounded-2xl mb-6 no-print">

<form method="GET" class="grid md:grid-cols-4 gap-4">

    <!-- CLASS -->
    <select name="class_id" class="border p-3 rounded-xl" required>
        <option value="">Select Class</option>

        <?php while($c = mysqli_fetch_assoc($classes)){ ?>
            <option value="<?= $c['class_id'] ?>"
            <?= ($class_id == $c['class_id']) ? 'selected' : '' ?>>
                <?= $c['class_name'] ?>
            </option>
        <?php } ?>
    </select>

    <!-- LEVEL -->
    <select name="level" class="border p-3 rounded-xl">
        <option value="">Select Level</option>
        <?php while($l = mysqli_fetch_assoc($levels)){ ?>
            <option value="<?= $l['level_name'] ?>">
                <?= $l['level_name'] ?>
            </option>
        <?php } ?>
    </select>

    <!-- TERM -->
    <select name="term" class="border p-3 rounded-xl" required>
        <option value="">Select Term</option>
        <option value="Term 1">Term 1</option>
        <option value="Term 2">Term 2</option>
        <option value="Term 3">Term 3</option>
    </select>

    <!-- YEAR -->
    <input type="text" name="year" class="border p-3 rounded-xl"
           placeholder="2025-2026" value="<?= $year ?>" required>

    <button class="bg-blue-700 text-white rounded-xl p-3">
        Generate
    </button>

</form>

</div>

<?php if($class_id != '' && $term != '' && $year != ''){ ?>

<!-- REPORT -->
<div class="bg-white p-6 rounded-2xl shadow">

<h2 class="text-xl font-bold mb-4">CLASS REPORT</h2>

<!-- PRINT BUTTON -->
<button onclick="window.print()"
        class="bg-green-600 text-white px-4 py-2 rounded-xl mb-4 no-print">
    Print Report
</button>

<!-- TABLE -->
<div class="overflow-auto">

<table class="w-full border text-xs">

<thead class="bg-blue-900 text-white">

<tr>
    <th class="p-2">Student</th>

    <?php foreach($subjects as $sub){ ?>
        <th colspan="5"><?= $sub['subject_name'] ?></th>
    <?php } ?>

    <th>Total</th>
    <th>Average</th>
    <th>Grade</th>
    <th>Decision</th>
</tr>

</thead>

<tbody>

<?php while($st = mysqli_fetch_assoc($students)){ ?>

<tr class="border">

<td class="p-2 font-bold"><?= $st['fullname'] ?></td>

<?php
$total = 0;
$count = 0;
?>

<?php foreach($subjects as $sub){

$sid = $sub['subject_id'];

$m = mysqli_query($conn,
"SELECT * FROM marks
 WHERE student_id='{$st['student_id']}'
 AND subject_id='$sid'
 AND term='$term'
 AND academic_year='$year'
 LIMIT 1");

$data = mysqli_fetch_assoc($m);

$final = $data['final_mark'] ?? 0;

$total += $final;
$count++;

?>

<td><?= $data['test1'] ?? '-' ?></td>
<td><?= $data['test2'] ?? '-' ?></td>
<td><?= $data['test3'] ?? '-' ?></td>
<td><?= $data['exam'] ?? '-' ?></td>
<td><?= $final ?></td>

<?php } ?>

<?php
$avg = ($count > 0) ? round($total/$count,1) : 0;

$grade = ($avg >= 80) ? "A" :
         (($avg >= 70) ? "B" :
         (($avg >= 60) ? "C" :
         (($avg >= 50) ? "D" : "F")));

$decision = ($avg >= 50) ? "PASS" : "FAIL";
?>

<td class="font-bold"><?= $total ?></td>
<td><?= $avg ?>%</td>
<td><?= $grade ?></td>
<td><?= $decision ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php } ?>

</div>

</body>
</html>