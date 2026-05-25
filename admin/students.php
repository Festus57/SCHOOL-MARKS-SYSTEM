<?php
include '../includes/connection.php';

/* =========================
   ADD academic_year COLUMN
=========================

RUN THIS IN DATABASE FIRST

ALTER TABLE students
ADD academic_year VARCHAR(20);

========================= */


/* =========================
   ADD STUDENT
========================= */

if(isset($_POST['save'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $gender = $_POST['gender'];
    $class_id = $_POST['class_id'];
    $academic_year = $_POST['academic_year'];

    /* GET LEVEL FROM CLASS */

    $class_query = mysqli_query($conn,

    "SELECT * FROM classes
    WHERE class_id='$class_id'");

    $class_row = mysqli_fetch_assoc($class_query);

    $level_id = $class_row['level_id'];

    mysqli_query($conn,

    "INSERT INTO students(

    fullname,
    gender,
    class_id,
    level_id,
    academic_year

    )

    VALUES(

    '$fullname',
    '$gender',
    '$class_id',
    '$level_id',
    '$academic_year'

    )");

    header("Location: students.php");
    exit();
}

/* =========================
   DELETE STUDENT
========================= */

if(isset($_POST['delete'])){

    $delete_id = $_POST['student_id'];

    mysqli_query($conn,

    "DELETE FROM students
    WHERE student_id='$delete_id'");

    header("Location: students.php");
    exit();
}

/* =========================
   LOAD EDIT DATA
========================= */

$edit = null;

if(isset($_POST['edit'])){

    $edit_id = $_POST['student_id'];

    $edit_query = mysqli_query($conn,

    "SELECT * FROM students
    WHERE student_id='$edit_id'");

    $edit = mysqli_fetch_assoc($edit_query);
}

/* =========================
   UPDATE STUDENT
========================= */

if(isset($_POST['update'])){

    $student_id = $_POST['student_id'];

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $gender = $_POST['gender'];
    $class_id = $_POST['class_id'];
    $academic_year = $_POST['academic_year'];

    /* GET LEVEL */

    $class_query = mysqli_query($conn,

    "SELECT * FROM classes
    WHERE class_id='$class_id'");

    $class_row = mysqli_fetch_assoc($class_query);

    $level_id = $class_row['level_id'];

    mysqli_query($conn,

    "UPDATE students SET

    fullname='$fullname',
    gender='$gender',
    class_id='$class_id',
    level_id='$level_id',
    academic_year='$academic_year'

    WHERE student_id='$student_id'
    ");

    header("Location: students.php");
    exit();
}

/* =========================
   SEARCH
========================= */

$search = $_GET['search'] ?? '';

/* =========================
   LOAD STUDENTS
========================= */

$students = mysqli_query($conn,

"SELECT students.*,

classes.class_name,
classes.academic_year AS class_year,

levels.level_name

FROM students

JOIN classes
ON students.class_id = classes.class_id

JOIN levels
ON students.level_id = levels.level_id

WHERE students.fullname LIKE '%$search%'
OR students.gender LIKE '%$search%'
OR classes.class_name LIKE '%$search%'
OR levels.level_name LIKE '%$search%'
OR students.academic_year LIKE '%$search%'

ORDER BY students.student_id DESC
");

/* =========================
   FETCH CLASSES
========================= */

$classes = mysqli_query($conn,

"SELECT classes.*,
levels.level_name

FROM classes

JOIN levels
ON classes.level_id = levels.level_id

ORDER BY classes.academic_year DESC
");

/* IMPORTANT */

include 'layout.php';
?>

<style>

*{
    font-family:'Poppins',sans-serif;
    font-size:12px;
}

body{
    background:#f1f5f9;
}

/* =========================
PAGE CONTAINER
========================= */

.main-container{

}

/* =========================
HEADER
========================= */

.top-card{
    background:linear-gradient(135deg,#1e3a8a,#2563eb,#4f46e5);
    border-radius:28px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(37,99,235,0.15);
    position:relative;
    overflow:hidden;
}

.top-card::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    top:-60px;
    right:-60px;
}

.page-title{
    font-size:28px;
    font-weight:800;
    color:white;
}

.page-sub{
    color:#dbeafe;
    margin-top:6px;
    font-size:13px;
}

/* =========================
STAT CARD
========================= */

.stat-box{
    background:rgba(255,255,255,0.15);
    border:1px solid rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    border-radius:22px;
    padding:18px 24px;
    min-width:160px;
}

.stat-title{
    color:#dbeafe;
    font-size:12px;
}

.stat-number{
    color:white;
    font-size:30px;
    font-weight:800;
    margin-top:4px;
}

/* =========================
CARD
========================= */

.card-box{
    background:white;
    border-radius:28px;
    padding:24px;
    border:1px solid #e2e8f0;
    box-shadow:0 5px 20px rgba(15,23,42,0.04);
    margin-bottom:25px;
}

/* =========================
SECTION TITLE
========================= */

.section-title{
    font-size:20px;
    font-weight:800;
    color:#1e293b;
    margin-bottom:18px;
}

/* =========================
INPUT
========================= */

.input{
    width:100%;
    padding:14px 16px;
    border-radius:18px;
    border:1px solid #dbeafe;
    background:#f8fafc;
    font-size:12px;
    outline:none;
    transition:0.3s;
}

.input:focus{
    background:white;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.08);
}

/* =========================
BUTTON
========================= */

.btn{
    border:none;
    border-radius:18px;
    padding:14px 18px;
    color:white;
    font-size:12px;
    font-weight:600;
    transition:0.3s;
    cursor:pointer;
}

.btn-blue{
    background:#2563eb;
}

.btn-blue:hover{
    background:#1d4ed8;
}

.btn-orange{
    background:#f97316;
}

.btn-orange:hover{
    background:#ea580c;
}

.btn-red{
    background:#dc2626;
}

.btn-red:hover{
    background:#b91c1c;
}

/* =========================
TABLE
========================= */

.table-wrapper{
    overflow-x:auto;
}

.student-table{
    width:100%;
    min-width:1000px;
    border-collapse:collapse;
}

.student-table thead tr{
    background:#1e3a8a;
}

.student-table th{
    color:white;
    padding:16px;
    text-align:left;
    font-size:12px;
    font-weight:700;
}

.student-table td{
    padding:15px;
    border-bottom:1px solid #e2e8f0;
    color:#334155;
    font-size:12px;
}

.student-table tbody tr{
    transition:0.3s;
}

.student-table tbody tr:hover{
    background:#eff6ff;
}

/* =========================
BADGES
========================= */

.badge{
    padding:7px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    display:inline-block;
}

.badge-green{
    background:#dcfce7;
    color:#15803d;
}

.badge-purple{
    background:#ede9fe;
    color:#7c3aed;
}

/* =========================
ACTION BUTTONS
========================= */

.action-btn{
    padding:9px 14px;
    border-radius:12px;
    color:white;
    border:none;
    font-size:11px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.edit-btn{
    background:#f97316;
}

.edit-btn:hover{
    background:#ea580c;
}

.delete-btn{
    background:#dc2626;
}

.delete-btn:hover{
    background:#b91c1c;
}

/* =========================
EMPTY
========================= */

.empty-box{
    padding:60px 20px;
    text-align:center;
}

.empty-icon{
    font-size:60px;
    margin-bottom:15px;
}

.empty-title{
    font-size:20px;
    font-weight:700;
    color:#334155;
}

.empty-sub{
    color:#64748b;
    margin-top:8px;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:768px){

    .top-card{
        padding:20px;
    }

    .page-title{
        font-size:22px;
    }

    .card-box{
        padding:18px;
    }

    .section-title{
        font-size:18px;
    }

    .btn{
        width:100%;
    }

    .student-table th,
    .student-table td{
        padding:12px;
        font-size:11px;
    }
}

</style>

<div class="">

    <!-- HEADER -->

    <div class="bg-gradient-to-r from-blue-900 to-indigo-800 rounded-3xl p-8 text-white mb-8 shadow-xl">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>

                <h1 class="text-3xl md:text-4xl font-black">
                    Students Management
                </h1>

                <p class="text-blue-100 mt-2">
                    Manage students according to class, level and academic year
                </p>

            </div>

            <div class="bg-white/20 px-6 py-4 rounded-2xl backdrop-blur-lg">

                <h1 class="text-sm text-blue-100">
                    Total Students
                </h1>

                <h2 class="text-3xl font-bold">

                    <?= mysqli_num_rows($students) ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- SEARCH -->

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 mb-8">

        <form method="GET">

            <div class="flex flex-col md:flex-row gap-4">

                <input type="text"
                       name="search"
                       placeholder="Search student, class, level or year..."
                       value="<?= $search ?>"
                       class="flex-1 input">

                <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-8 rounded-2xl">

                    Search

                </button>

            </div>

        </form>

    </div>

    <!-- FORM -->

    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 mb-8">

        <div class="mb-6">

            <h1 class="text-2xl font-bold text-blue-900">

                <?= $edit ? 'Update Student' : 'Add Student' ?>

            </h1>

        </div>

        <form method="POST"
              class="grid grid-cols-1 md:grid-cols-5 gap-4">

            <?php if($edit){ ?>

            <input type="hidden"
                   name="student_id"
                   value="<?= $edit['student_id'] ?>">

            <?php } ?>

            <!-- NAME -->

            <input type="text"
                   name="fullname"
                   placeholder="Student Name"
                   class="input"
                   value="<?= $edit['fullname'] ?? '' ?>"
                   required>

            <!-- GENDER -->

            <select name="gender"
                    class="input"
                    required>

                <option value="">
                    Select Gender
                </option>

                <option value="Male"
                <?= (($edit['gender'] ?? '') == 'Male') ? 'selected' : '' ?>>

                    Male

                </option>

                <option value="Female"
                <?= (($edit['gender'] ?? '') == 'Female') ? 'selected' : '' ?>>

                    Female

                </option>

            </select>

            <!-- CLASS -->

            <select name="class_id"
                    class="input"
                    required>

                <option value="">
                    Select Class
                </option>

                <?php while($class = mysqli_fetch_assoc($classes)){ ?>

                <option value="<?= $class['class_id'] ?>"

                <?= (($edit['class_id'] ?? '') == $class['class_id']) ? 'selected' : '' ?>>

                    <?= $class['class_name'] ?>
                    -
                    <?= $class['level_name'] ?>
                    -
                    <?= $class['academic_year'] ?>

                </option>

                <?php } ?>

            </select>

            <!-- YEAR -->

            <input type="text"
                   name="academic_year"
                   placeholder="Academic Year"
                   value="<?= $edit['academic_year'] ?? '' ?>"
                   class="input"
                   required>

            <!-- BUTTON -->

            <?php if($edit){ ?>

            <button type="submit"
                    name="update"
                    class="btn bg-orange-500 hover:bg-orange-600">

                Update Student

            </button>

            <?php } else { ?>

            <button type="submit"
                    name="save"
                    class="btn bg-blue-700 hover:bg-blue-800">

                Add Student

            </button>

            <?php } ?>

        </form>

    </div>

    <!-- TABLE -->

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-auto">

            <table class="w-full min-w-[1000px]">

                <thead>

                    <tr class="bg-blue-900 text-white">

                        <th class="p-4 text-left text-white">
                            Student
                        </th>

                        <th class="p-4 text-left text-white">
                            Gender
                        </th>

                        <th class="p-4 text-left text-white">
                            Class
                        </th>

                        <th class="p-4 text-left text-white">
                            Level
                        </th>

                        <th class="p-4 text-left text-white">
                            Academic Year
                        </th>

                        <th class="p-4 text-center text-white">
                            Edit
                        </th>

                        <th class="p-4 text-center text-white">
                            Delete
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    if(mysqli_num_rows($students) > 0){

                    while($row = mysqli_fetch_assoc($students)){
                    ?>

                    <tr class="border-b hover:bg-blue-50 transition">

                        <!-- NAME -->

                        <td class="p-4 font-semibold text-gray-700">

                            <?= $row['fullname'] ?>

                        </td>

                        <!-- GENDER -->

                        <td class="p-4">

                            <?= $row['gender'] ?>

                        </td>

                        <!-- CLASS -->

                        <td class="p-4">

                            <?= $row['class_name'] ?>

                        </td>

                        <!-- LEVEL -->

                        <td class="p-4">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-xs font-semibold">

                                <?= $row['level_name'] ?>

                            </span>

                        </td>

                        <!-- YEAR -->

                        <td class="p-4">

                            <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-xs font-semibold">

                                <?= $row['academic_year'] ?>

                            </span>

                        </td>

                        <!-- EDIT -->

                        <td class="p-4 text-center">

                            <form method="POST">

                                <input type="hidden"
                                       name="student_id"
                                       value="<?= $row['student_id'] ?>">

                                <button type="submit"
                                        name="edit"
                                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-xs">

                                    Edit

                                </button>

                            </form>

                        </td>

                        <!-- DELETE -->

                        <td class="p-4 text-center">

                            <form method="POST"
                                  onsubmit="return confirm('Delete student?')">

                                <input type="hidden"
                                       name="student_id"
                                       value="<?= $row['student_id'] ?>">

                                <button type="submit"
                                        name="delete"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php
                    }
                    }else{
                    ?>

                    <tr>

                        <td colspan="7"
                            class="p-10 text-center text-gray-500">

                            No Students Found

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>