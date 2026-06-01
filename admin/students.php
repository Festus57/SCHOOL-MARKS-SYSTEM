<?php
include '../includes/connection.php';

// ── ADD ──────────────────────────────────────────────────────
if (isset($_POST['save'])) {
    $fullname      = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $gender        = $_POST['gender'];
    $class_id      = (int)$_POST['class_id'];
    $academic_year = mysqli_real_escape_string($conn, trim($_POST['academic_year']));

    $cr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT level_id FROM classes WHERE class_id='$class_id'"));
    $level_id = (int)($cr['level_id'] ?? 0);

    mysqli_query($conn,
        "INSERT INTO students (fullname, gender, class_id, level_id, academic_year)
         VALUES ('$fullname','$gender','$class_id','$level_id','$academic_year')");
    header("Location: students.php?msg=added"); exit();
}

// ── DELETE ───────────────────────────────────────────────────
if (isset($_POST['delete'])) {
    $id = (int)$_POST['student_id'];
    mysqli_query($conn, "DELETE FROM students WHERE student_id='$id'");
    header("Location: students.php?msg=deleted"); exit();
}

// ── LOAD EDIT ────────────────────────────────────────────────
$edit = null;
if (isset($_POST['edit'])) {
    $edit = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM students WHERE student_id='" . (int)$_POST['student_id'] . "'"));
}

// ── UPDATE ───────────────────────────────────────────────────
if (isset($_POST['update'])) {
    $id            = (int)$_POST['student_id'];
    $fullname      = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $gender        = $_POST['gender'];
    $class_id      = (int)$_POST['class_id'];
    $academic_year = mysqli_real_escape_string($conn, trim($_POST['academic_year']));

    $cr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT level_id FROM classes WHERE class_id='$class_id'"));
    $level_id = (int)($cr['level_id'] ?? 0);

    mysqli_query($conn,
        "UPDATE students SET fullname='$fullname', gender='$gender',
         class_id='$class_id', level_id='$level_id', academic_year='$academic_year'
         WHERE student_id='$id'");
    header("Location: students.php?msg=updated"); exit();
}

// ── SEARCH & LOAD ────────────────────────────────────────────
$search = mysqli_real_escape_string($conn, trim($_GET['search'] ?? ''));

// Students — LEFT JOIN so students with no class/level still show
$students = mysqli_query($conn,
    "SELECT s.*, c.class_name, l.level_name
     FROM students s
     LEFT JOIN classes c ON s.class_id = c.class_id
     LEFT JOIN levels  l ON s.level_id  = l.level_id
     WHERE s.fullname LIKE '%$search%'
        OR s.gender   LIKE '%$search%'
        OR c.class_name LIKE '%$search%'
        OR l.level_name LIKE '%$search%'
        OR s.academic_year LIKE '%$search%'
     ORDER BY s.student_id DESC");

$total = mysqli_num_rows($students);

// Classes — include ALL classes (even those without a level, from promotions)
$classes = mysqli_query($conn,
    "SELECT c.*, COALESCE(l.level_name,'—') as level_name
     FROM classes c
     LEFT JOIN levels l ON c.level_id = l.level_id
     ORDER BY c.class_name ASC");

include 'layout.php';
?>

<style>
.inp { width:100%; padding:11px 14px; border-radius:12px; background:#f8fafc;
       border:1px solid #e2e8f0; outline:none; font-size:13px; transition:.3s; }
.inp:focus { border-color:#2563eb; background:white; }
.stbl th { background:#1e3a8a; color:white; padding:13px 14px; text-align:left; font-size:12px; font-weight:600; }
.stbl td { padding:12px 14px; font-size:12px; border-bottom:1px solid #f1f5f9; }
.stbl tbody tr:hover { background:#f8faff; }
.badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
</style>

<!-- HEADER BANNER -->
<div class="bg-gradient-to-r from-blue-900 via-blue-700 to-indigo-700 rounded-3xl p-7 text-white mb-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 w-56 h-56 bg-white/10 rounded-full -mt-16 -mr-16"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black">👨‍🎓 Students Management</h1>
            <p class="text-blue-100 mt-1 text-sm">Manage students, classes, levels and academic years</p>
        </div>
        <div class="bg-white/20 backdrop-blur px-6 py-4 rounded-2xl text-center">
            <p class="text-blue-100 text-xs">Total Students</p>
            <p class="text-4xl font-black"><?= $total ?></p>
        </div>
    </div>
</div>

<?php
$msg = $_GET['msg'] ?? '';
$alerts = ['added'=>['green','Student added successfully.'],
           'updated'=>['blue','Student updated successfully.'],
           'deleted'=>['red','Student deleted.']];
if (isset($alerts[$msg])):
    [$color,$text] = $alerts[$msg];
?>
<div class="bg-<?= $color ?>-50 border border-<?= $color ?>-300 text-<?= $color ?>-800 p-4 rounded-2xl mb-5 flex items-center gap-3">
    <i class="fa fa-check-circle text-<?= $color ?>-500"></i> <?= $text ?>
</div>
<?php endif; ?>

<!-- SEARCH -->
<div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-5">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" placeholder="🔍 Search by name, class, level or year..."
               value="<?= htmlspecialchars($search) ?>" class="inp flex-1">
        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-xl font-semibold text-sm transition">
            Search
        </button>
        <?php if ($search): ?>
        <a href="students.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center">
            Clear
        </a>
        <?php endif; ?>
    </form>
</div>

<!-- ADD / EDIT FORM -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-5">
    <h2 class="text-lg font-bold text-blue-900 mb-4">
        <?= $edit ? '✏️ Edit Student' : '➕ Add New Student' ?>
    </h2>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php if ($edit): ?>
        <input type="hidden" name="student_id" value="<?= $edit['student_id'] ?>">
        <?php endif; ?>

        <!-- NAME -->
        <div class="lg:col-span-1">
            <label class="block text-xs font-semibold text-gray-600 mb-1">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="fullname" class="inp"
                   placeholder="Student full name"
                   value="<?= htmlspecialchars($edit['fullname'] ?? '') ?>" required>
        </div>

        <!-- GENDER -->
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Gender <span class="text-red-500">*</span></label>
            <select name="gender" class="inp" required>
                <option value="">-- Gender --</option>
                <option value="Male"   <?= ($edit['gender']??'')==='Male'  ?'selected':'' ?>>Male</option>
                <option value="Female" <?= ($edit['gender']??'')==='Female'?'selected':'' ?>>Female</option>
            </select>
        </div>

        <!-- CLASS — includes ALL classes including promoted ones -->
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Class <span class="text-red-500">*</span></label>
            <select name="class_id" class="inp" required>
                <option value="">-- Select Class --</option>
                <?php while ($c = mysqli_fetch_assoc($classes)): ?>
                <option value="<?= $c['class_id'] ?>"
                    <?= ($edit['class_id']??'')==$c['class_id']?'selected':'' ?>>
                    <?= htmlspecialchars($c['class_name']) ?>
                    <?php if ($c['level_name'] !== '—'): ?> — <?= htmlspecialchars($c['level_name']) ?><?php endif; ?>
                    <?php if (!empty($c['academic_year'])): ?> (<?= htmlspecialchars($c['academic_year']) ?>)<?php endif; ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- ACADEMIC YEAR -->
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Academic Year <span class="text-red-500">*</span></label>
            <input type="text" name="academic_year" class="inp"
                   placeholder="e.g. 2026-2027"
                   value="<?= htmlspecialchars($edit['academic_year'] ?? '') ?>" required>
        </div>

        <!-- BUTTON -->
        <div class="flex items-end">
            <?php if ($edit): ?>
            <div class="flex gap-2 w-full">
                <button type="submit" name="update"
                    class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-semibold text-sm transition">
                    <i class="fa fa-save mr-1"></i> Update
                </button>
                <a href="students.php"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-3 rounded-xl text-sm font-semibold transition flex items-center">
                    Cancel
                </a>
            </div>
            <?php else: ?>
            <button type="submit" name="save"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-xl font-semibold text-sm transition">
                <i class="fa fa-user-plus mr-1"></i> Add Student
            </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- STUDENTS TABLE -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-bold text-blue-900">📋 Students List</h2>
        <span class="text-sm text-gray-400"><?= $total ?> student<?= $total!=1?'s':'' ?> found</span>
    </div>
    <div class="overflow-x-auto">
        <table class="stbl w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Gender</th>
                    <th>Class</th>
                    <th>Level</th>
                    <th>Academic Year</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($total > 0):
                $i = 1;
                while ($row = mysqli_fetch_assoc($students)): ?>
            <tr>
                <td class="text-gray-400"><?= $i++ ?></td>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-700 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            <?= strtoupper(substr($row['fullname'],0,1)) ?>
                        </div>
                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($row['fullname']) ?></span>
                    </div>
                </td>
                <td>
                    <span class="badge <?= $row['gender']==='Male'?'bg-blue-100 text-blue-700':'bg-pink-100 text-pink-700' ?>">
                        <?= $row['gender'] ?>
                    </span>
                </td>
                <td class="font-medium text-gray-700"><?= htmlspecialchars($row['class_name'] ?? '—') ?></td>
                <td>
                    <span class="badge bg-green-100 text-green-700"><?= htmlspecialchars($row['level_name'] ?? '—') ?></span>
                </td>
                <td>
                    <span class="badge bg-purple-100 text-purple-700"><?= htmlspecialchars($row['academic_year'] ?? '—') ?></span>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <!-- EDIT -->
                        <form method="POST" class="inline">
                            <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                            <button type="submit" name="edit"
                                class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                <i class="fa fa-edit mr-1"></i>Edit
                            </button>
                        </form>
                        <!-- DELETE -->
                        <form method="POST" class="inline" onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($row['fullname'])) ?>?')">
                            <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                            <button type="submit" name="delete"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                <i class="fa fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr>
                <td colspan="7" class="text-center py-14 text-gray-400">
                    <div class="text-5xl mb-3">👨‍🎓</div>
                    <p class="font-semibold text-gray-500">No students found</p>
                    <?php if ($search): ?>
                    <p class="text-xs mt-1">No results for "<?= htmlspecialchars($search) ?>"</p>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
