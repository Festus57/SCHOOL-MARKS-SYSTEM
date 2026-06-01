<?php
session_start();
include '../includes/connection.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$teacher_id   = $_SESSION['teacher_id'];
$current_class = mysqli_real_escape_string($conn, $_GET['class_id'] ?? '');
$current_year  = mysqli_real_escape_string($conn, $_GET['year']     ?? '');

// ── Grade helper ─────────────────────────────────────────────
function calcGrade($avg) {
    if ($avg >= 80) return 'A';
    if ($avg >= 70) return 'B';
    if ($avg >= 60) return 'C';
    if ($avg >= 50) return 'D';
    return 'F';
}

// ── Load existing classes & levels for dropdowns ─────────────
$all_classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name ASC");
$all_levels  = mysqli_query($conn, "SELECT * FROM levels  ORDER BY level_name ASC");

// ── Current class info ───────────────────────────────────────
$class_info = null;
if ($current_class) {
    $class_info = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT c.*, l.level_name FROM classes c
         LEFT JOIN levels l ON c.level_id = l.level_id
         WHERE c.class_id = '$current_class' LIMIT 1"));
}

// ── PROCESS PROMOTION ────────────────────────────────────────
$success = $error = '';
$promoted_count = 0;

if (isset($_POST['promote_students'])) {
    $selected = $_POST['student_ids'] ?? [];
    $new_class_id = (int)$_POST['new_class_id'];
    $new_level_id = (int)$_POST['new_level_id'];
    $new_year     = mysqli_real_escape_string($conn, trim($_POST['new_year']));

    if (empty($selected)) {
        $error = "Please select at least one student to promote.";
    } elseif (!$new_class_id || !$new_level_id || !$new_year) {
        $error = "Please fill in all promotion fields (class, level, year).";
    } else {
        // Get new class name for history
        $nc = mysqli_fetch_assoc(mysqli_query($conn, "SELECT class_name FROM classes WHERE class_id=$new_class_id"));
        $nl = mysqli_fetch_assoc(mysqli_query($conn, "SELECT level_name FROM levels  WHERE level_id=$new_level_id"));
        $new_class_name = mysqli_real_escape_string($conn, $nc['class_name'] ?? '');
        $new_level_name = mysqli_real_escape_string($conn, $nl['level_name'] ?? '');

        foreach ($selected as $sid) {
            $sid = (int)$sid;

            // Get student's current level and average for history
            $st = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT level_id FROM students WHERE student_id='$sid' LIMIT 1"));
            $old_level_id = (int)($st['level_id'] ?? 0);

            $ar = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT ROUND(AVG(final_mark),1) as avg FROM marks
                 WHERE student_id='$sid' AND academic_year='$current_year'"));
            $avg_marks = (float)($ar['avg'] ?? 0);
            $grade_val = calcGrade($avg_marks);
            $decision  = $avg_marks >= 50 ? 'PROMOTED' : 'FAILED';
            $grade_esc = mysqli_real_escape_string($conn, $grade_val);
            $decision_esc = mysqli_real_escape_string($conn, $decision);

            // Update student record
            mysqli_query($conn,
                "UPDATE students SET
                 class_id='$new_class_id',
                 level_id='$new_level_id',
                 academic_year='$new_year'
                 WHERE student_id='$sid'");

            // Save promotion history with all correct columns
            mysqli_query($conn,
                "INSERT INTO promotions
                 (student_id, teacher_id, old_class_id, new_class_id,
                  old_level_id, new_level_id,
                  new_class_name, new_level_name,
                  old_year, new_year,
                  average_marks, grade, decision)
                 VALUES
                 ('$sid','$teacher_id','$current_class','$new_class_id',
                  '$old_level_id','$new_level_id',
                  '$new_class_name','$new_level_name',
                  '$current_year','$new_year',
                  '$avg_marks','$grade_esc','$decision_esc')");
            $promoted_count++;
        }
        $success = "$promoted_count student(s) successfully promoted to <strong>$new_class_name</strong> — $new_year.";
    }
}

// ── Load students of current class ───────────────────────────
$students = [];
$pass_count = $fail_count = 0;

if ($current_class) {
    $sq = mysqli_query($conn,
        "SELECT * FROM students
         WHERE class_id='$current_class'
         ORDER BY fullname ASC");
    while ($s = mysqli_fetch_assoc($sq)) {
        $sid = $s['student_id'];
        // Try matching marks by any year format
        $ar = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT ROUND(AVG(final_mark),1) as avg FROM marks
             WHERE student_id='$sid'"));
        $avg = (float)($ar['avg'] ?? 0);
        $s['average'] = $avg;
        $s['grade']   = calcGrade($avg);
        $s['pass']    = $avg >= 50;
        if ($s['pass']) $pass_count++; else $fail_count++;
        $students[] = $s;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Promote Students</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { font-family: 'Outfit', sans-serif; }
body { background: #f1f5f9; font-size: 13px; }
.card { background: white; border-radius: 20px; padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
.inp { width:100%; padding:11px 14px; border-radius:12px; background:#f8fafc;
       border:1px solid #e2e8f0; outline:none; transition:.3s; font-size:13px; }
.inp:focus { border-color:#2563eb; background:white; }
table { width:100%; border-collapse:collapse; }
thead th { background:#1e3a8a; color:white; padding:11px 12px;
           text-align:left; font-size:12px; font-weight:600; }
tbody tr { background:white; border-bottom:1px solid #f1f5f9; transition:.15s; }
tbody tr:hover { background:#f8faff; }
tbody td { padding:10px 12px; font-size:12px; }
.badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.badge-pass { background:#dcfce7; color:#16a34a; }
.badge-fail { background:#fee2e2; color:#dc2626; }
.badge-a { background:#dbeafe; color:#1d4ed8; }
.badge-b { background:#e0f2fe; color:#0369a1; }
.badge-c { background:#fef9c3; color:#854d0e; }
.badge-d { background:#ffedd5; color:#c2410c; }
.badge-f { background:#fee2e2; color:#dc2626; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="bg-gradient-to-r from-blue-900 to-indigo-800 px-6 py-5 text-white shadow-lg mb-6">
  <div class="max-w-6xl mx-auto flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-black">🎓 Student Promotion</h1>
      <p class="text-blue-200 text-sm mt-1">
        <?= htmlspecialchars($class_info['class_name'] ?? 'Select a class') ?>
        <?= $current_year ? "— $current_year" : '' ?>
      </p>
    </div>
    <a href="dashboard.php" class="bg-white/20 hover:bg-white/30 px-5 py-2 rounded-xl text-sm font-semibold transition">
      ← Dashboard
    </a>
  </div>
</div>

<div class="max-w-6xl mx-auto px-4 pb-10 space-y-5">

<!-- ALERTS -->
<?php if ($success): ?>
<div class="bg-green-50 border border-green-300 text-green-800 p-4 rounded-2xl flex items-center gap-3">
  <i class="fa fa-check-circle text-green-500 text-xl"></i>
  <span><?= $success ?></span>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-2xl flex items-center gap-3">
  <i class="fa fa-exclamation-circle text-red-500 text-xl"></i>
  <span><?= $error ?></span>
</div>
<?php endif; ?>

<!-- CURRENT CLASS INFO -->
<?php if ($class_info): ?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
  <div class="card text-center">
    <p class="text-xs text-gray-400 mb-1">Current Class</p>
    <p class="font-bold text-blue-900 text-base"><?= htmlspecialchars($class_info['class_name']) ?></p>
  </div>
  <div class="card text-center">
    <p class="text-xs text-gray-400 mb-1">Level</p>
    <p class="font-bold text-purple-800 text-base"><?= htmlspecialchars($class_info['level_name'] ?? '—') ?></p>
  </div>
  <div class="card text-center">
    <p class="text-xs text-gray-400 mb-1">Academic Year</p>
    <p class="font-bold text-green-700 text-base"><?= htmlspecialchars($current_year) ?></p>
  </div>
  <div class="card text-center">
    <p class="text-xs text-gray-400 mb-1">Total Students</p>
    <p class="font-bold text-gray-800 text-base"><?= count($students) ?>
      <span class="text-xs font-normal text-gray-400">(<?= $pass_count ?> pass / <?= $fail_count ?> fail)</span>
    </p>
  </div>
</div>
<?php endif; ?>

<!-- MAIN FORM -->
<form method="POST" id="promoteForm">

  <!-- STUDENT TABLE -->
  <div class="card">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-lg font-bold text-blue-900">Select Students to Promote</h2>
        <p class="text-xs text-gray-400 mt-1">Only students with average ≥ 50% can be promoted</p>
      </div>
      <label class="flex items-center gap-2 cursor-pointer select-none bg-blue-50 px-4 py-2 rounded-xl border border-blue-200">
        <input type="checkbox" id="selectAll" class="w-4 h-4 accent-blue-700">
        <span class="text-sm font-semibold text-blue-700">Select All Passing</span>
      </label>
    </div>

    <?php if (count($students) > 0): ?>
    <div class="overflow-x-auto rounded-xl">
      <table>
        <thead>
          <tr>
            <th style="width:40px">✓</th>
            <th>#</th>
            <th>Student Name</th>
            <th>Gender</th>
            <th>Average</th>
            <th>Grade</th>
            <th>Decision</th>
          </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach ($students as $s):
            $gc = strtolower($s['grade']);
        ?>
        <tr class="<?= !$s['pass'] ? 'opacity-60' : '' ?>">
          <td>
            <?php if ($s['pass']): ?>
            <input type="checkbox" name="student_ids[]"
                   value="<?= $s['student_id'] ?>"
                   class="student-cb w-4 h-4 accent-blue-700">
            <?php else: ?>
            <span class="text-gray-300 text-lg">—</span>
            <?php endif; ?>
          </td>
          <td class="text-gray-400"><?= $i++ ?></td>
          <td class="font-semibold text-gray-800">
            <div class="flex items-center gap-2">
              <div class="w-7 h-7 rounded-full bg-blue-700 text-white flex items-center justify-center text-xs font-bold">
                <?= strtoupper(substr($s['fullname'], 0, 1)) ?>
              </div>
              <?= htmlspecialchars($s['fullname']) ?>
            </div>
          </td>
          <td class="text-gray-500"><?= htmlspecialchars($s['gender'] ?? '—') ?></td>
          <td class="font-bold <?= $s['pass'] ? 'text-green-700' : 'text-red-600' ?>">
            <?= $s['average'] ?>%
          </td>
          <td><span class="badge badge-<?= $gc ?>"><?= $s['grade'] ?></span></td>
          <td>
            <?php if ($s['pass']): ?>
            <span class="badge badge-pass"><i class="fa fa-arrow-up mr-1"></i>PROMOTE</span>
            <?php else: ?>
            <span class="badge badge-fail"><i class="fa fa-times mr-1"></i>FAILED</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="text-center py-12 text-gray-400">
      <div class="text-5xl mb-3">👥</div>
      <p class="font-semibold">No students found for this class and year.</p>
      <p class="text-xs mt-1">Make sure the class and year are correct.</p>
    </div>
    <?php endif; ?>
  </div>

  <!-- PROMOTION DESTINATION -->
  <div class="card">
    <h2 class="text-lg font-bold text-blue-900 mb-4">
      <i class="fa fa-arrow-circle-right mr-2 text-purple-600"></i>Promote To
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-2">New Class <span class="text-red-500">*</span></label>
        <select name="new_class_id" class="inp" required>
          <option value="">-- Select New Class --</option>
          <?php mysqli_data_seek($all_classes, 0); while ($c = mysqli_fetch_assoc($all_classes)): ?>
          <option value="<?= $c['class_id'] ?>"><?= htmlspecialchars($c['class_name']) ?></option>
          <?php endwhile; ?>
        </select>
        <p class="text-xs text-gray-400 mt-1">Or <a href="../admin/classes.php" target="_blank" class="text-blue-600 underline">create a new class</a> first</p>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-2">New Level <span class="text-red-500">*</span></label>
        <select name="new_level_id" class="inp" required>
          <option value="">-- Select New Level --</option>
          <?php mysqli_data_seek($all_levels, 0); while ($l = mysqli_fetch_assoc($all_levels)): ?>
          <option value="<?= $l['level_id'] ?>"><?= htmlspecialchars($l['level_name']) ?></option>
          <?php endwhile; ?>
        </select>
        <p class="text-xs text-gray-400 mt-1">Or <a href="../admin/levels.php" target="_blank" class="text-blue-600 underline">create a new level</a> first</p>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-2">New Academic Year <span class="text-red-500">*</span></label>
        <input type="text" name="new_year" class="inp"
               value="<?= date('Y') + 1 ?>/<?= date('Y') + 2 ?>"
               placeholder="e.g. 2026/2027" required>
        <p class="text-xs text-gray-400 mt-1">Format: YYYY/YYYY</p>
      </div>

    </div>
  </div>

  <!-- SUBMIT -->
  <button type="submit" name="promote_students" id="promoteBtn"
    class="w-full bg-gradient-to-r from-blue-800 to-indigo-700 hover:from-blue-900 hover:to-indigo-800
           text-white py-4 rounded-2xl font-bold text-base transition shadow-lg">
    <i class="fa fa-graduation-cap mr-2"></i>
    Promote Selected Students
  </button>

</form>

<!-- PROMOTION HISTORY (last 10) -->
<?php
$history = mysqli_query($conn,
    "SELECT p.*, s.fullname, c.class_name as old_class
     FROM promotions p
     LEFT JOIN students s ON p.student_id = s.student_id
     LEFT JOIN classes  c ON p.old_class_id = c.class_id
     WHERE p.teacher_id = '$teacher_id'
     ORDER BY p.promotion_id DESC LIMIT 10");
if (mysqli_num_rows($history) > 0):
?>
<div class="card">
  <h2 class="text-lg font-bold text-blue-900 mb-4"><i class="fa fa-history mr-2 text-gray-400"></i>Recent Promotions</h2>
  <div class="overflow-x-auto rounded-xl">
    <table>
      <thead>
        <tr><th>#</th><th>Student</th><th>From Class</th><th>To Class</th><th>To Level</th><th>From Year</th><th>To Year</th><th>Avg</th><th>Grade</th><th>Date</th></tr>
      </thead>
      <tbody>
      <?php $i=1; while ($h = mysqli_fetch_assoc($history)): ?>
      <tr>
        <td class="text-gray-400"><?= $i++ ?></td>
        <td class="font-semibold"><?= htmlspecialchars($h['fullname'] ?? '—') ?></td>
        <td><?= htmlspecialchars($h['old_class'] ?? '—') ?></td>
        <td class="text-green-700 font-semibold"><?= htmlspecialchars($h['new_class_name']) ?></td>
        <td><?= htmlspecialchars($h['new_level_name']) ?></td>
        <td class="text-gray-500"><?= htmlspecialchars($h['old_year']) ?></td>
        <td class="text-blue-700 font-semibold"><?= htmlspecialchars($h['new_year']) ?></td>
        <td class="font-bold <?= ($h['average_marks']>=50)?'text-green-700':'text-red-600' ?>"><?= $h['average_marks'] ?>%</td>
        <td><span class="badge badge-<?= strtolower($h['grade']??'f') ?>"><?= $h['grade']??'—' ?></span></td>
        <td class="text-gray-400 text-xs"><?= $h['promoted_at'] ? date('d M Y', strtotime($h['promoted_at'])) : '—' ?></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

</div><!-- end max-w -->

<script>
// Select all passing students
document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.student-cb').forEach(cb => cb.checked = this.checked);
    updateBtn();
});
document.querySelectorAll('.student-cb').forEach(cb => {
    cb.addEventListener('change', updateBtn);
});
function updateBtn() {
    const n = document.querySelectorAll('.student-cb:checked').length;
    const btn = document.getElementById('promoteBtn');
    btn.textContent = n > 0
        ? `🎓 Promote ${n} Selected Student${n > 1 ? 's' : ''}`
        : '🎓 Promote Selected Students';
}
// Confirm before submit
document.getElementById('promoteForm').addEventListener('submit', function (e) {
    const n = document.querySelectorAll('.student-cb:checked').length;
    if (n === 0) { e.preventDefault(); alert('Please select at least one student.'); return; }
    if (!confirm(`Promote ${n} student(s)? This will update their class, level and academic year.`)) e.preventDefault();
});
</script>
</body>
</html>
