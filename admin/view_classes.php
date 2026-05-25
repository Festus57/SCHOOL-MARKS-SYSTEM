<?php
include 'layout.php';
include '../includes/connection.php';

/* =========================================
GET CLASS
========================================= */

$class_id = $_GET['class_id'] ?? '';
$year = $_GET['year'] ?? '';

if($class_id == '' || $year == ''){
    echo "<div class='p-6 text-red-600'>Invalid Class</div>";
    exit();
}

/* =========================================
CLASS DETAILS
========================================= */

$class_query = mysqli_query($conn,

"SELECT *
FROM classes
WHERE class_id='$class_id'
");

$class = mysqli_fetch_assoc($class_query);

/* =========================================
SEARCH
========================================= */

$search = $_GET['search'] ?? '';

/* =========================================
LOAD STUDENTS
========================================= */

$students = mysqli_query($conn,

"SELECT students.*,

classes.class_name,
levels.level_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

LEFT JOIN levels
ON students.level_id = levels.level_id

WHERE students.class_id='$class_id'
AND students.academic_year='$year'

AND (

students.fullname LIKE '%$search%'
OR students.gender LIKE '%$search%'
OR levels.level_name LIKE '%$search%'

)

ORDER BY students.fullname ASC
");

$total_students = mysqli_num_rows($students);

?>

<style>

*{
    font-size:13px;
}

/* PAGE */

.page-title{
    font-size:24px;
    font-weight:700;
    color:#1e3a8a;
}

.page-sub{
    color:#64748b;
    margin-top:4px;
}

/* TOP CARD */

.top-card{
    background:white;
    border-radius:26px;
    padding:24px;
    border:1px solid #e2e8f0;
    box-shadow:0 3px 10px rgba(0,0,0,0.03);
}

/* INFO BOX */

.info-box{
    background:#f8fafc;
    border-radius:18px;
    padding:18px;
    border:1px solid #e2e8f0;
}

/* INPUT */

.input{
    width:100%;
    padding:12px 15px;
    border-radius:15px;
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
    padding:12px 18px;
    border-radius:15px;
    transition:0.3s;
    font-size:12px;
    font-weight:500;
}

.main-btn:hover{
    background:#2563eb;
}

/* STUDENT CARD */

.student-card{
    background:white;
    border-radius:24px;
    padding:20px;
    border:1px solid #e2e8f0;
    transition:0.3s;
    box-shadow:0 2px 10px rgba(0,0,0,0.03);
}

.student-card:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 24px rgba(0,0,0,0.06);
}

/* PROFILE */

.profile{
    width:60px;
    height:60px;
    border-radius:50%;
    background:#dbeafe;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    font-weight:700;
    color:#1d4ed8;
}

/* BADGE */

.badge{
    padding:6px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
}

.male{
    background:#dbeafe;
    color:#1d4ed8;
}

.female{
    background:#fce7f3;
    color:#be185d;
}

/* ACTION BUTTON */

.action-btn{
    display:block;
    width:100%;
    text-align:center;
    padding:11px;
    border-radius:14px;
    color:white;
    transition:0.3s;
    font-size:12px;
    font-weight:500;
}

.view-btn{
    background:#2563eb;
}

.view-btn:hover{
    background:#1d4ed8;
}

.edit-btn{
    background:#ea580c;
}

.edit-btn:hover{
    background:#c2410c;
}

/* EMPTY */

.empty-box{
    background:white;
    border-radius:24px;
    padding:60px 20px;
    text-align:center;
    border:2px dashed #cbd5e1;
}

</style>

<div class="space-y-6">

    <!-- =====================================
    HEADER
    ===================================== -->

    <div class="top-card">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <!-- LEFT -->

            <div>

                <h1 class="page-title">

                    <?= $class['class_name'] ?>

                </h1>

                <p class="page-sub">

                    Student management dashboard for academic year
                    <?= $year ?>

                </p>

            </div>

            <!-- RIGHT -->

            <div class="grid grid-cols-2 gap-4">

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Academic Year
                    </p>

                    <h3 class="font-semibold text-blue-900">

                        <?= $year ?>

                    </h3>

                </div>

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Total Students
                    </p>

                    <h3 class="font-semibold text-green-700">

                        <?= $total_students ?>

                    </h3>

                </div>

            </div>

        </div>

    </div>

    <!-- =====================================
    SEARCH
    ===================================== -->

    <div class="top-card">

        <form method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <input type="hidden"
                   name="class_id"
                   value="<?= $class_id ?>">

            <input type="hidden"
                   name="year"
                   value="<?= $year ?>">

            <!-- SEARCH -->

            <input type="text"
                   name="search"
                   value="<?= $search ?>"
                   placeholder="Search student..."
                   class="input md:col-span-3">

            <!-- BUTTON -->

            <button type="submit"
                    class="main-btn">

                Search Student

            </button>

        </form>

    </div>

    <!-- =====================================
    STUDENTS GRID
    ===================================== -->

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <?php if(mysqli_num_rows($students) > 0){ ?>

        <?php while($row = mysqli_fetch_assoc($students)){ ?>

        <div class="student-card">

            <!-- TOP -->

            <div class="flex items-start justify-between mb-5">

                <!-- PROFILE -->

                <div class="flex items-center gap-4">

                    <div class="profile">

                        <?= strtoupper(substr($row['fullname'],0,1)) ?>

                    </div>

                    <div>

                        <h2 class="font-semibold text-[15px] text-gray-800">

                            <?= $row['fullname'] ?>

                        </h2>

                        <p class="text-gray-400 text-xs mt-1">

                            Student Profile

                        </p>

                    </div>

                </div>

                <!-- GENDER -->

                <div class="badge <?= strtolower($row['gender']) == 'male' ? 'male' : 'female' ?>">

                    <?= $row['gender'] ?>

                </div>

            </div>

            <!-- DETAILS -->

            <div class="space-y-3 mb-5">

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Class
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['class_name'] ?>

                    </h3>

                </div>

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Level
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['level_name'] ?>

                    </h3>

                </div>

                <div class="info-box">

                    <p class="text-gray-400 text-xs mb-1">
                        Academic Year
                    </p>

                    <h3 class="font-semibold text-gray-700">

                        <?= $row['academic_year'] ?>

                    </h3>

                </div>

            </div>

            <!-- ACTIONS -->

            <div class="grid grid-cols-2 gap-3">

                <a href="student_profile.php?id=<?= $row['student_id'] ?>"
                   class="action-btn view-btn">

                    View

                </a>

                <a href="students.php?edit_id=<?= $row['student_id'] ?>"
                   class="action-btn edit-btn">

                    Edit

                </a>

            </div>

        </div>

        <?php } ?>

        <?php } else { ?>

        <!-- EMPTY -->

        <div class="col-span-full">

            <div class="empty-box">

                <div class="text-6xl mb-4">
                    👨‍🎓
                </div>

                <h2 class="text-xl font-semibold text-gray-700">
                    No Students Found
                </h2>

                <p class="text-gray-500 mt-2">

                    No students available in this class for
                    <?= $year ?>

                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php include 'footer.php'; ?>