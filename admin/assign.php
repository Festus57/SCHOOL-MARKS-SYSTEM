<?php
include '../includes/connection.php';

/* =========================
DELETE ASSIGNMENT
========================= */

if(isset($_POST['delete'])){

    $id = $_POST['assign_id'];

    mysqli_query($conn,

    "DELETE FROM teacher_subjects
    WHERE id='$id'");

    header("Location: assign.php");
    exit();
}

/* =========================
SAVE ASSIGNMENT
========================= */

if(isset($_POST['assign'])){

    $teacher = $_POST['teacher_id'];
    $subject = $_POST['subject_id'];
    $class = $_POST['class_id'];
    $level = $_POST['level_id'];
    $academic_year = $_POST['academic_year'];

    mysqli_query($conn,

    "INSERT INTO teacher_subjects(

    teacher_id,
    subject_id,
    class_id,
    level_id,
    academic_year

    )

    VALUES(

    '$teacher',
    '$subject',
    '$class',
    '$level',
    '$academic_year'

    )");

    header("Location: assign.php");
    exit();
}

/* =========================
LOAD EDIT
========================= */

$edit = null;

if(isset($_POST['edit'])){

    $id = $_POST['assign_id'];

    $query = mysqli_query($conn,

    "SELECT * FROM teacher_subjects
    WHERE id='$id'");

    $edit = mysqli_fetch_assoc($query);
}

/* =========================
UPDATE ASSIGNMENT
========================= */

if(isset($_POST['update'])){

    $assign_id = $_POST['assign_id'];

    $teacher = $_POST['teacher_id'];
    $subject = $_POST['subject_id'];
    $class = $_POST['class_id'];
    $level = $_POST['level_id'];
    $academic_year = $_POST['academic_year'];

    mysqli_query($conn,

    "UPDATE teacher_subjects SET

    teacher_id='$teacher',
    subject_id='$subject',
    class_id='$class',
    level_id='$level',
    academic_year='$academic_year'

    WHERE id='$assign_id'
    ");

    header("Location: assign.php");
    exit();
}

/* =========================
SEARCH
========================= */

$search = "";

if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

/* =========================
LOAD DROPDOWNS
========================= */

$teachers = mysqli_query($conn,
"SELECT * FROM teachers ORDER BY fullname ASC");

$subjects = mysqli_query($conn,
"SELECT * FROM subjects ORDER BY subject_name ASC");

$classes = mysqli_query($conn,
"SELECT * FROM classes ORDER BY class_name ASC");

$levels = mysqli_query($conn,
"SELECT * FROM levels ORDER BY level_name ASC");

/* =========================
LOAD ASSIGNMENTS
========================= */

$assignments = mysqli_query($conn,

"SELECT

teacher_subjects.*,

teachers.fullname,
subjects.subject_name,
classes.class_name,
levels.level_name

FROM teacher_subjects

JOIN teachers
ON teacher_subjects.teacher_id = teachers.teacher_id

JOIN subjects
ON teacher_subjects.subject_id = subjects.subject_id

JOIN classes
ON teacher_subjects.class_id = classes.class_id

JOIN levels
ON teacher_subjects.level_id = levels.level_id

WHERE teachers.fullname LIKE '%$search%'

ORDER BY teacher_subjects.id DESC
");

/* IMPORTANT */
include 'layout.php';
?>

<style>

.input{
    width:100%;
    padding:14px;
    border-radius:16px;
    border:1px solid #dbeafe;
    background:#f8fafc;
    outline:none;
    font-size:14px;
}

.input:focus{
    border-color:#2563eb;
    background:white;
}

</style>

<div class="card">

    <!-- HEADER -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">
                Teacher Assignment
            </h1>

            <p class="text-gray-500 text-sm mt-2">
                Assign teachers according to class, level and academic year
            </p>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET" class="mb-8">

        <div class="flex flex-col md:flex-row gap-4">

            <input type="text"
                   name="search"
                   value="<?= $search ?>"
                   placeholder="Search teacher..."
                   class="input">

            <button type="submit"
                    class="bg-blue-800 hover:bg-blue-900 text-white px-6 py-3 rounded-2xl text-sm">

                Search

            </button>

        </div>

    </form>

    <!-- FORM -->

    <form method="POST"
          class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-10">

        <?php if($edit){ ?>

        <input type="hidden"
               name="assign_id"
               value="<?= $edit['id'] ?>">

        <?php } ?>

        <!-- TEACHER -->

        <select name="teacher_id"
                class="input"
                required>

            <option value="">
                Select Teacher
            </option>

            <?php while($t = mysqli_fetch_assoc($teachers)){ ?>

            <option value="<?= $t['teacher_id'] ?>"

            <?= (($edit['teacher_id'] ?? '') == $t['teacher_id']) ? 'selected' : '' ?>>

                <?= $t['fullname'] ?>

            </option>

            <?php } ?>

        </select>

        <!-- SUBJECT -->

        <select name="subject_id"
                class="input"
                required>

            <option value="">
                Select Subject
            </option>

            <?php while($s = mysqli_fetch_assoc($subjects)){ ?>

            <option value="<?= $s['subject_id'] ?>"

            <?= (($edit['subject_id'] ?? '') == $s['subject_id']) ? 'selected' : '' ?>>

                <?= $s['subject_name'] ?>

            </option>

            <?php } ?>

        </select>

        <!-- CLASS -->

        <select name="class_id"
                class="input"
                required>

            <option value="">
                Select Class
            </option>

            <?php while($c = mysqli_fetch_assoc($classes)){ ?>

            <option value="<?= $c['class_id'] ?>"

            <?= (($edit['class_id'] ?? '') == $c['class_id']) ? 'selected' : '' ?>>

                <?= $c['class_name'] ?>

            </option>

            <?php } ?>

        </select>

        <!-- LEVEL -->

        <select name="level_id"
                class="input"
                required>

            <option value="">
                Select Level
            </option>

            <?php while($l = mysqli_fetch_assoc($levels)){ ?>

            <option value="<?= $l['level_id'] ?>"

            <?= (($edit['level_id'] ?? '') == $l['level_id']) ? 'selected' : '' ?>>

                <?= $l['level_name'] ?>

            </option>

            <?php } ?>

        </select>

        <!-- YEAR -->

        <input type="text"
               name="academic_year"
               value="<?= $edit['academic_year'] ?? date('Y') ?>"
               placeholder="Academic Year"
               class="input"
               required>

        <!-- BUTTON -->

        <?php if($edit){ ?>

        <button type="submit"
                name="update"
                class="bg-orange-500 hover:bg-orange-600 text-white rounded-2xl">

            Update

        </button>

        <?php } else { ?>

        <button type="submit"
                name="assign"
                class="bg-blue-800 hover:bg-blue-900 text-white rounded-2xl">

            Assign

        </button>

        <?php } ?>

    </form>

    <!-- TABLE -->

    <div class="overflow-auto rounded-3xl border border-gray-100">

        <table class="w-full">

            <thead>

                <tr class="bg-blue-50 text-blue-900">

                    <th class="p-4 text-left">Teacher</th>
                    <th class="p-4 text-left">Subject</th>
                    <th class="p-4 text-left">Class</th>
                    <th class="p-4 text-left">Level</th>
                    <th class="p-4 text-left">Year</th>
                    <th class="p-4 text-center">Edit</th>
                    <th class="p-4 text-center">Delete</th>

                </tr>

            </thead>

            <tbody>

            <?php if(mysqli_num_rows($assignments) > 0){ ?>

            <?php while($row = mysqli_fetch_assoc($assignments)){ ?>

            <tr class="border-b hover:bg-gray-50">

                <td class="p-4">
                    <?= $row['fullname'] ?>
                </td>

                <td class="p-4">
                    <?= $row['subject_name'] ?>
                </td>

                <td class="p-4">
                    <?= $row['class_name'] ?>
                </td>

                <td class="p-4">
                    <?= $row['level_name'] ?>
                </td>

                <td class="p-4">
                    <?= $row['academic_year'] ?>
                </td>

                <!-- EDIT -->

                <td class="p-4 text-center">

                    <form method="POST">

                        <input type="hidden"
                               name="assign_id"
                               value="<?= $row['id'] ?>">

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
                          onsubmit="return confirm('Delete Assignment?')">

                        <input type="hidden"
                               name="assign_id"
                               value="<?= $row['id'] ?>">

                        <button type="submit"
                                name="delete"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            <?php } ?>

            <?php } else { ?>

            <tr>

                <td colspan="7"
                    class="text-center p-10 text-gray-500">

                    No Assignment Found

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>