<?php
session_start();
include '../includes/connection.php';
if (!isset($_SESSION['teacher_id'])) { header("Location: login.php"); exit(); }

// ── Auto-add email/phone columns if missing ──────────────────
$existing = [];
$dc = mysqli_query($conn, "DESCRIBE school_settings");
while ($col = mysqli_fetch_assoc($dc)) $existing[] = $col['Field'];
if (!in_array('school_email', $existing))
    mysqli_query($conn, "ALTER TABLE school_settings ADD COLUMN school_email VARCHAR(150) DEFAULT '' AFTER school_level");
if (!in_array('school_phone', $existing))
    mysqli_query($conn, "ALTER TABLE school_settings ADD COLUMN school_phone VARCHAR(50) DEFAULT '' AFTER school_email");

// ── Save school settings ─────────────────────────────────────
$saved_msg = '';
if (isset($_POST['save_school'])) {
    $sn  = mysqli_real_escape_string($conn, trim($_POST['school_name']));
    $sd  = mysqli_real_escape_string($conn, trim($_POST['school_detail']));
    $sl  = mysqli_real_escape_string($conn, trim($_POST['school_level']));
    $sem = mysqli_real_escape_string($conn, trim($_POST['school_email']));
    $sph = mysqli_real_escape_string($conn, trim($_POST['school_phone']));
    mysqli_query($conn, "DELETE FROM school_settings");
    mysqli_query($conn, "INSERT INTO school_settings (school_name,school_detail,school_level,school_email,school_phone) VALUES ('$sn','$sd','$sl','$sem','$sph')");
    if (!empty($_FILES['school_logo']['name'])) {
        $logo = basename($_FILES['school_logo']['name']);
        move_uploaded_file($_FILES['school_logo']['tmp_name'], "../uploads/$logo");
        mysqli_query($conn, "UPDATE school_settings SET school_logo='$logo'");
    }
    $saved_msg = "School information saved successfully.";
}

// ── Load school settings ─────────────────────────────────────
$set = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM school_settings LIMIT 1")) ?? [];
$school_name   = $set['school_name']   ?? '';
$school_detail = $set['school_detail'] ?? '';
$school_logo   = $set['school_logo']   ?? '';
$school_level  = $set['school_level']  ?? '';
$school_email  = $set['school_email']  ?? '';
$school_phone  = $set['school_phone']  ?? '';

// ── Filter params ────────────────────────────────────────────
$class_id   = trim($_GET['class_id'] ?? '');
$term       = trim($_GET['term']     ?? '');
$year       = trim($_GET['year']     ?? '');
$level      = trim($_GET['level']    ?? '');
$teacher_id = $_SESSION['teacher_id'];

// ── Dropdowns ────────────────────────────────────────────────
$classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name ASC");
$levels  = mysqli_query($conn, "SELECT * FROM levels  ORDER BY level_name ASC");

