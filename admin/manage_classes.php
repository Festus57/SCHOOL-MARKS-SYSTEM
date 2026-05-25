<?php
include 'layout.php';
include '../includes/connection.php';

/* =========================================
CREATE TABLE COLUMN FIRST
=========================================

ALTER TABLE classes
ADD academic_year VARCHAR(30);

*/

/* =========================================
SELECT YEAR
========================================= */

$selected_year = $_GET['year'] ?? date('Y') . "-" . (date('Y') + 1);

/* =========================================
SEARCH
========================================= */

$search = $_GET['search'] ?? '';

/* =========================================
LOAD YEARS
========================================= */

$years = mysqli_query($conn,

"SELECT DISTINCT academic_year
FROM classes
ORDER BY academic_year DESC
");

/* =========================================
LOAD CLASSES
========================================= */

$classes = mysqli_query($conn,

"SELECT *

FROM classes

WHERE academic_year='$selected_year'

AND class_name LIKE '%$search%'

ORDER BY class_name ASC
");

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

/* FILTER CARD */

.filter-box{
    background:#c3daf8;
    border-radius:10px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.03);
    border:1px solid #e2e8f0;
}

/* INPUT */

.input{
    width:100%;
    padding:12px 14px;
    border-radius:14px;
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
    padding:11px 16px;
    border-radius:14px;
    transition:0.3s;
    text-align:center;
    display:block;
    font-size:12px;
    font-weight:500;
}

.main-btn:hover{
    background:#2563eb;
}

/* CLASS CARD */

.class-card{
    background:#cfd2d6;
    border-radius:24px;
    padding:20px;
    border:1px solid #e2e8f0;
    transition:0.3s;
    box-shadow:0 2px 10px rgba(0,0,0,0.03);
}

.class-card:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 24px rgba(0,0,0,0.06);
}

.class-name{
    font-size:18px;
    font-weight:700;
    color:#1e3a8a;
}

.year-badge{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
}

/* ACTION BUTTONS */

.action-btn{
    width:100%;
    padding:11px;
    border-radius:14px;
    color:white;
    text-align:center;
    display:block;
    transition:0.3s;
    font-size:12px;
    font-weight:500;
}

.open-btn{
    background:#2563eb;
}

.open-btn:hover{
    background:#1d4ed8;
}

.result-btn{
    background:#16a34a;
}

.result-btn:hover{
    background:#15803d;
}

.promote-btn{
    background:#7c3aed;
}

.promote-btn:hover{
    background:#6d28d9;
}

.student-btn{
    background:#ea580c;
}

.student-btn:hover{
    background:#c2410c;
}

/* EMPTY */

.empty-box{
    background:white;
    padding:60px 20px;
    border-radius:24px;
    text-align:center;
    border:2px dashed #cbd5e1;
}

</style>

<div class="space-y-6">

    <!-- =====================================
    HEADER
    ===================================== -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="page-title">
                School Classes
            </h1>

            <p class="page-sub">
                Manage classes according to academic years
            </p>

        </div>

    </div>

    <!-- =====================================
    FILTER
    ===================================== -->

    <div class="filter-box">

        <form method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- YEAR -->

            <select name="year"
                    class="input"
                    required>
                    <option>Select Academic_year</option>

                <?php while($year = mysqli_fetch_assoc($years)){ ?>

                <option value="<?= $year['academic_year'] ?>"

                <?= ($selected_year == $year['academic_year']) ? 'selected' : '' ?>>

                    <?= $year['academic_year'] ?>

                </option>

                <?php } ?>

            </select>

            <!-- SEARCH -->

            <input type="text"
                   name="search"
                   value="<?= $search ?>"
                   placeholder="Search class..."
                   class="input">

            <!-- BUTTON -->

            <button type="submit"
                    class="main-btn">

                Search Classes

            </button>

        </form>

    </div>

    <!-- =====================================
    CLASS GRID
    ===================================== -->

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        <?php if(mysqli_num_rows($classes) > 0){ ?>

        <?php while($row = mysqli_fetch_assoc($classes)){ ?>

        <div class="class-card">

            <!-- TOP -->

            <div class="flex items-start justify-between mb-5">

                <div>

                    <h2 class="class-name">

                        <?= $row['class_name'] ?>

                    </h2>

                    <p class="text-gray-400 mt-1">
                        Active Class
                    </p>

                </div>

                <div class="year-badge">

                    <?= $row['academic_year'] ?>

                </div>

            </div>

            <!-- DETAILS -->

            <div class="space-y-3 mb-6">

                <div class="bg-blue-50 rounded-2xl p-4">

                    <p class="text-gray-500 text-xs mb-1">
                        Academic Year
                    </p>

                    <h3 class="font-semibold text-blue-900">

                        <?= $row['academic_year'] ?>

                    </h3>

                </div>

            </div>

            <!-- ACTIONS -->

<div class="grid grid-cols-2 gap-3">

    <!-- OPEN CLASS -->

    <a href="view_classes.php?class_id=<?= $row['class_id'] ?>&year=<?= $row['academic_year'] ?>"
       class="action-btn open-btn">

        Open Class

    </a>

    <!-- GENERATE RESULT -->

 <a href="class_results.php?class_id=<?= $row['class_id'] ?>&year=<?= $row['academic_year'] ?>"
   class="action-btn result-btn">

    Results

</a>

    <!-- PROMOTE -->

    <a href="promote_students.php?class_id=<?= $row['class_id'] ?>&year=<?= $row['academic_year'] ?>"
       class="action-btn promote-btn">

        Promote

    </a>

    <!-- ADD STUDENT -->

    <a href="students.php?class_id=<?= $row['class_id'] ?>&year=<?= $row['academic_year'] ?>"
       class="action-btn student-btn">

        Students

    </a>

       <!-- GENERATE REPORT -->

    <a href="student_reports.php?class_id=<?= $row['class_id']; ?>&year=<?= $row['academic_year']; ?>"
       class="action-btn bg-orange-500 hover:bg-orange-600">

        Student Reports

    </a>

</div>
        </div>

        <?php } ?>

        <?php } else { ?>

        <!-- EMPTY -->

        <div class="col-span-full">

            <div class="empty-box">

                <div class="text-6xl mb-4">
                    📚
                </div>

                <h2 class="text-xl font-semibold text-gray-700">
                    No Classes Found
                </h2>

                <p class="text-gray-500 mt-2">
                    No classes were created for
                    <?= $selected_year ?>
                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php include 'footer.php'; ?>