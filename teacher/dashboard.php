<?php
session_start();
include '../includes/connection.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

/* =========================================
SELECTED YEAR
========================================= */

$selected_year = "";

if(isset($_GET['academic_year'])){

    $selected_year = mysqli_real_escape_string(
        $conn,
        $_GET['academic_year']
    );
}

/* =========================================
LOAD YEARS
========================================= */

$years = mysqli_query($conn,

"SELECT DISTINCT academic_year

FROM teacher_subjects

WHERE teacher_id='$teacher_id'

ORDER BY academic_year DESC
");

/* =========================================
DEFAULT YEAR
========================================= */

if($selected_year == ''){

    $first_year = mysqli_fetch_assoc($years);

    if($first_year){

        $selected_year = $first_year['academic_year'];
    }
}

/* =========================================
RELOAD YEARS AGAIN
========================================= */

$years = mysqli_query($conn,

"SELECT DISTINCT academic_year

FROM teacher_subjects

WHERE teacher_id='$teacher_id'

ORDER BY academic_year DESC
");

/* =========================================
LOAD ONLY ASSIGNMENTS OF SELECTED YEAR
========================================= */

$assignments = mysqli_query($conn,

"SELECT

teacher_subjects.*,

subjects.subject_name,
classes.class_name,
levels.level_name

FROM teacher_subjects

INNER JOIN subjects
ON teacher_subjects.subject_id = subjects.subject_id

INNER JOIN classes
ON teacher_subjects.class_id = classes.class_id

INNER JOIN levels
ON teacher_subjects.level_id = levels.level_id

WHERE teacher_subjects.teacher_id='$teacher_id'

AND teacher_subjects.academic_year='$selected_year'

ORDER BY classes.class_name ASC
");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
    font-size:13px;
}

body{
    background:#f1f5f9;
}

/* HEADER */

.top-header{
    background:linear-gradient(135deg,#1e3a8a,#2563eb);
    padding: 20px;
    margin-bottom: 20px;
}

/* TITLE */

.page-title{
    font-size:28px;
    font-weight:700;
    color:white;
}

.page-sub{
    color:#dbeafe;
    margin-top:6px;
}

/* FILTER */

.filter-card{
    background:#d7d9dc;
    border-radius:24px;
    padding:20px;
    border:1px solid #e2e8f0;
    box-shadow:0 3px 10px rgba(0,0,0,0.03);
}

/* INPUT */

.input{
    width:100%;
    padding:13px 15px;
    border-radius:16px;
    border:1px solid #dbeafe;
    background:#f8fafc;
    outline:none;
    transition:0.3s;
}

.input:focus{
    background:white;
    border-color:#2563eb;
}

/* BUTTON */

.main-btn{
    background:#1e3a8a;
    color:white;
    padding:13px 18px;
    border-radius:16px;
    transition:0.3s;
    font-weight:500;
}

.main-btn:hover{
    background:#2563eb;
}

/* CARD */

.subject-card{
    background:white;
    border-radius:26px;
    padding:22px;
    border:1px solid #e2e8f0;
    transition:0.3s;
    box-shadow:0 3px 10px rgba(0,0,0,0.03);
}

.subject-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 24px rgba(0,0,0,0.06);
}

/* BADGE */

.badge{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
}

/* INFO BOX */

.info-box{
    background:#f8fafc;
    border-radius:16px;
    padding:15px;
    border:1px solid #e2e8f0;
}

/* ACTION BUTTON */

.action-btn{
    width:100%;
    display:block;
    text-align:center;
    padding:12px;
    border-radius:15px;
    color:white;
    transition:0.3s;
    font-size:12px;
    font-weight:500;
}

.enter-btn{
    background:#16a34a;
}

.enter-btn:hover{
    background:#15803d;
}

/* EMPTY */

.empty-box{
    background:white;
    border-radius:26px;
    padding:70px 20px;
    border:2px dashed #cbd5e1;
    text-align:center;
}

</style>

</head>

<body>

<!-- =====================================
HEADER
===================================== -->

<div class="top-header">

    <div class="">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <!-- LEFT -->

            <div>

                <h1 class="page-title">
                    Teacher Dashboard
                </h1>

                <p class="page-sub">

                    Welcome back,
                    <?= $_SESSION['teacher_name']; ?>

                </p>

            </div>

            <!-- RIGHT -->

            <div class="flex gap-3">

                <a href="../logout.php"
                   onclick="return confirm('Logout now?')"
                   class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl transition">

                    Logout

                </a>

            </div>

        </div>

    </div>

</div>

<!-- =====================================
CONTENT
===================================== -->

<div class=" mx-auto p-5 space-y-6 -mt-8">

    <!-- =====================================
    YEAR FILTER
    ===================================== -->

    <div class="filter-card">

       <form method="GET"
      class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <!-- YEAR -->

    <select name="academic_year"
            class="input"
            required>

        <option value="">
            Select Academic Year
        </option>

        <?php while($year = mysqli_fetch_assoc($years)){ ?>

        <option value="<?= $year['academic_year']; ?>"

        <?= ($selected_year == $year['academic_year']) ? 'selected' : '' ?>>

            <?= $year['academic_year']; ?>

        </option>

        <?php } ?>

    </select>

    <!-- BUTTON -->

    <button type="submit"
            class="main-btn">

        Open Subjects

    </button>

</form>

    <!-- =====================================
    CARDS
    ===================================== -->

    <div class="grid grid-cols-1 md:grid-cols-2 mt-5 xl:grid-cols-3 gap-6">

        <?php if(mysqli_num_rows($assignments) > 0){ ?>

        <?php while($row = mysqli_fetch_assoc($assignments)){ ?>

        <div class="subject-card">

            <!-- TOP -->

            <div class="flex items-start justify-between mb-5">

                <div>

                    <h2 class="text-[18px] font-bold text-blue-900">

                        <?= $row['subject_name']; ?>

                    </h2>

                    <p class="text-gray-400 mt-1">

                        Assigned Subject

                    </p>

                </div>

                <div class="badge">

                    Active

                </div>

            </div>

            <!-- DETAILS -->

            <div class="space-y-3 mb-5">

                <!-- CLASS -->

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Class
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['class_name']; ?>

                    </h3>

                </div>

                <!-- LEVEL -->

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Level
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['level_name']; ?>

                    </h3>

                </div>

                <!-- YEAR -->

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Academic Year
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['academic_year']; ?>

                    </h3>

                </div>

            </div>

            <!-- FORM -->

            <form method="GET"
                  action="enter_marks.php"
                  class="space-y-3">

                <input type="hidden"
                       name="class_id"
                       value="<?= $row['class_id']; ?>">

                <input type="hidden"
                       name="subject_id"
                       value="<?= $row['subject_id']; ?>">

                <input type="hidden"
                       name="academic_year"
                       value="<?= $row['academic_year']; ?>">

                <!-- TERM -->

                <select name="term"
                        class="input"
                        required>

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

                <!-- BUTTON -->

                <!-- BUTTONS -->

<div class="grid grid-cols-2 gap-3">

    <!-- ENTER MARKS -->

    <button type="submit"
            class="action-btn enter-btn">

        Enter Marks

    </button>

    <!-- GENERATE RESULT -->

    <a href="class_results.php?class_id=<?= $row['class_id']; ?>&year=<?= $row['academic_year']; ?>"
       class="action-btn bg-blue-600 hover:bg-blue-700">

        Generate Result

    </a>

    <!-- PROMOTE STUDENTS -->

    <a href="promote_students.php?class_id=<?= $row['class_id']; ?>&year=<?= $row['academic_year']; ?>"
       class="action-btn bg-purple-600 hover:bg-purple-700">

        Promote Students

    </a>

    <!-- GENERATE REPORT -->

    <a href="student_reports.php?class_id=<?= $row['class_id']; ?>&year=<?= $row['academic_year']; ?>"
       class="action-btn bg-orange-500 hover:bg-orange-600">

        Student Reports

    </a>

</div>

            </form>

        </div>

        <?php } ?>

        <?php } else { ?>

        <!-- EMPTY -->

        <div class="col-span-full">

            <div class="empty-box">

                <div class="text-6xl mb-4">
                    📘
                </div>

                <h2 class="text-xl font-semibold text-gray-700">

                    No Assigned Classes

                </h2>

                <p class="text-gray-500 mt-2">

                    No classes assigned for
                    <?= $selected_year ?>

                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>