// ── Subjects for this class (no teacher/year filter — show all assigned) ────
$subject_array = [];
if ($class_id) {
    $sq = mysqli_query($conn,
        "SELECT DISTINCT s.subject_id, s.subject_name
         FROM teacher_subjects ts
         JOIN subjects s ON ts.subject_id = s.subject_id
         WHERE ts.class_id='$class_id'
         ORDER BY s.subject_name ASC");
    while ($sub = mysqli_fetch_assoc($sq)) $subject_array[] = $sub;
}

// ── Helpers ──────────────────────────────────────────────────
function gr($m){
    if($m>=80)return'A'; if($m>=70)return'B';
    if($m>=60)return'C'; if($m>=50)return'D'; return'F';
}
function grColor($g){
    $map=['A'=>['#dcfce7','#15803d'],'B'=>['#dbeafe','#1d4ed8'],
          'C'=>['#fef9c3','#854d0e'],'D'=>['#ffedd5','#c2410c'],'F'=>['#fee2e2','#dc2626']];
    return $map[$g] ?? ['#f1f5f9','#475569'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Class Results</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
  *  { font-family:'Outfit',sans-serif; box-sizing:border-box; }
  body { background:#eef2ff; margin:0; font-size:13px; }

  /* ── UI cards ── */
  .card {
    background:white; border-radius:20px; padding:22px;
    margin-bottom:18px; box-shadow:0 4px 20px rgba(15,23,42,.06);
    border:1px solid #e2e8f0;
  }
  .inp {
    width:100%; padding:11px 14px; border-radius:12px;
    background:#f8fafc; border:1px solid #e2e8f0;
    outline:none; font-size:12px; transition:.3s;
  }
  .inp:focus { border-color:#2563eb; background:white; }
  .btn {
    padding:11px 20px; border-radius:12px; font-size:12px;
    font-weight:600; cursor:pointer; border:none; transition:.3s;
  }

  /* ── Result sheet wrapper ── */
  .rc {
    background:white; padding:30px;
    border:2px solid #1e3a8a; border-radius:4px;
    margin-bottom:20px;
  }

  /* ── Result table ── */
  .rtable { width:100%; border-collapse:collapse; font-size:11px; }
  .rtable th {
    background:#1e3a8a; color:white;
    padding:8px 6px; border:1px solid #374151; text-align:center;
  }
  .rtable th.sub-hdr { background:#1d4ed8; }
  .rtable th.sub-col { background:#1e40af; font-size:9px; }
  .rtable td {
    padding:7px 6px; border:1px solid #cbd5e1; text-align:center;
    vertical-align:middle;
  }
  .rtable td.sname {
    text-align:left; font-weight:600; background:#f8fafc;
    padding-left:10px; min-width:180px;
  }
  .rtable tbody tr:nth-child(even) td { background:#f8faff; }
  .rtable tbody tr:nth-child(even) td.sname { background:#f0f4ff; }
  .rtable tfoot td {
    background:#eff6ff; font-weight:700;
    border:1px solid #bfdbfe; padding:8px 6px;
  }

  /* ── Grade badge ── */
  .gbadge {
    display:inline-block; padding:3px 9px;
    border-radius:20px; font-weight:700; font-size:11px;
  }

  @media print {
    .no-print { display:none !important; }
    body { background:white; }
    .rc { border:2px solid #000; padding:20px; border-radius:0; }
    .rtable th { font-size:9px; padding:5px 4px; }
    .rtable td { font-size:9px; padding:5px 4px; }
  }
</style>
</head>
<body>

<!-- ── TOP BAR ── -->
<div class="bg-gradient-to-r from-blue-900 to-indigo-800 px-6 py-5 text-white shadow-lg mb-6 no-print">
  <div class="max-w-7xl mx-auto flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-black">📊 Class Results Generator</h1>
      <p class="text-blue-200 text-sm mt-1">Generate &amp; print academic result sheets</p>
    </div>
    <div class="flex gap-3">
      <?php if ($class_id && $term && $year): ?>
      <button onclick="window.print()"
        class="bg-green-500 hover:bg-green-600 px-5 py-2 rounded-xl text-sm font-semibold transition">
        🖨️ Print Results
      </button>
      <?php endif; ?>
      <a href="dashboard.php"
        class="bg-white/20 hover:bg-white/30 px-5 py-2 rounded-xl text-sm font-semibold transition">
        ← Dashboard
      </a>
    </div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 pb-10">

<?php if ($saved_msg): ?>
<div class="bg-green-50 border border-green-300 text-green-800 p-4 rounded-2xl mb-4 flex items-center gap-3 no-print">
  <i class="fa fa-check-circle text-green-500 text-lg"></i> <?= htmlspecialchars($saved_msg) ?>
</div>
<?php endif; ?>

<!-- ── SCHOOL SETTINGS ── -->
<div class="card no-print">
  <div class="flex items-center justify-between mb-5">
    <div>
      <h2 class="text-lg font-bold text-blue-900">🏫 School Information</h2>
      <p class="text-xs text-gray-400 mt-1">Appears on every printed result sheet</p>
    </div>
    <?php if ($school_logo): ?>
    <img src="../uploads/<?= htmlspecialchars($school_logo) ?>"
         class="w-16 h-16 rounded-full object-cover border-4 border-blue-100 shadow">
    <?php endif; ?>
  </div>
  <form method="POST" enctype="multipart/form-data">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">School Logo</label>
        <input type="file" name="school_logo" class="inp" accept="image/*">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">School Name <span class="text-red-500">*</span></label>
        <input type="text" name="school_name" class="inp"
               value="<?= htmlspecialchars($school_name) ?>" placeholder="e.g. Rushaki College" required>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">School Level</label>
        <select name="school_level" class="inp">
          <option value="">Select Level</option>
          <?php foreach (['Primary','Secondary','Primary & Secondary'] as $opt): ?>
          <option value="<?= $opt ?>" <?= $school_level===$opt?'selected':'' ?>><?= $opt ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">Motto / Details</label>
        <input type="text" name="school_detail" class="inp"
               value="<?= htmlspecialchars($school_detail) ?>" placeholder="e.g. Excellence in Education">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">School Email</label>
        <input type="email" name="school_email" class="inp"
               value="<?= htmlspecialchars($school_email) ?>" placeholder="school@email.com">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">School Phone</label>
        <input type="text" name="school_phone" class="inp"
               value="<?= htmlspecialchars($school_phone) ?>" placeholder="+255 700 000 000">
      </div>
    </div>
    <div class="mt-4 flex justify-end">
      <button type="submit" name="save_school"
        class="btn bg-blue-700 hover:bg-blue-800 text-white">
        <i class="fa fa-save mr-2"></i>Save School Info
      </button>
    </div>
  </form>
</div>

<!-- ── FILTER FORM ── -->
<div class="card no-print">
  <h2 class="text-lg font-bold text-blue-900 mb-1">🔍 Generate Results</h2>
  <p class="text-xs text-gray-400 mb-4">Select class, term and year then click Generate</p>
  <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
    <div>
      <label class="block text-xs font-semibold text-gray-600 mb-1">Class</label>
      <select name="class_id" class="inp" required>
        <option value="">-- Class --</option>
        <?php mysqli_data_seek($classes,0); while ($c=mysqli_fetch_assoc($classes)): ?>
        <option value="<?= $c['class_id'] ?>" <?= $class_id==$c['class_id']?'selected':'' ?>>
          <?= htmlspecialchars($c['class_name']) ?>
        </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-600 mb-1">Level</label>
      <select name="level" class="inp">
        <option value="">-- Level --</option>
        <?php mysqli_data_seek($levels,0); while ($l=mysqli_fetch_assoc($levels)): ?>
        <option value="<?= htmlspecialchars($l['level_name']) ?>"
          <?= $level===$l['level_name']?'selected':'' ?>>
          <?= htmlspecialchars($l['level_name']) ?>
        </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-600 mb-1">Term</label>
      <select name="term" class="inp" required>
        <option value="">-- Term --</option>
        <option value="Term 1" <?= $term==='Term 1'?'selected':'' ?>>Term 1</option>
        <option value="Term 2" <?= $term==='Term 2'?'selected':'' ?>>Term 2</option>
        <option value="Term 3" <?= $term==='Term 3'?'selected':'' ?>>Term 3</option>
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-gray-600 mb-1">Academic Year</label>
      <input type="text" name="year" class="inp"
             value="<?= htmlspecialchars($year) ?>" placeholder="e.g. 2025-2026" required>
    </div>
    <div class="flex items-end">
      <button type="submit" class="btn bg-blue-700 hover:bg-blue-800 text-white w-full">
        <i class="fa fa-table mr-1"></i> Generate
      </button>
    </div>
  </form>
</div>

<?php if ($class_id && $term && $year):
  $class_row = mysqli_fetch_assoc(mysqli_query($conn,
      "SELECT c.*, l.level_name FROM classes c
       LEFT JOIN levels l ON c.level_id=l.level_id
       WHERE c.class_id='$class_id' LIMIT 1"));

  $students_q = mysqli_query($conn,
      "SELECT * FROM students
       WHERE class_id='$class_id'
       ORDER BY fullname ASC");
  $total_students = mysqli_num_rows($students_q);

  if ($total_students === 0):
?>
<div class="card text-center py-10 no-print">
  <div class="text-5xl mb-3">👥</div>
  <p class="font-semibold text-gray-500">No students found in this class.</p>
  <p class="text-xs text-gray-400 mt-1">Make sure students are assigned to class ID: <?= $class_id ?></p>
</div>
<?php else:

  // Build rows
  $rows = [];
  while ($stu = mysqli_fetch_assoc($students_q)) {
      $sid = $stu['student_id'];
      $sub_marks = []; $total_final = 0; $sub_count = 0;
      foreach ($subject_array as $sub) {
          $xid = $sub['subject_id'];
          $m = mysqli_fetch_assoc(mysqli_query($conn,
              "SELECT * FROM marks
               WHERE student_id='$sid' AND subject_id='$xid'
               AND term='$term'
               AND (academic_year='$year'
                    OR academic_year='" . substr($year,0,4) . "'
                    OR academic_year='" . substr($year,-4) . "')
               LIMIT 1"));
          if (!$m) $m = ['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];
          $sub_marks[$xid] = $m;
          $total_final += $m['final_mark'];
          $sub_count++;
      }
      $avg = $sub_count ? round($total_final/$sub_count,1) : 0;
      $rows[] = ['student'=>$stu,'sub_marks'=>$sub_marks,
                 'total'=>$total_final,'average'=>$avg,
                 'grade'=>gr($avg),'pass'=>$avg>=50];
  }
  usort($rows, fn($a,$b)=>$b['average']<=>$a['average']);
  $promoted  = count(array_filter($rows,fn($r)=>$r['pass']));
  $failed    = $total_students - $promoted;
  $class_avg = $total_students
      ? round(array_sum(array_column($rows,'average'))/$total_students,1) : 0;
?>

<!-- ══════════════════════════════════════════════
     PRINTABLE RESULT SHEET
══════════════════════════════════════════════ -->
<div class="rc" id="resultSheet">

  <!-- SCHOOL HEADER -->
  <div style="text-align:center;border-bottom:3px solid #1e3a8a;padding-bottom:16px;margin-bottom:16px;">
    <div style="display:flex;align-items:center;justify-content:center;gap:18px;flex-wrap:wrap;">
      <?php if ($school_logo): ?>
      <img src="../uploads/<?= htmlspecialchars($school_logo) ?>"
           style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #dbeafe;">
      <?php endif; ?>
      <div>
        <div style="font-size:26px;font-weight:900;color:#1e3a8a;text-transform:uppercase;letter-spacing:1px;">
          <?= htmlspecialchars($school_name ?: 'SCHOOL NAME') ?>
        </div>
        <?php if ($school_detail): ?>
        <div style="font-size:11px;color:#64748b;margin-top:3px;"><?= htmlspecialchars($school_detail) ?></div>
        <?php endif; ?>
        <div style="font-size:11px;color:#475569;margin-top:4px;display:flex;gap:18px;justify-content:center;flex-wrap:wrap;">
          <?php if ($school_email): ?><span>✉ <?= htmlspecialchars($school_email) ?></span><?php endif; ?>
          <?php if ($school_phone): ?><span>📞 <?= htmlspecialchars($school_phone) ?></span><?php endif; ?>
          <?php if ($school_level): ?><span>🏫 <?= htmlspecialchars($school_level) ?></span><?php endif; ?>
        </div>
      </div>
    </div>
    <div style="margin-top:12px;font-size:15px;font-weight:800;color:#1e3a8a;letter-spacing:3px;text-transform:uppercase;">
      ── ACADEMIC RESULT SHEET ──
    </div>
  </div>

  <!-- META INFO -->
  <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:18px;">
    <?php foreach ([
      'Class'          => $class_row['class_name'] ?? '—',
      'Level'          => $level ?: ($class_row['level_name'] ?? '—'),
      'Term'           => $term,
      'Academic Year'  => $year,
      'Total Students' => $total_students,
    ] as $lbl => $val): ?>
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px;text-align:center;">
      <div style="font-size:9px;color:#64748b;text-transform:uppercase;font-weight:600;"><?= $lbl ?></div>
      <div style="font-size:13px;font-weight:700;color:#0f172a;margin-top:3px;"><?= htmlspecialchars((string)$val) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- RESULT TABLE -->
  <div style="overflow-x:auto;">
  <table class="rtable">
    <thead>
      <tr>
        <th rowspan="2" style="width:28px;">#</th>
        <th rowspan="2" style="text-align:left;min-width:180px;padding-left:10px;">Student Name</th>
        <?php foreach ($subject_array as $sub): ?>
        <th colspan="5" class="sub-hdr"><?= htmlspecialchars($sub['subject_name']) ?></th>
        <?php endforeach; ?>
        <th rowspan="2">Total</th>
        <th rowspan="2">Average</th>
        <th rowspan="2">Grade</th>
        <th rowspan="2">Rank</th>
        <th rowspan="2">Decision</th>
      </tr>
      <tr>
        <?php foreach ($subject_array as $sub): ?>
        <th class="sub-col">T1<br><span style="font-weight:400;">/30</span></th>
        <th class="sub-col">T2<br><span style="font-weight:400;">/30</span></th>
        <th class="sub-col">T3<br><span style="font-weight:400;">/40</span></th>
        <th class="sub-col">Exam</th>
        <th class="sub-col">Final%</th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $rank => $row):
        $stu = $row['student'];
        $g   = $row['grade'];
        [$gbg,$gfg] = grColor($g);
    ?>
    <tr>
      <td style="color:#94a3b8;font-size:10px;"><?= $rank+1 ?></td>
      <td class="sname"><?= htmlspecialchars($stu['fullname']) ?></td>
      <?php foreach ($subject_array as $sub):
          $m = $row['sub_marks'][$sub['subject_id']];
      ?>
      <td><?= $m['test1'] ?></td>
      <td><?= $m['test2'] ?></td>
      <td><?= $m['test3'] ?></td>
      <td><?= $m['exam'] ?></td>
      <td style="font-weight:700;color:#1d4ed8;"><?= $m['final_mark'] ?>%</td>
      <?php endforeach; ?>
      <td style="font-weight:700;color:#2563eb;"><?= $row['total'] ?></td>
      <td style="font-weight:800;color:#7c3aed;"><?= $row['average'] ?>%</td>
      <td>
        <span class="gbadge" style="background:<?= $gbg ?>;color:<?= $gfg ?>;"><?= $g ?></span>
      </td>
      <td style="font-weight:700;color:#854d0e;background:#fef9c3;"><?= $rank+1 ?></td>
      <td>
        <?php if ($row['pass']): ?>
        <span class="gbadge" style="background:#dcfce7;color:#166534;">PASS</span>
        <?php else: ?>
        <span class="gbadge" style="background:#fee2e2;color:#dc2626;">FAIL</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="2" style="text-align:right;font-weight:700;color:#1e3a8a;padding-right:10px;background:#eff6ff;border:1px solid #bfdbfe;">
          CLASS AVERAGE
        </td>
        <?php foreach ($subject_array as $sub):
            $sub_finals = array_map(fn($r)=>$r['sub_marks'][$sub['subject_id']]['final_mark'],$rows);
            $sub_avg = $total_students ? round(array_sum($sub_finals)/$total_students,1) : 0;
        ?>
        <td colspan="4" style="background:#eff6ff;border:1px solid #bfdbfe;"></td>
        <td style="font-weight:800;color:#7c3aed;background:#eff6ff;border:1px solid #bfdbfe;"><?= $sub_avg ?>%</td>
        <?php endforeach; ?>
        <td style="background:#eff6ff;border:1px solid #bfdbfe;"></td>
        <td style="font-weight:800;color:#7c3aed;background:#eff6ff;border:1px solid #bfdbfe;"><?= $class_avg ?>%</td>
        <?php [$gbg,$gfg]=grColor(gr($class_avg)); ?>
        <td style="background:#eff6ff;border:1px solid #bfdbfe;">
          <span class="gbadge" style="background:<?= $gbg ?>;color:<?= $gfg ?>;"><?= gr($class_avg) ?></span>
        </td>
        <td colspan="2" style="background:#eff6ff;border:1px solid #bfdbfe;"></td>
      </tr>
    </tfoot>
  </table>
  </div>

  <!-- SUMMARY BOXES -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:22px;">
    <div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:14px;padding:18px;text-align:center;">
      <div style="font-size:10px;color:#166534;text-transform:uppercase;font-weight:700;letter-spacing:1px;">Promoted</div>
      <div style="font-size:36px;font-weight:900;color:#15803d;margin-top:6px;"><?= $promoted ?></div>
    </div>
    <div style="background:#fee2e2;border:1px solid #fecaca;border-radius:14px;padding:18px;text-align:center;">
      <div style="font-size:10px;color:#dc2626;text-transform:uppercase;font-weight:700;letter-spacing:1px;">Failed</div>
      <div style="font-size:36px;font-weight:900;color:#dc2626;margin-top:6px;"><?= $failed ?></div>
    </div>
    <div style="background:#dbeafe;border:1px solid #bfdbfe;border-radius:14px;padding:18px;text-align:center;">
      <div style="font-size:10px;color:#1d4ed8;text-transform:uppercase;font-weight:700;letter-spacing:1px;">Total Students</div>
      <div style="font-size:36px;font-weight:900;color:#1d4ed8;margin-top:6px;"><?= $total_students ?></div>
    </div>
    <div style="background:#ede9fe;border:1px solid #ddd6fe;border-radius:14px;padding:18px;text-align:center;">
      <div style="font-size:10px;color:#7c3aed;text-transform:uppercase;font-weight:700;letter-spacing:1px;">Class Average</div>
      <div style="font-size:36px;font-weight:900;color:#7c3aed;margin-top:6px;"><?= $class_avg ?>%</div>
    </div>
  </div>

  <!-- SIGNATURES -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:40px;margin-top:36px;">
    <?php foreach (['Class Teacher','Head Teacher','School Stamp'] as $sig): ?>
    <div>
      <div style="font-size:12px;font-weight:700;margin-bottom:32px;"><?= $sig ?></div>
      <div style="border-bottom:2px solid #000;"></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- FOOTER -->
  <div style="text-align:center;margin-top:18px;font-size:10px;color:#94a3b8;border-top:1px solid #e2e8f0;padding-top:10px;">
    Generated: <?= date('d M Y H:i') ?>
    &nbsp;|&nbsp; <?= htmlspecialchars($school_name) ?>
    <?php if ($school_email): ?>&nbsp;|&nbsp; <?= htmlspecialchars($school_email) ?><?php endif; ?>
    <?php if ($school_phone): ?>&nbsp;|&nbsp; <?= htmlspecialchars($school_phone) ?><?php endif; ?>
  </div>

</div><!-- end .rc -->

<?php endif; // end else (students found)
  endif; // end if ($class_id && $term && $year)
?>
<?php if (!$class_id || !$term || !$year): ?>
<div class="card text-center py-10 text-gray-400 no-print">
  <div class="text-5xl mb-3">📋</div>
  <p class="font-semibold text-gray-500">Please select class, term and year to generate results.</p>
</div>
<?php endif; ?>

</div><!-- end max-w -->
</body>
</html>
