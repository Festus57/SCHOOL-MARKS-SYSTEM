<?php
session_start();
include '../includes/connection.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

$class_id = $_GET['class_id'] ?? '';
$subject_id = $_GET['subject_id'] ?? '';
$term = $_GET['term'] ?? '';

/* SUPPORT BOTH year AND academic_year */

$year = '';

if(isset($_GET['academic_year'])){

    $year = $_GET['academic_year'];

}elseif(isset($_GET['year'])){

    $year = $_GET['year'];
}
/* DELETE MARKS FOR ONE STUDENT */
if(isset($_GET['delete'])){

    $mark_id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM marks WHERE id='$mark_id'");

    header("Location: enter_marks.php?class_id=$class_id&subject_id=$subject_id&term=$term&academic_year=$year");
    exit();
}

/* SAVE / UPDATE MARKS */
if(isset($_POST['save'])){

    $student_id = $_POST['student_id'];

    $test1 = $_POST['test1'];
    $test2 = $_POST['test2'];
    $test3 = $_POST['test3'];
    $exam  = $_POST['exam'];

    /* EMPTY = 0 */
    if($test1 == "") $test1 = 0;
    if($test2 == "") $test2 = 0;
    if($test3 == "") $test3 = 0;
    if($exam == "") $exam = 0;

    /* TOTAL TESTS */
    $test_total = $test1 + $test2 + $test3;

    /* FINAL MARK */
    $final_mark = ($test_total * 0.5) + ($exam * 0.5);

    /* GRADE */
    if($final_mark >= 80){
        $grade = "A";
    }
    elseif($final_mark >= 70){
        $grade = "B";
    }
    elseif($final_mark >= 60){
        $grade = "C";
    }
    elseif($final_mark >= 50){
        $grade = "D";
    }
    else{
        $grade = "F";
    }

    /* CHECK EXISTING RECORD */
    $check = mysqli_query($conn,

    "SELECT * FROM marks

    WHERE student_id='$student_id'
    AND subject_id='$subject_id'
    AND term='$term'
    AND academic_year='$year'
    ");

    /* UPDATE */
    if(mysqli_num_rows($check) > 0){

        mysqli_query($conn,

        "UPDATE marks SET

        test1='$test1',
        test2='$test2',
        test3='$test3',
        exam='$exam',

        test_total='$test_total',
        final_mark='$final_mark',
        grade='$grade'

        WHERE student_id='$student_id'
        AND subject_id='$subject_id'
        AND term='$term'
        AND academic_year='$year'
        ");

    }

    /* INSERT */
    else{

        mysqli_query($conn,

        "INSERT INTO marks(

        student_id,
        subject_id,
        teacher_id,
        term,
        academic_year,

        test1,
        test2,
        test3,
        exam,

        test_total,
        final_mark,
        grade

        )

        VALUES(

        '$student_id',
        '$subject_id',
        '$teacher_id',
        '$term',
        '$year',

        '$test1',
        '$test2',
        '$test3',
        '$exam',

        '$test_total',
        '$final_mark',
        '$grade'

        )");
    }

    header("Location: enter_marks.php?class_id=$class_id&subject_id=$subject_id&term=$term&academic_year=$year");
    exit();
}

/* LOAD STUDENTS + MARKS */
$students = mysqli_query($conn,

"SELECT

s.student_id,
s.fullname,

m.id as mark_id,
m.test1,
m.test2,
m.test3,
m.test_total,
m.exam,
m.grade,
m.final_mark

FROM students s

LEFT JOIN marks m

ON s.student_id = m.student_id
AND m.subject_id='$subject_id'
AND m.term='$term'
AND m.academic_year='$year'

WHERE s.class_id='$class_id'
");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Enter Marks</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Outfit',sans-serif;
}

body{
    background:#f1f5f9;
    font-size:13px;
}

.card{
    background:white;
    border-radius:18px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.04);
}

input{
    width:75px;
    padding:7px;
    border-radius:8px;
    border:1px solid #d1d5db;
    background:#f3f4f6;
    text-align:center;
    outline:none;
    font-size:12px;
}

input:focus{
    border:1px solid #2563eb;
    background:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#eff6ff;
    color:#1e3a8a;
    padding:12px;
    text-align:left;
    font-size:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #f1f5f9;
}

.save-btn{
    background:#2563eb;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    font-size:12px;
}

.save-btn:hover{
    background:#1d4ed8;
}

.delete-btn{
    background:#dc2626;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    font-size:12px;
}

.delete-btn:hover{
    background:#b91c1c;
}

.grade{
    background:#dbeafe;
    color:#1d4ed8;
    padding:5px 10px;
    border-radius:30px;
    font-size:11px;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="w-full bg-blue-900 shadow-sm">

    <div class="max-w-7xl mx-auto px-5 py-5 flex justify-between items-center">

        <div>

            <h1 class="text-2xl font-semibold text-white">
                Enter Student Marks
            </h1>

            <p class="text-blue-200 text-sm mt-1">

                <?= $term ?> -
                <?= $year ?>

            </p>

        </div>

        <div class="flex gap-3">

            <a href="dashboard.php"
               class="bg-white text-blue-800 px-4 py-2 rounded-lg text-sm">

                Back Dashboard

            </a>

            <a href="../logout.php"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">

                Logout

            </a>

        </div>

    </div>

</div>

<!-- CONTENT -->

<div class="max-w-7xl mx-auto p-6">

<div class="card">

<div class="flex justify-between items-center mb-6">

    <div>

        <h1 class="text-xl font-semibold text-blue-900">
            Student Marks Table
        </h1>

        <div class="flex flex-wrap gap-4 mt-2 text-sm">

            <p class="text-gray-600">

                Teacher:
                <span class="font-semibold text-blue-700">
                    <?php echo $_SESSION['teacher_name']; ?>
                </span>

            </p>

            <p class="text-gray-600">

                Subject:
                <span class="font-semibold text-green-700">

                    <?php
                    $subject = mysqli_query($conn,
                    "SELECT subject_name
                     FROM subjects
                     WHERE subject_id='$subject_id'");

                    $sub = mysqli_fetch_assoc($subject);

                    echo $sub['subject_name'];
                    ?>

                </span>

            </p>

        </div>

        <p class="text-gray-500 text-sm mt-3">
            Test1/30 • Test2/30 • Test3/40 • Exam/100
        </p>

    </div>

</div>

<div class="overflow-auto">

<table>

<thead>

<tr>

<th class="rounded-l-xl">Student</th>

<th class="text-center">Test 1<br><small>/30marks</small></th>

<th class="text-center">Test 2<br><small>/30marks</small></th>

<th class="text-center">Test 3<br><small>/40marks</small></th>

<th class="text-center">Exam<br><small>/100marks</small></th>

<th class="text-center">Test Total</th>

<th class="text-center">Final %</th>

<th class="text-center">Grade</th>

<th class="text-center">Save</th>

<th class="text-center">Edit</th>

<th class="text-center rounded-r-xl">Delete</th>

</tr>

</thead>

<tbody>

<?php while($s = mysqli_fetch_assoc($students)){ ?>

<tr class="hover:bg-blue-50 transition duration-200">

<form method="POST">

<!-- STUDENT -->

<td class="font-medium text-gray-700 whitespace-nowrap">

    <?= $s['fullname'] ?>

    <input type="hidden"
           name="student_id"
           value="<?= $s['student_id'] ?>">

</td>

<!-- TEST 1 -->

<td class="text-center">

<input type="number"
       name="test1"
       max="30"
       value="<?= $s['test1'] ?? 0 ?>">

</td>

<!-- TEST 2 -->

<td class="text-center">

<input type="number"
       name="test2"
       max="30"
       value="<?= $s['test2'] ?? 0 ?>">

</td>

<!-- TEST 3 -->

<td class="text-center">

<input type="number"
       name="test3"
       max="40"
       value="<?= $s['test3'] ?? 0 ?>">

</td>

<!-- EXAM -->

<td class="text-center">
    
    <input type="number"
    name="exam"
    max="100"
    value="<?= $s['exam'] ?? 0 ?>">
    
</td>

<!-- TEST TOTAL -->

<td class="text-center font-semibold text-blue-700">

<?= ($s['test1'] ?? 0) + ($s['test2'] ?? 0) + ($s['test3'] ?? 0) ?>

</td>

<!-- FINAL -->

<td class="text-center font-semibold text-green-700">

<?= $s['final_mark'] ?? 0 ?>%

</td>

<!-- GRADE -->

<td class="text-center">

<span class="grade">

<?= $s['grade'] ?? '-' ?>

</span>

</td>

<!-- SAVE -->

<td class="text-center">

<button type="submit"
        name="save"
        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs">

    Save

</button>

</td>

<!-- EDIT -->

<td class="text-center">

<button type="submit"
        name="save"
        class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-lg text-xs">

    Edit

</button>

</td>

<!-- DELETE -->

<td class="text-center">

<?php if($s['mark_id']){ ?>

<a href="enter_marks.php?class_id=<?= $class_id ?>&subject_id=<?= $subject_id ?>&term=<?= $term ?>&academic_year=<?= $year ?>&delete=<?= $s['mark_id'] ?>"
   class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs">

    Delete

</a>

<?php } ?>

</td>

</form>

</tr>

<?php } ?>

</tbody>

</div>

</div>

</div>

</body>
</html>