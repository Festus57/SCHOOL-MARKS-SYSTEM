<?php
session_start();
include '../includes/connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ── params ──────────────────────────────────────────────────
$class_id    = trim($_GET['class_id']    ?? '');
$year        = trim($_GET['year']        ?? '');
$student_id  = trim($_GET['student_id'] ?? '');
$report_type = trim($_GET['report_type'] ?? '');
$term        = trim($_GET['term']        ?? '');

// ── school ──────────────────────────────────────────────────
$school = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM school_settings LIMIT 1"));

// ── class info ───────────────────────────────────────────────
$class_info = null;
if ($class_id) {
    $class_info = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT c.*, l.level_name FROM classes c
         LEFT JOIN levels l ON c.level_id=l.level_id
         WHERE c.class_id='$class_id' LIMIT 1"));
}

// ── students list — no year filter, only class_id ───────────
$students_res = mysqli_query($conn,
    "SELECT student_id, fullname FROM students
     WHERE class_id='$class_id'
     ORDER BY fullname ASC");

// ── helpers ──────────────────────────────────────────────────
function getGrade($m){
    if($m>=80)return'A'; if($m>=70)return'B';
    if($m>=60)return'C'; if($m>=50)return'D'; return'F';
}
function getRemark($m){
    if($m>=80)return'Excellent'; if($m>=70)return'Very Good';
    if($m>=60)return'Good';      if($m>=50)return'Pass'; return'Fail';
}
function gradeClass($g){
    return['A'=>'ga','B'=>'gb','C'=>'gc','D'=>'gd','F'=>'gf'][$g]??'';
}

// ── fetch marks for one term ─────────────────────────────────
function termMarks($conn,$sid,$cid,$yr,$trm){
    $sq = mysqli_query($conn,
        "SELECT DISTINCT s.subject_id,s.subject_name
         FROM teacher_subjects ts
         INNER JOIN subjects s ON ts.subject_id=s.subject_id
         WHERE ts.class_id='$cid' AND ts.academic_year='$yr'
         ORDER BY s.subject_name ASC");
    $rows=[];
    while($sub=mysqli_fetch_assoc($sq)){
        $id=$sub['subject_id'];
        $m=mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM marks
             WHERE student_id='$sid' AND subject_id='$id'
             AND academic_year='$yr' AND term='$trm' LIMIT 1"));
        if(!$m) $m=['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];
        $m['subject_name']=$sub['subject_name'];
        $m['subject_id']=$id;
        $rows[]=$m;
    }
    return $rows;
}

// ── build data ───────────────────────────────────────────────
$student=null; $term_results=[]; $merged=[]; $grand_avg=0;

if($student_id){
    $student=mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT s.*,c.class_name,l.level_name
         FROM students s
         LEFT JOIN classes c ON s.class_id=c.class_id
         LEFT JOIN levels  l ON s.level_id=l.level_id
         WHERE s.student_id='$student_id' LIMIT 1"));

    if($report_type==='term' && $term){
        $term_results=termMarks($conn,$student_id,$class_id,$year,$term);
        $sum=array_sum(array_column($term_results,'final_mark'));
        $grand_avg=count($term_results)?round($sum/count($term_results),1):0;
    }

    if($report_type==='year'){
        $t1=termMarks($conn,$student_id,$class_id,$year,'Term 1');
        $t2=termMarks($conn,$student_id,$class_id,$year,'Term 2');
        $t3=termMarks($conn,$student_id,$class_id,$year,'Term 3');

        // index by subject_id
        $idx=function($arr){$r=[];foreach($arr as $x)$r[$x['subject_id']]=$x;return $r;};
        $i1=$idx($t1);$i2=$idx($t2);$i3=$idx($t3);
        $all_ids=array_unique(array_merge(array_keys($i1),array_keys($i2),array_keys($i3)));

        // get subject names
        $names=[];
        if($all_ids){
            $in=implode(',',array_map('intval',$all_ids));
            $nr=mysqli_query($conn,"SELECT subject_id,subject_name FROM subjects WHERE subject_id IN($in)");
            while($r=mysqli_fetch_assoc($nr)) $names[$r['subject_id']]=$r['subject_name'];
        }

        $empty=['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];
        foreach($all_ids as $sid){
            $merged[]=[ 'subject_id'=>$sid,
                'subject_name'=>$names[$sid]??'Unknown',
                'T1'=>$i1[$sid]??$empty,
                'T2'=>$i2[$sid]??$empty,
                'T3'=>$i3[$sid]??$empty ];
        }
        usort($merged,fn($a,$b)=>strcmp($a['subject_name'],$b['subject_name']));

        // grand average across all 3 terms
        $all=[];
        foreach($merged as $row)
            foreach(['T1','T2','T3'] as $t) $all[]=$row[$t]['final_mark'];
        $grand_avg=count($all)?round(array_sum($all)/count($all),1):0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Student Report Card</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{font-family:'Outfit',sans-serif;}
body{background:#f1f5f9;}
.inp{width:100%;padding:11px 14px;border-radius:10px;background:#f8fafc;
     border:1px solid #e2e8f0;outline:none;font-size:13px;transition:.3s;}
.inp:focus{border-color:#2563eb;background:white;}
/* report card */
.rc{background:white;max-width:1150px;margin:auto;padding:28px;
    border:3px solid #1e3a8a;font-size:12px;}
.rc table{width:100%;border-collapse:collapse;}
.rc th{background:#1e3a8a;color:white;padding:7px 5px;border:1px solid #374151;font-size:11px;}
.rc td{padding:6px 5px;border:1px solid #9ca3af;text-align:center;}
.rc td.subj{text-align:left;font-weight:600;padding-left:8px;}
.th2{background:#1d4ed8!important;}
.th3{background:#1e40af!important;}
.sum-row{background:#eff6ff;font-weight:700;}
.final-row td{background:#1e3a8a;color:white;font-weight:700;}
.ga{color:#15803d;font-weight:700;} .gb{color:#2563eb;font-weight:700;}
.gc{color:#d97706;font-weight:700;} .gd{color:#ea580c;font-weight:700;}
.gf{color:#dc2626;font-weight:700;}
@media print{
  .no-print{display:none!important;}
  body{background:white;}
  .rc{border:2px solid #000;padding:15px;max-width:100%;}
}
</style>
</head>
<body>

<!-- ── TOP BAR ── -->
<div class="bg-gradient-to-r from-blue-900 to-indigo-800 p-6 text-white shadow-xl mb-6 no-print">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 max-w-6xl mx-auto">
    <div>
      <h1 class="text-3xl font-black">📋 Student Report Card</h1>
      <p class="text-blue-200 text-sm mt-1">Generate Term or Full Year report cards</p>
    </div>
    <div class="flex gap-3">
      <a href="dashboard.php" class="bg-white/20 hover:bg-white/30 px-5 py-2 rounded-xl text-sm font-semibold transition">
        ← Dashboard
      </a>
      <?php if($student): ?>
      <button onclick="window.print()" class="bg-green-500 hover:bg-green-600 px-5 py-2 rounded-xl text-sm font-semibold transition">
        🖨️ Print Report
      </button>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="max-w-6xl mx-auto px-4">

<!-- ── CLASS INFO PILLS ── -->
<?php if($class_info): ?>
<div class="grid grid-cols-3 gap-4 mb-5 no-print">
  <div class="bg-blue-50 rounded-2xl p-4 text-center">
    <p class="text-xs text-gray-500 mb-1">Class</p>
    <p class="font-bold text-blue-900"><?= htmlspecialchars($class_info['class_name'] ?? '') ?></p>
  </div>
  <div class="bg-purple-50 rounded-2xl p-4 text-center">
    <p class="text-xs text-gray-500 mb-1">Level</p>
    <p class="font-bold text-purple-800"><?= htmlspecialchars($class_info['level_name'] ?? '') ?></p>
  </div>
  <div class="bg-green-50 rounded-2xl p-4 text-center">
    <p class="text-xs text-gray-500 mb-1">Academic Year</p>
    <p class="font-bold text-green-700"><?= htmlspecialchars($year ?? '') ?></p>
  </div>
</div>
<?php endif; ?>

<!-- ── FILTER FORM ── -->
<div class="bg-white rounded-2xl p-5 shadow mb-6 no-print">
  <h2 class="text-base font-bold text-gray-700 mb-4">🔍 Select Report Options</h2>
  <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
    <input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id) ?>">
    <input type="hidden" name="year"     value="<?= htmlspecialchars($year) ?>">

    <div>
      <label class="text-xs text-gray-500 block mb-1">Student</label>
      <select name="student_id" class="inp" required>
        <option value="">-- Select Student --</option>
        <?php while($std=mysqli_fetch_assoc($students_res)): ?>
        <option value="<?= $std['student_id'] ?>" <?= $student_id==$std['student_id']?'selected':'' ?>>
          <?= htmlspecialchars($std['fullname']) ?>
        </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div>
      <label class="text-xs text-gray-500 block mb-1">Report Type</label>
      <select name="report_type" class="inp" id="rtype" onchange="toggleTerm()" required>
        <option value="">-- Report Type --</option>
        <option value="term" <?= $report_type==='term'?'selected':'' ?>>Term Report</option>
        <option value="year" <?= $report_type==='year'?'selected':'' ?>>Year Report</option>
      </select>
    </div>

    <div id="term_box">
      <label class="text-xs text-gray-500 block mb-1">Term <span class="text-gray-400">(term only)</span></label>
      <select name="term" class="inp">
        <option value="">-- Select Term --</option>
        <option value="Term 1" <?= $term==='Term 1'?'selected':'' ?>>Term 1</option>
        <option value="Term 2" <?= $term==='Term 2'?'selected':'' ?>>Term 2</option>
        <option value="Term 3" <?= $term==='Term 3'?'selected':'' ?>>Term 3</option>
      </select>
    </div>

    <div class="flex items-end">
      <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-xl font-semibold text-sm transition">
        Generate Report
      </button>
    </div>
  </form>
</div>

<!-- ════════════════════════════════════════════════════════
     REPORT CARD OUTPUT
════════════════════════════════════════════════════════ -->
<?php if($student): ?>
<div class="rc" id="reportCard">

  <!-- SCHOOL HEADER -->
  <div class="flex items-center justify-between border-b-4 border-blue-900 pb-4 mb-5">
    <div class="flex items-center gap-4">
      <?php if(!empty($school['school_logo'])): ?>
      <img src="../uploads/<?= $school['school_logo'] ?>"
           class="w-20 h-20 rounded-full object-cover border-4 border-yellow-400">
      <?php endif; ?>
      <div>
        <h1 class="text-4xl font-black tracking-wide text-blue-900">REPORT CARD</h1>
        <h2 class="text-xl font-bold mt-1"><?= htmlspecialchars($school['school_name'] ?? 'School Name') ?></h2>
        <p class="text-gray-500 text-xs mt-1"><?= htmlspecialchars($school['school_detail'] ?? '') ?></p>
        <div class="flex flex-wrap gap-3 mt-1">
          <?php if (!empty($school['school_email'])): ?>
          <span class="text-xs text-gray-500">✉ <?= htmlspecialchars($school['school_email']) ?></span>
          <?php endif; ?>
          <?php if (!empty($school['school_phone'])): ?>
          <span class="text-xs text-gray-500">📞 <?= htmlspecialchars($school['school_phone']) ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="text-right text-sm">
      <p class="font-bold text-blue-900 text-base">Academic Year: <?= htmlspecialchars($year) ?></p>
      <p class="font-semibold mt-1 text-gray-600">
        <?= $report_type==='year' ? 'Annual Report' : htmlspecialchars($term) ?>
      </p>
      <p class="text-gray-400 text-xs mt-1">Generated: <?= date('d M Y') ?></p>
    </div>
  </div>

  <!-- STUDENT INFO -->
  <div class="grid grid-cols-3 gap-3 mb-5 text-sm">
    <div class="border-b border-gray-400 pb-1"><b>Student Name:</b> <?= htmlspecialchars($student['fullname'] ?? '') ?></div>
    <div class="border-b border-gray-400 pb-1"><b>Gender:</b> <?= htmlspecialchars($student['gender'] ?? '—') ?></div>
    <div class="border-b border-gray-400 pb-1"><b>Student ID:</b> <?= htmlspecialchars((string)($student['student_id'] ?? '')) ?></div>
    <div class="border-b border-gray-400 pb-1"><b>Class:</b> <?= htmlspecialchars($student['class_name'] ?? '—') ?></div>
    <div class="border-b border-gray-400 pb-1"><b>Level:</b> <?= htmlspecialchars($student['level_name'] ?? '—') ?></div>
    <div class="border-b border-gray-400 pb-1"><b>Year:</b> <?= htmlspecialchars($year) ?></div>
  </div>

  <!-- ══════════════════════════════════════════
       TERM REPORT TABLE
  ══════════════════════════════════════════ -->
  <?php if($report_type==='term' && $term): ?>
  <h3 class="font-bold text-blue-900 text-sm mb-2"><?= htmlspecialchars($term) ?> Results</h3>
  <table>
    <thead>
      <tr>
        <th rowspan="2" style="width:22%;text-align:left;padding-left:8px;">Subject</th>
        <th colspan="3">Tests</th>
        <th rowspan="2">Exam</th>
        <th rowspan="2">Total Tests</th>
        <th rowspan="2">Final %</th>
        <th rowspan="2">Grade</th>
        <th rowspan="2">Remark</th>
      </tr>
      <tr>
        <th>Test 1<br><span style="font-weight:400;font-size:10px;">/30</span></th>
        <th>Test 2<br><span style="font-weight:400;font-size:10px;">/30</span></th>
        <th>Test 3<br><span style="font-weight:400;font-size:10px;">/40</span></th>
      </tr>
    </thead>
    <tbody>
    <?php
    $t_test=0; $t_exam=0; $t_final=0; $cnt=count($term_results);
    foreach($term_results as $r):
        $tt = $r['test1']+$r['test2']+$r['test3'];
        $t_test  += $tt;
        $t_exam  += $r['exam'];
        $t_final += $r['final_mark'];
        $g = getGrade($r['final_mark']);
    ?>
    <tr>
      <td class="subj"><?= htmlspecialchars($r['subject_name']) ?></td>
      <td><?= $r['test1'] ?></td>
      <td><?= $r['test2'] ?></td>
      <td><?= $r['test3'] ?></td>
      <td><?= $r['exam'] ?></td>
      <td><?= $tt ?></td>
      <td class="font-bold text-blue-800"><?= $r['final_mark'] ?>%</td>
      <td class="<?= gradeClass($g) ?>"><?= $g ?></td>
      <td><?= getRemark($r['final_mark']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr class="sum-row">
        <td class="subj">TOTALS</td>
        <td colspan="4"></td>
        <td><?= $t_test ?></td>
        <td class="font-bold text-blue-900"><?= $cnt?round($t_final/$cnt,1):0 ?>%</td>
        <td class="<?= gradeClass(getGrade($grand_avg)) ?>"><?= getGrade($grand_avg) ?></td>
        <td><?= getRemark($grand_avg) ?></td>
      </tr>
    </tfoot>
  </table>
  <?php endif; ?>

  <!-- ══════════════════════════════════════════
       YEAR REPORT TABLE  (all 3 terms)
  ══════════════════════════════════════════ -->
  <?php if($report_type==='year' && $merged): ?>
  <h3 class="font-bold text-blue-900 text-sm mb-2">Annual Results — All Three Terms</h3>
  <table>
    <thead>
      <tr>
        <th rowspan="3" style="width:16%;text-align:left;padding-left:8px;">Subject</th>
        <th colspan="6" class="th2">TERM 1</th>
        <th colspan="6" class="th2">TERM 2</th>
        <th colspan="6" class="th2">TERM 3</th>
        <th rowspan="3">Total<br>Tests</th>
        <th rowspan="3">Total<br>Exam</th>
        <th rowspan="3">Final<br>%</th>
        <th rowspan="3">Grade</th>
      </tr>
      <tr>
        <?php foreach(['TERM 1','TERM 2','TERM 3'] as $th): ?>
        <th class="th3">T1</th><th class="th3">T2</th><th class="th3">T3</th>
        <th class="th3">Exam</th><th class="th3">T.Test</th><th class="th3">%</th>
        <?php endforeach; ?>
      </tr>
      <tr>
        <?php foreach(['TERM 1','TERM 2','TERM 3'] as $th): ?>
        <th style="background:#1e3a8a;font-size:9px;">/30</th>
        <th style="background:#1e3a8a;font-size:9px;">/30</th>
        <th style="background:#1e3a8a;font-size:9px;">/40</th>
        <th style="background:#1e3a8a;font-size:9px;"></th>
        <th style="background:#1e3a8a;font-size:9px;"></th>
        <th style="background:#1e3a8a;font-size:9px;"></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
    <?php
    $yr_t_test=0; $yr_t_exam=0; $yr_t_final=0; $yr_cnt=count($merged);
    foreach($merged as $row):
        $r1=$row['T1']; $r2=$row['T2']; $r3=$row['T3'];
        $tt1=$r1['test1']+$r1['test2']+$r1['test3'];
        $tt2=$r2['test1']+$r2['test2']+$r2['test3'];
        $tt3=$r3['test1']+$r3['test2']+$r3['test3'];
        $all_tests = $tt1+$tt2+$tt3;
        $all_exam  = $r1['exam']+$r2['exam']+$r3['exam'];
        $avg3 = round(($r1['final_mark']+$r2['final_mark']+$r3['final_mark'])/3,1);
        $yr_t_test  += $all_tests;
        $yr_t_exam  += $all_exam;
        $yr_t_final += $avg3;
        $g = getGrade($avg3);
    ?>
    <tr>
      <td class="subj"><?= htmlspecialchars($row['subject_name']) ?></td>
      <!-- T1 -->
      <td><?= $r1['test1'] ?></td><td><?= $r1['test2'] ?></td><td><?= $r1['test3'] ?></td>
      <td><?= $r1['exam'] ?></td><td><?= $tt1 ?></td>
      <td class="font-bold text-blue-700"><?= $r1['final_mark'] ?>%</td>
      <!-- T2 -->
      <td><?= $r2['test1'] ?></td><td><?= $r2['test2'] ?></td><td><?= $r2['test3'] ?></td>
      <td><?= $r2['exam'] ?></td><td><?= $tt2 ?></td>
      <td class="font-bold text-blue-700"><?= $r2['final_mark'] ?>%</td>
      <!-- T3 -->
      <td><?= $r3['test1'] ?></td><td><?= $r3['test2'] ?></td><td><?= $r3['test3'] ?></td>
      <td><?= $r3['exam'] ?></td><td><?= $tt3 ?></td>
      <td class="font-bold text-blue-700"><?= $r3['final_mark'] ?>%</td>
      <!-- TOTALS -->
      <td class="font-bold"><?= $all_tests ?></td>
      <td class="font-bold"><?= $all_exam ?></td>
      <td class="font-bold text-blue-900"><?= $avg3 ?>%</td>
      <td class="<?= gradeClass($g) ?>"><?= $g ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr class="final-row">
        <td style="text-align:left;padding-left:8px;">GRAND TOTAL</td>
        <td colspan="18"></td>
        <td><?= $yr_t_test ?></td>
        <td><?= $yr_t_exam ?></td>
        <td><?= $yr_cnt?round($yr_t_final/$yr_cnt,1):0 ?>%</td>
        <td><?= getGrade($grand_avg) ?></td>
      </tr>
    </tfoot>
  </table>
  <?php endif; ?>

  <!-- SUMMARY BOXES -->
  <div class="grid grid-cols-4 gap-4 mt-6">
    <div class="bg-blue-50 rounded-xl p-4 text-center border border-blue-200">
      <p class="text-xs text-gray-500">Average</p>
      <p class="text-3xl font-black text-blue-800 mt-1"><?= $grand_avg ?>%</p>
    </div>
    <div class="bg-green-50 rounded-xl p-4 text-center border border-green-200">
      <p class="text-xs text-gray-500">Overall Grade</p>
      <p class="text-3xl font-black text-green-700 mt-1"><?= getGrade($grand_avg) ?></p>
    </div>
    <div class="bg-yellow-50 rounded-xl p-4 text-center border border-yellow-200">
      <p class="text-xs text-gray-500">Remark</p>
      <p class="text-xl font-black text-yellow-700 mt-1"><?= getRemark($grand_avg) ?></p>
    </div>
    <div class="bg-purple-50 rounded-xl p-4 text-center border border-purple-200">
      <p class="text-xs text-gray-500">Report Type</p>
      <p class="text-xl font-black text-purple-700 mt-1"><?= $report_type==='year'?'Annual':htmlspecialchars($term) ?></p>
    </div>
  </div>

  <!-- ATTENDANCE -->
  <div class="grid grid-cols-3 gap-4 mt-6">
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Days Present</p><p class="text-2xl font-bold">____</p></div>
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Days Absent</p><p class="text-2xl font-bold">____</p></div>
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Attendance %</p><p class="text-2xl font-bold">____</p></div>
  </div>

  <!-- TEACHER REMARKS -->
  <div class="mt-6">
    <h3 class="font-bold text-sm mb-3">Teacher Remarks</h3>
    <div class="border-b border-black h-8 mb-4"></div>
    <div class="border-b border-black h-8 mb-4"></div>
    <div class="border-b border-black h-8"></div>
  </div>

  <!-- SIGNATURES -->
  <div class="grid grid-cols-3 gap-10 mt-10">
    <div><p class="font-bold text-sm mb-8">Class Teacher Signature</p><div class="border-b-2 border-black"></div></div>
    <div><p class="font-bold text-sm mb-8">Head Teacher Signature</p><div class="border-b-2 border-black"></div></div>
    <div><p class="font-bold text-sm mb-8">School Stamp</p><div class="border-b-2 border-black"></div></div>
  </div>

</div><!-- end .rc -->

<?php elseif($student_id && !$student): ?>
<div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center text-red-700">
  Student not found. Please check the selection.
</div>

<?php endif; ?>

</div><!-- end max-w -->

<script>
function toggleTerm(){
    var t=document.getElementById('rtype').value;
    document.getElementById('term_box').style.opacity=(t==='year')?'0.4':'1';
}
toggleTerm();
</script>
</body>
</html>
