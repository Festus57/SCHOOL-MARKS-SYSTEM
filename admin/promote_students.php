
<?php
session_start();
include '../includes/connection.php';

$current_class = $_GET['class_id'] ?? '';
$current_year  = $_GET['year'] ?? '';

/* =========================================
PROMOTE SELECTED STUDENTS
========================================= */

if(isset($_POST['promote_students'])){

    $teacher_id = $_SESSION['teacher_id'];

    $selected_students = $_POST['student_ids'] ?? [];

    $new_class_name = mysqli_real_escape_string($conn,$_POST['new_class_name']);
    $new_level_name = mysqli_real_escape_string($conn,$_POST['new_level_name']);
    $new_year       = mysqli_real_escape_string($conn,$_POST['new_year']);

    if(count($selected_students) > 0){

        /* CREATE NEW CLASS */

        mysqli_query($conn,"
        INSERT INTO classes(class_name,academic_year)
        VALUES('$new_class_name','$new_year')
        ");

        $new_class_id = mysqli_insert_id($conn);

        /* CREATE NEW LEVEL */

        mysqli_query($conn,"
        INSERT INTO levels(level_name)
        VALUES('$new_level_name')
        ");

        $new_level_id = mysqli_insert_id($conn);

        foreach($selected_students as $student_id){

            $student_id = intval($student_id);

            /* UPDATE STUDENT */

            mysqli_query($conn,"
            UPDATE students SET

            class_id='$new_class_id',
            level_id='$new_level_id',
            academic_year='$new_year'

            WHERE student_id='$student_id'
            ");

            /* SAVE PROMOTION HISTORY */

            mysqli_query($conn,"
            INSERT INTO promotions(

            student_id,
            teacher_id,
            old_class_id,
            new_class_name,
            new_level_name,
            old_year,
            new_year

            )

            VALUES(

            '$student_id',
            '$teacher_id',
            '$current_class',
            '$new_class_name',
            '$new_level_name',
            '$current_year',
            '$new_year'

            )
            ");
        }

        $success = "Students promoted successfully";
    }
}

/* =========================================
LOAD CLASSES
========================================= */

$classes = mysqli_query($conn,"
SELECT * FROM classes
ORDER BY class_name ASC
");

/* =========================================
LOAD LEVELS
========================================= */

$levels = mysqli_query($conn,"
SELECT * FROM levels
ORDER BY level_name ASC
");

/* =========================================
LOAD STUDENTS
========================================= */

$student_query = null;

if($current_class != '' && $current_year != ''){

    $student_query = mysqli_query($conn,"

    SELECT * FROM students

    WHERE class_id='$current_class'
    AND academic_year='$current_year'

    ORDER BY fullname ASC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Promote Students</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Outfit',sans-serif;
    font-size:12px;
}

body{
    background:#f1f5f9;
}

.card{
    background:white;
    border-radius:25px;
    padding:22px;
    box-shadow:0 5px 20px rgba(0,0,0,0.04);
    border:1px solid #e2e8f0;
}

.input{
    width:100%;
    height:46px;
    border:1px solid #dbeafe;
    border-radius:15px;
    padding:0 14px;
    outline:none;
}

.input:focus{
    border-color:#2563eb;
}

.btn{
    height:46px;
    border-radius:15px;
    color:white;
    font-weight:600;
    transition:0.3s;
}

.btn:hover{
    opacity:0.9;
}

.table-box{
    overflow:auto;
}

table{
    width:100%;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
     background:#1e3a8a;
}

table th{
    color:white;
    padding:12px;
    font-size:11px;
}

table td{
    padding:11px;
    color: white;
    border-bottom:1px solid #e2e8f0;
    font-size:11px;
}

.grade{
    background:#dbeafe;
    color:#1d4ed8;
    padding:4px 10px;
    border-radius:999px;
}

.pass{
    background:#dcfce7;
    color:#166534;
    padding:4px 10px;
    border-radius:999px;
}

.fail{
    background:#fee2e2;
    color:#dc2626;
    padding:4px 10px;
    border-radius:999px;
}

</style>

</head>

<body>

          <!-- HEADER -->
<div class="w-full bg-blue-900  border-b border-blue-100 shadow-sm mb-4">

    <div class="  md:px-7 py-9 ">

        <div class="pt-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <!-- LEFT SIDE -->

            <div>

                <h1 class="text-2xl md:text-3xl font-semibold text-white">
                    <?= $_SESSION['fullname'] ?? 'Head Teacher' ?>Dashboard
                </h1>

                <p class="text-blue-200 mt-1 text-sm">
                    Welcome back,
                    <?= $_SESSION['fullname'] ?? 'Head Teacher' ?>
                </p>

            </div>

        </div>

    </div>

</div>

<div class="max-w-7xl mx-auto p-4 space-y-6">

    <!-- HEADER -->

    <div class="card">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h1 class="text-2xl font-black text-blue-900">
                    Student Promotion System
                </h1>

                <p class="text-gray-500 mt-2">
                    Promote selected students to a new class and academic year
                </p>

            </div>

            <a href="manage_classes.php"
               class="bg-blue-700 text-white px-5 py-3 rounded-2xl">

                Back Dashboard

            </a>

        </div>

    </div>

    <?php if(isset($success)){ ?>

    <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-2xl">

        <?= $success ?>

    </div>

    <?php } ?>

    <!-- FORM -->

    <form method="POST">

        <!-- CURRENT INFO -->

        <div class="card mb-6">

            <h2 class="text-lg font-bold text-blue-900 mb-5">
                Current Academic Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- CLASS -->

                <div>

                    <label class="block mb-2 font-semibold text-gray-600">
                        Current Class
                    </label>

                    <select class="input" disabled>

                        <?php
                        mysqli_data_seek($classes,0);

                        while($class = mysqli_fetch_assoc($classes)){ ?>

                        <option

                        <?= ($class['class_id'] == $current_class) ? 'selected' : '' ?>>

                            <?= $class['class_name'] ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- YEAR -->

                <div>

                    <label class="block mb-2 font-semibold text-gray-600">
                        Current Academic Year
                    </label>

                    <input type="text"
                           class="input"
                           value="<?= $current_year ?>"
                           readonly>

                </div>

            </div>

        </div>

        <!-- STUDENT TABLE -->

        <div class="card mb-6">

            <div class="flex items-center justify-between mb-5">

                <h2 class="text-lg font-bold text-blue-900">
                    Select Students To Promote
                </h2>

                <label class="flex items-center gap-2">

                    <input type="checkbox"
                           id="selectAll">

                    <span>Select All</span>

                </label>

            </div>

            <div class="table-box">

                <table>

                    <tr>

                        <th>Select</th>
                        <th>Student Name</th>
                        <th>Average</th>
                        <th>Grade</th>
                        <th>Decision</th>

                    </tr>

                    <?php
                    if($student_query){

                    while($student = mysqli_fetch_assoc($student_query)){

                        $student_id = $student['student_id'];

                        $avg_query = mysqli_query($conn,"

                        SELECT AVG(final_mark) as avg_marks

                        FROM marks

                        WHERE student_id='$student_id'
                        AND academic_year='$current_year'
                        ");

                        $avg_data = mysqli_fetch_assoc($avg_query);

                        $average = round($avg_data['avg_marks'] ?? 0,1);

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

                        $decision = ($average >= 50)
                        ? "PROMOTED"
                        : "FAILED";
                    ?>

                    <tr>

                        <td>

                            <?php if($average >= 50){ ?>

                            <input type="checkbox"
                                   name="student_ids[]"
                                   value="<?= $student_id ?>"
                                   class="student-checkbox">

                            <?php } ?>

                        </td>

                        <td>
                            <?= $student['fullname'] ?>
                        </td>

                        <td>
                            <?= $average ?>%
                        </td>

                        <td>

                            <span class="grade">
                                <?= $grade ?>
                            </span>

                        </td>

                        <td>

                            <?php if($average >= 50){ ?>

                            <span class="pass">
                                PROMOTED
                            </span>

                            <?php } else { ?>

                            <span class="fail">
                                FAILED
                            </span>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php }} ?>

                </table>

            </div>

        </div>

        <!-- NEW INFO -->

        <div class="card mb-6">

            <h2 class="text-lg font-bold text-blue-900 mb-5">
                New Promotion Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- NEW CLASS -->

                <div>

                    <label class="block mb-2 font-semibold text-gray-600">
                        New Class
                    </label>

                    <input type="text"
                           name="new_class_name"
                           class="input"
                           placeholder="Ex: S6 MPC"
                           required>

                </div>

<!-- NEW LEVEL -->

<div>

    <label class="block mb-2 font-semibold text-gray-600">
        New Level
    </label>

    <input type="text"
           name="new_level_name"
           id="new_level_name"
           class="input"
           placeholder="Ex: Advanced Level"
           required>

</div>
<!-- NEW YEAR -->

<div>

    <label class="block mb-2 font-semibold text-gray-600">
        New Academic Year
    </label>

    <input type="text"
           name="new_year"
           id="new_year"
           class="input"
           value="<?php echo (date('Y')+1).'-'.(date('Y')+2); ?>"
           required>

</div>

            </div>

        </div>

        <!-- BUTTON -->

        <button type="submit"
                name="promote_students"
                class="btn bg-blue-700 w-full">

            Promote Selected Students

        </button>

    </form>

</div>

<script>

let selectAll = document.getElementById('selectAll');

selectAll.addEventListener('change',function(){

    let checkboxes =
    document.querySelectorAll('.student-checkbox');

    checkboxes.forEach(function(box){

        box.checked = selectAll.checked;

    });

});

function generateLevel(){

    let year =
    document.getElementById('new_year').value;

    let firstYear =
    parseInt(year.split('-')[0]);

    let currentYear =
    new Date().getFullYear();

    let diff = firstYear - currentYear;

    let level = '';

    if(diff <= 0){

        level = '';

    }else if(diff == 1){

        level = '';

    }else if(diff == 2){

        level = '';

    }else{

        level = '';

    }

    document.getElementById('new_level_name').value = level;
}

generateLevel();

document.getElementById('new_year')
.addEventListener('keyup', generateLevel);

</script>

</body>
</html>