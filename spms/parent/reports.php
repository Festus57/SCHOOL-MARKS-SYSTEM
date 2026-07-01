<?php
require_once '../config/db.php';
require_once '../config/auth.php';
require_parent();
$p   = spms_parent();
$pid = $p['id'];
$sid = $p['student_id'];

$mode        = $_GET['mode']        ?? '';
$class_id    = trim($_GET['class_id']    ?? '');
$year        = trim($_GET['year']        ?? '');
$term        = trim($_GET['term']        ?? '');
$report_type = trim($_GET['report_type'] ?? '');
$sel_student = (int)($_GET['student_id'] ?? $sid ?? 0);

$school = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM school_settings LIMIT 1")) ?? [];

function getGrade($m){if($m>=80)return'A';if($m>=70)return'B';if($m>=60)return'C';if($m>=50)return'D';return'F';}
function getRemark($m){if($m>=80)return'Excellent';if($m>=70)return'Very Good';if($m>=60)return'Good';if($m>=50)return'Pass';return'Fail';}
function gradeClass($g){return['A'=>'ga','B'=>'gb','C'=>'gc','D'=>'gd','F'=>'gf'][$g]??'';}
function grColorR($g){return['A'=>['#dcfce7','#15803d'],'B'=>['#dbeafe','#1d4ed8'],'C'=>['#fef9c3','#854d0e'],'D'=>['#ffedd5','#c2410c'],'F'=>['#fee2e2','#dc2626']][$g]??['#f1f5f9','#475569'];}

$child=null;
if($sid){
    $child=mysqli_fetch_assoc(mysqli_query($conn,"SELECT s.*,c.class_name,c.class_id FROM students s LEFT JOIN classes c ON s.class_id=c.class_id WHERE s.student_id='$sid' LIMIT 1"));
    if(!$class_id&&$child)$class_id=$child['class_id'];
}
$classes=mysqli_query($conn,"SELECT * FROM classes ORDER BY class_name");
$students_list=[];
if($class_id){$sr=mysqli_query($conn,"SELECT student_id,fullname FROM students WHERE class_id='$class_id' ORDER BY fullname");while($r=mysqli_fetch_assoc($sr))$students_list[]=$r;}

$student=null;$term_results=[];$merged=[];$grand_avg=0;
if($mode==='student'&&$sel_student&&$class_id){
    $student=mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT s.student_id, s.fullname, s.gender, s.academic_year,
                COALESCE(c.class_name,'—') as class_name,
                COALESCE(l.level_name,'—') as level_name
         FROM students s
         LEFT JOIN classes c ON s.class_id=c.class_id
         LEFT JOIN levels  l ON s.level_id=l.level_id
         WHERE s.student_id='$sel_student' LIMIT 1"));
    function tmR($conn,$sid,$cid,$yr,$trm){
        // Try teacher_subjects first, fallback to marks table
        $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM teacher_subjects ts INNER JOIN subjects s ON ts.subject_id=s.subject_id WHERE ts.class_id='$cid' ORDER BY s.subject_name ASC");
        if(mysqli_num_rows($sq)==0){
            // Fallback: get subjects from marks directly for this student
            $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM marks m INNER JOIN subjects s ON m.subject_id=s.subject_id WHERE m.student_id='$sid' AND m.term='$trm' ORDER BY s.subject_name ASC");
            if(mysqli_num_rows($sq)==0){
                // Fallback 2: any term
                $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM marks m INNER JOIN subjects s ON m.subject_id=s.subject_id WHERE m.student_id='$sid' ORDER BY s.subject_name ASC");
            }
        }
        $rows=[];
        while($sub=mysqli_fetch_assoc($sq)){
            $id=$sub['subject_id'];
            // Flexible year match OR any year
            $m=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM marks WHERE student_id='$sid' AND subject_id='$id' AND term='$trm' LIMIT 1"));
            if(!$m)$m=['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];
            $m['subject_name']=$sub['subject_name'];$m['subject_id']=$id;$rows[]=$m;
        }
        return $rows;
    }
    if($report_type==='term'&&$term){$term_results=tmR($conn,$sel_student,$class_id,$year,$term);$sum=array_sum(array_column($term_results,'final_mark'));$grand_avg=count($term_results)?round($sum/count($term_results),1):0;}
    if($report_type==='year'){
        $t1=tmR($conn,$sel_student,$class_id,$year,'Term 1');$t2=tmR($conn,$sel_student,$class_id,$year,'Term 2');$t3=tmR($conn,$sel_student,$class_id,$year,'Term 3');
        $idx=fn($arr)=>array_column($arr,null,'subject_id');$i1=$idx($t1);$i2=$idx($t2);$i3=$idx($t3);
        $all_ids=array_unique(array_merge(array_keys($i1),array_keys($i2),array_keys($i3)));
        $empty=['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];$names=[];
        if($all_ids){$in=implode(',',array_map('intval',$all_ids));$nr=mysqli_query($conn,"SELECT subject_id,subject_name FROM subjects WHERE subject_id IN($in)");while($r=mysqli_fetch_assoc($nr))$names[$r['subject_id']]=$r['subject_name'];}
        foreach($all_ids as $xid)$merged[]=['subject_id'=>$xid,'subject_name'=>$names[$xid]??'?','T1'=>$i1[$xid]??$empty,'T2'=>$i2[$xid]??$empty,'T3'=>$i3[$xid]??$empty];
        usort($merged,fn($a,$b)=>strcmp($a['subject_name'],$b['subject_name']));
        $all=[];foreach($merged as $row)foreach(['T1','T2','T3'] as $t)$all[]=$row[$t]['final_mark'];
        $grand_avg=count($all)?round(array_sum($all)/count($all),1):0;
    }
}
$class_rows=[];$subject_array=[];$class_row_info=null;$class_avg=0;$total_students=0;
if($mode==='class'&&$class_id&&$term&&$year){
    // Load subjects — try teacher_subjects, fallback to marks
    $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM teacher_subjects ts JOIN subjects s ON ts.subject_id=s.subject_id WHERE ts.class_id='$class_id' ORDER BY s.subject_name ASC");
    if(mysqli_num_rows($sq)==0){
        // Fallback: subjects from marks for students in this class
        $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM marks m JOIN subjects s ON m.subject_id=s.subject_id WHERE m.student_id IN (SELECT student_id FROM students WHERE class_id='$class_id') AND m.term='$term' ORDER BY s.subject_name ASC");
        if(mysqli_num_rows($sq)==0){
            $sq=mysqli_query($conn,"SELECT DISTINCT s.subject_id,s.subject_name FROM marks m JOIN subjects s ON m.subject_id=s.subject_id WHERE m.student_id IN (SELECT student_id FROM students WHERE class_id='$class_id') ORDER BY s.subject_name ASC");
        }
    }
    while($sub=mysqli_fetch_assoc($sq))$subject_array[]=$sub;
    $class_row_info=mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT c.*, COALESCE(l.level_name,'—') as level_name
         FROM classes c LEFT JOIN levels l ON c.level_id=l.level_id
         WHERE c.class_id='$class_id' LIMIT 1"));
    $sq2=mysqli_query($conn,"SELECT * FROM students WHERE class_id='$class_id' ORDER BY fullname ASC");
    $total_students=mysqli_num_rows($sq2);
    while($stu=mysqli_fetch_assoc($sq2)){
        $xsid=$stu['student_id'];$sub_marks=[];$tot=0;$cnt2=0;
        foreach($subject_array as $sub){$xid=$sub['subject_id'];$m=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM marks WHERE student_id='$xsid' AND subject_id='$xid' AND term='$term' LIMIT 1"));if(!$m)$m=['test1'=>0,'test2'=>0,'test3'=>0,'exam'=>0,'final_mark'=>0];$sub_marks[$xid]=$m;$tot+=$m['final_mark'];$cnt2++;}
        $avg=$cnt2?round($tot/$cnt2,1):0;
        $class_rows[]=['student'=>$stu,'sub_marks'=>$sub_marks,'total'=>$tot,'average'=>$avg,'grade'=>getGrade($avg),'pass'=>$avg>=50];
    }
    usort($class_rows,fn($a,$b)=>$b['average']<=>$a['average']);
    $class_avg=$total_students?round(array_sum(array_column($class_rows,'average'))/$total_students,1):0;
}
$cur='reports.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Reports — SPMS Parent</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
<?php ob_start();include 'parent_style.css.php';echo ob_get_clean();?>
.rc{background:white;max-width:100%;padding:28px;border:3px solid #1e3a8a;font-size:12px;color:#0f172a;border-radius:4px;}
.rc *{color:inherit;}
.rc table{width:100%;border-collapse:collapse;}
.rc th{background:#1e3a8a;color:white!important;padding:7px 5px;border:1px solid #374151;font-size:11px;text-align:center;}
.th2{background:#1d4ed8!important;color:white!important;}.th3{background:#1e40af!important;font-size:9px;color:white!important;}
.rc td{padding:6px 5px;border:1px solid #9ca3af;text-align:center;vertical-align:middle;color:#1e293b;}
.rc td.subj{text-align:left;font-weight:600;padding-left:8px;color:#1e293b;}
.sum-row{background:#eff6ff;font-weight:700;color:#1e3a8a!important;}
.sum-row td{color:#1e3a8a!important;}
.final-row td{background:#1e3a8a;color:white!important;font-weight:700;}
.ga{color:#15803d!important;font-weight:700;}.gb{color:#2563eb!important;font-weight:700;}
.gc{color:#d97706!important;font-weight:700;}.gd{color:#ea580c!important;font-weight:700;}.gf{color:#dc2626!important;font-weight:700;}
.gbadge{display:inline-block;padding:3px 9px;border-radius:20px;font-weight:700;font-size:11px;}
.rtable{width:100%;border-collapse:collapse;font-size:11px;}
.rtable th{background:#1e3a8a;color:white!important;padding:8px 6px;border:1px solid #374151;text-align:center;}
.rtable th.sub-hdr{background:#1d4ed8!important;color:white!important;}.rtable th.sub-col{background:#1e40af!important;font-size:9px;color:white!important;}
.rtable td{padding:7px 6px;border:1px solid #cbd5e1;text-align:center;vertical-align:middle;color:#1e293b;}
.rtable td.sname{text-align:left;font-weight:600;background:#f8fafc;padding-left:10px;min-width:160px;color:#1e293b;}
.rtable tbody tr:nth-child(even) td{background:#f8faff;color:#1e293b;}
.rtable tfoot td{background:#eff6ff;font-weight:700;border:1px solid #bfdbfe;color:#1e3a8a!important;}

/* Screen wrapper for report card */
.rc-wrapper{background:#1a1a2e;border:1px solid #252545;border-radius:18px;padding:20px;margin-top:4px;}
@media print{
  .no-print{display:none!important;}
  #sb,#topbar{display:none!important;}
  #main{margin-left:0!important;width:100%!important;}
  .rc,.rc table,.rtable{border-color:#000;}
  .rc th,.rc td,.rtable th,.rtable td{font-size:9px;padding:4px 3px;}
}
</style>
</head>
<body>
<?php include 'parent_sidebar.php';?>
<div id="main">
<div id="topbar">
  <div style="display:flex;align-items:center;gap:12px">
    <button onclick="document.getElementById('sb').classList.toggle('open')" style="background:none;border:none;color:rgba(255,255,255,.5);font-size:18px;cursor:pointer" class="mob-menu-btn"><i class="fa fa-bars"></i></button>
    <span style="font-weight:800;color:#a78bfa;font-size:15px">SPMS</span>
    <span style="color:rgba(255,255,255,.3);font-size:12px">· Reports</span>
  </div>
  <div>
    <?php if(($mode==='student'&&$student)||($mode==='class'&&$class_rows)):?>
    <button onclick="window.print()" style="background:linear-gradient(135deg,#16a34a,#22c55e);color:white;border:none;padding:8px 18px;border-radius:12px;font-weight:700;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
      <i class="fa fa-print"></i> Print Report
    </button>
    <?php endif;?>
  </div>
</div>
<div class="page-content">

<!-- MODE SELECTOR -->
<div class="no-print" style="margin-bottom:20px">
  <h2 style="color:white;font-size:20px;font-weight:900;margin:0 0 6px">📊 Get Report</h2>
  <p style="color:rgba(255,255,255,.4);font-size:13px;margin:0 0 16px">Choose the type of report to generate and print</p>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;max-width:560px">
    <a href="reports.php?mode=student&class_id=<?=urlencode($class_id)?>&year=<?=urlencode($year)?>"
       style="display:block;padding:20px;border-radius:16px;text-decoration:none;border:2px solid <?=$mode==='student'?'#6366f1':'#252545'?>;background:<?=$mode==='student'?'rgba(99,102,241,.15)':'#1a1a2e'?>">
      <div style="font-size:26px;margin-bottom:8px">👤</div>
      <p style="font-weight:800;color:white;font-size:14px;margin:0 0 3px">Student Report</p>
      <p style="color:rgba(255,255,255,.4);font-size:12px;margin:0">Individual report card (term or full year)</p>
    </a>
    <a href="reports.php?mode=class&class_id=<?=urlencode($class_id)?>&year=<?=urlencode($year)?>"
       style="display:block;padding:20px;border-radius:16px;text-decoration:none;border:2px solid <?=$mode==='class'?'#6366f1':'#252545'?>;background:<?=$mode==='class'?'rgba(99,102,241,.15)':'#1a1a2e'?>">
      <div style="font-size:26px;margin-bottom:8px">👥</div>
      <p style="font-weight:800;color:white;font-size:14px;margin:0 0 3px">Class Report</p>
      <p style="color:rgba(255,255,255,.4);font-size:12px;margin:0">Full class result sheet for a term</p>
    </a>
  </div>
</div>

<!-- STUDENT FILTER -->
<?php if($mode==='student'):?>
<div class="dcard no-print" style="margin-bottom:20px">
  <h3 style="font-weight:800;font-size:14px;margin:0 0 14px;color:white">Student Report Options</h3>
  <form method="GET" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;align-items:end">
    <input type="hidden" name="mode" value="student">
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Class</label>
      <select name="class_id" class="inp" onchange="this.form.submit()">
        <option value="">-- Class --</option>
        <?php mysqli_data_seek($classes,0);while($c=mysqli_fetch_assoc($classes)):?>
        <option value="<?=$c['class_id']?>" <?=$class_id==$c['class_id']?'selected':''?>><?=htmlspecialchars($c['class_name'])?></option>
        <?php endwhile;?>
      </select>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Student</label>
      <select name="student_id" class="inp">
        <option value="">-- Select --</option>
        <?php foreach($students_list as $st):?>
        <option value="<?=$st['student_id']?>" <?=$sel_student==$st['student_id']?'selected':''?>><?=htmlspecialchars($st['fullname'])?></option>
        <?php endforeach;?>
      </select>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Report Type</label>
      <select name="report_type" class="inp" id="rtypeS" onchange="toggleTermS()">
        <option value="">-- Type --</option>
        <option value="term" <?=$report_type==='term'?'selected':''?>>Term Report</option>
        <option value="year" <?=$report_type==='year'?'selected':''?>>Full Year</option>
      </select>
    </div>
    <div id="termBoxS">
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Term</label>
      <select name="term" class="inp">
        <option value="">-- Term --</option>
        <?php foreach(['Term 1','Term 2','Term 3'] as $t):?>
        <option value="<?=$t?>" <?=$term===$t?'selected':''?>><?=$t?></option>
        <?php endforeach;?>
      </select>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Year</label>
      <input type="text" name="year" class="inp" value="<?=htmlspecialchars($year)?>" placeholder="e.g. 2026">
    </div>
    <div style="display:flex;align-items:flex-end">
      <button type="submit" class="btn-p" style="width:100%"><i class="fa fa-file-alt"></i> Generate</button>
    </div>
  </form>
</div>
<?php endif;?>

<!-- CLASS FILTER -->
<?php if($mode==='class'):?>
<div class="dcard no-print" style="margin-bottom:20px">
  <h3 style="font-weight:800;font-size:14px;margin:0 0 14px;color:white">Class Report Options</h3>
  <form method="GET" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;align-items:end">
    <input type="hidden" name="mode" value="class">
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Class</label>
      <select name="class_id" class="inp">
        <option value="">-- Select --</option>
        <?php mysqli_data_seek($classes,0);while($c=mysqli_fetch_assoc($classes)):?>
        <option value="<?=$c['class_id']?>" <?=$class_id==$c['class_id']?'selected':''?>><?=htmlspecialchars($c['class_name'])?></option>
        <?php endwhile;?>
      </select>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Term</label>
      <select name="term" class="inp">
        <option value="">-- Term --</option>
        <?php foreach(['Term 1','Term 2','Term 3'] as $t):?>
        <option value="<?=$t?>" <?=$term===$t?'selected':''?>><?=$t?></option>
        <?php endforeach;?>
      </select>
    </div>
    <div>
      <label style="color:rgba(255,255,255,.5);font-size:10px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:5px">Year</label>
      <input type="text" name="year" class="inp" value="<?=htmlspecialchars($year)?>" placeholder="e.g. 2026">
    </div>
    <div style="display:flex;align-items:flex-end">
      <button type="submit" class="btn-p" style="width:100%"><i class="fa fa-table"></i> Generate</button>
    </div>
  </form>
</div>
<?php endif;?>

<?php if($student):?>
<div class="rc-wrapper">
<div class="rc" id="reportCard">
  <div class="flex items-center justify-between border-b-4 border-blue-900 pb-4 mb-5">
    <div class="flex items-center gap-4">
      <?php if(!empty($school['school_logo'])):?>
      <img src="../../uploads/<?=htmlspecialchars($school['school_logo'])?>" class="w-20 h-20 rounded-full object-cover border-4 border-yellow-400">
      <?php endif;?>
      <div>
        <h1 class="text-4xl font-black tracking-wide text-blue-900">REPORT CARD</h1>
        <h2 class="text-xl font-bold mt-1"><?=htmlspecialchars($school['school_name']??'School Name')?></h2>
        <p class="text-gray-500 text-xs mt-1"><?=htmlspecialchars($school['school_detail']??'')?></p>
        <div class="flex flex-wrap gap-3 mt-1">
          <?php if(!empty($school['school_email'])):?><span class="text-xs text-gray-500">✉ <?=htmlspecialchars($school['school_email'])?></span><?php endif;?>
          <?php if(!empty($school['school_phone'])):?><span class="text-xs text-gray-500">📞 <?=htmlspecialchars($school['school_phone'])?></span><?php endif;?>
        </div>
      </div>
    </div>
    <div class="text-right text-sm">
      <p class="font-bold text-blue-900 text-base">Academic Year: <?=htmlspecialchars($year)?></p>
      <p class="font-semibold mt-1 text-gray-600"><?=$report_type==='year'?'Annual Report':htmlspecialchars($term)?></p>
      <p class="text-gray-400 text-xs mt-1">Generated: <?=date('d M Y')?></p>
    </div>
  </div>
  <div class="grid grid-cols-3 gap-3 mb-5 text-sm">
    <div class="border-b border-gray-400 pb-1"><b>Student Name:</b> <?=htmlspecialchars($student['fullname']??'')?></div>
    <div class="border-b border-gray-400 pb-1"><b>Gender:</b> <?=htmlspecialchars($student['gender']??'—')?></div>
    <div class="border-b border-gray-400 pb-1"><b>Student ID:</b> <?=htmlspecialchars((string)($student['student_id']??''))?></div>
    <div class="border-b border-gray-400 pb-1"><b>Class:</b> <?=htmlspecialchars($student['class_name']??'—')?></div>
    <div class="border-b border-gray-400 pb-1"><b>Level:</b> <?=htmlspecialchars($student['level_name']??'—')?></div>
    <div class="border-b border-gray-400 pb-1"><b>Year:</b> <?=htmlspecialchars($year)?></div>
  </div>

<?php if($report_type==='term'&&$term):?>
  <h3 class="font-bold text-blue-900 text-sm mb-2"><?=htmlspecialchars($term)?> Results</h3>
  <table><thead>
    <tr>
      <th rowspan="2" style="width:22%;text-align:left;padding-left:8px">Subject</th>
      <th colspan="3">Tests</th>
      <th rowspan="2">Exam</th><th rowspan="2">Total Tests</th><th rowspan="2">Final %</th><th rowspan="2">Grade</th><th rowspan="2">Remark</th>
    </tr>
    <tr>
      <th>Test 1<br><span style="font-weight:400;font-size:10px">/30</span></th>
      <th>Test 2<br><span style="font-weight:400;font-size:10px">/30</span></th>
      <th>Test 3<br><span style="font-weight:400;font-size:10px">/40</span></th>
    </tr>
  </thead><tbody>
  <?php $t_test=0;$t_final=0;$cnt=count($term_results);
  foreach($term_results as $r):$tt=$r['test1']+$r['test2']+$r['test3'];$t_test+=$tt;$t_final+=$r['final_mark'];$g=getGrade($r['final_mark']);?>
  <tr>
    <td class="subj"><?=htmlspecialchars($r['subject_name'])?></td>
    <td><?=$r['test1']?></td><td><?=$r['test2']?></td><td><?=$r['test3']?></td>
    <td><?=$r['exam']?></td><td><?=$tt?></td>
    <td class="font-bold text-blue-800"><?=$r['final_mark']?>%</td>
    <td class="<?=gradeClass($g)?>"><?=$g?></td>
    <td><?=getRemark($r['final_mark'])?></td>
  </tr>
  <?php endforeach;?>
  </tbody><tfoot><tr class="sum-row">
    <td class="subj">TOTALS</td><td colspan="4"></td><td><?=$t_test?></td>
    <td class="font-bold text-blue-900"><?=$cnt?round($t_final/$cnt,1):0?>%</td>
    <td class="<?=gradeClass(getGrade($grand_avg))?>"><?=getGrade($grand_avg)?></td>
    <td><?=getRemark($grand_avg)?></td>
  </tr></tfoot></table>
<?php endif;?>

<?php if($report_type==='year'&&$merged):?>
  <h3 class="font-bold text-blue-900 text-sm mb-2">Annual Results — All Three Terms</h3>
  <table><thead>
    <tr>
      <th rowspan="3" style="width:16%;text-align:left;padding-left:8px">Subject</th>
      <th colspan="6" class="th2">TERM 1</th><th colspan="6" class="th2">TERM 2</th><th colspan="6" class="th2">TERM 3</th>
      <th rowspan="3">Total<br>Tests</th><th rowspan="3">Total<br>Exam</th><th rowspan="3">Final<br>%</th><th rowspan="3">Grade</th>
    </tr>
    <tr><?php foreach(['T1','T2','T3'] as $x):?><th class="th3">T1</th><th class="th3">T2</th><th class="th3">T3</th><th class="th3">Exam</th><th class="th3">T.Test</th><th class="th3">%</th><?php endforeach;?></tr>
    <tr><?php foreach(['T1','T2','T3'] as $x):?><th style="background:#1e3a8a;font-size:9px">/30</th><th style="background:#1e3a8a;font-size:9px">/30</th><th style="background:#1e3a8a;font-size:9px">/40</th><th style="background:#1e3a8a;font-size:9px"></th><th style="background:#1e3a8a;font-size:9px"></th><th style="background:#1e3a8a;font-size:9px"></th><?php endforeach;?></tr>
  </thead><tbody>
  <?php $yr_t_test=0;$yr_t_exam=0;$yr_t_final=0;$yr_cnt=count($merged);
  foreach($merged as $row):
    $r1=$row['T1'];$r2=$row['T2'];$r3=$row['T3'];
    $tt1=$r1['test1']+$r1['test2']+$r1['test3'];$tt2=$r2['test1']+$r2['test2']+$r2['test3'];$tt3=$r3['test1']+$r3['test2']+$r3['test3'];
    $all_tests=$tt1+$tt2+$tt3;$all_exam=$r1['exam']+$r2['exam']+$r3['exam'];
    $avg3=round(($r1['final_mark']+$r2['final_mark']+$r3['final_mark'])/3,1);
    $yr_t_test+=$all_tests;$yr_t_exam+=$all_exam;$yr_t_final+=$avg3;$g=getGrade($avg3);?>
  <tr>
    <td class="subj"><?=htmlspecialchars($row['subject_name'])?></td>
    <td><?=$r1['test1']?></td><td><?=$r1['test2']?></td><td><?=$r1['test3']?></td><td><?=$r1['exam']?></td><td><?=$tt1?></td><td class="font-bold text-blue-700"><?=$r1['final_mark']?>%</td>
    <td><?=$r2['test1']?></td><td><?=$r2['test2']?></td><td><?=$r2['test3']?></td><td><?=$r2['exam']?></td><td><?=$tt2?></td><td class="font-bold text-blue-700"><?=$r2['final_mark']?>%</td>
    <td><?=$r3['test1']?></td><td><?=$r3['test2']?></td><td><?=$r3['test3']?></td><td><?=$r3['exam']?></td><td><?=$tt3?></td><td class="font-bold text-blue-700"><?=$r3['final_mark']?>%</td>
    <td class="font-bold"><?=$all_tests?></td><td class="font-bold"><?=$all_exam?></td>
    <td class="font-bold text-blue-900"><?=$avg3?>%</td><td class="<?=gradeClass($g)?>"><?=$g?></td>
  </tr>
  <?php endforeach;?>
  </tbody><tfoot><tr class="final-row">
    <td style="text-align:left;padding-left:8px">GRAND TOTAL</td><td colspan="18"></td>
    <td><?=$yr_t_test?></td><td><?=$yr_t_exam?></td>
    <td><?=$yr_cnt?round($yr_t_final/$yr_cnt,1):0?>%</td><td><?=getGrade($grand_avg)?></td>
  </tr></tfoot></table>
<?php endif;?>

  <div class="grid grid-cols-4 gap-4 mt-6">
    <div class="bg-blue-50 rounded-xl p-4 text-center border border-blue-200"><p class="text-xs text-gray-500">Average</p><p class="text-3xl font-black text-blue-800 mt-1"><?=$grand_avg?>%</p></div>
    <div class="bg-green-50 rounded-xl p-4 text-center border border-green-200"><p class="text-xs text-gray-500">Overall Grade</p><p class="text-3xl font-black text-green-700 mt-1"><?=getGrade($grand_avg)?></p></div>
    <div class="bg-yellow-50 rounded-xl p-4 text-center border border-yellow-200"><p class="text-xs text-gray-500">Remark</p><p class="text-xl font-black text-yellow-700 mt-1"><?=getRemark($grand_avg)?></p></div>
    <div class="bg-purple-50 rounded-xl p-4 text-center border border-purple-200"><p class="text-xs text-gray-500">Report Type</p><p class="text-xl font-black text-purple-700 mt-1"><?=$report_type==='year'?'Annual':htmlspecialchars($term)?></p></div>
  </div>
  <div class="grid grid-cols-3 gap-4 mt-6">
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Days Present</p><p class="text-2xl font-bold">____</p></div>
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Days Absent</p><p class="text-2xl font-bold">____</p></div>
    <div class="border rounded-xl p-4"><p class="text-xs text-gray-500 mb-2">Attendance %</p><p class="text-2xl font-bold">____</p></div>
  </div>
  <div class="mt-6"><h3 class="font-bold text-sm mb-3">Teacher Remarks</h3>
    <div class="border-b border-black h-8 mb-4"></div><div class="border-b border-black h-8 mb-4"></div><div class="border-b border-black h-8"></div>
  </div>
  <div class="grid grid-cols-3 gap-10 mt-10">
    <div><p class="font-bold text-sm mb-8">Class Teacher Signature</p><div class="border-b-2 border-black"></div></div>
    <div><p class="font-bold text-sm mb-8">Head Teacher Signature</p><div class="border-b-2 border-black"></div></div>
    <div><p class="font-bold text-sm mb-8">School Stamp</p><div class="border-b-2 border-black"></div></div>
  </div>
</div><!-- end .rc -->
</div><!-- end .rc-wrapper -->
<?php elseif($mode==='student'&&$sel_student&&!$student):?>
<div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center text-red-700">Student not found. Please check the selection.</div>
<?php endif;?>

<?php if($mode==='class'&&!empty($class_rows)):?>
<div class="rc-wrapper">
<div class="rc" id="classReport">
  <div style="text-align:center;border-bottom:3px solid #1e3a8a;padding-bottom:14px;margin-bottom:14px">
    <?php if(!empty($school['school_logo'])):?><img src="../../uploads/<?=htmlspecialchars($school['school_logo'])?>" style="width:70px;height:70px;border-radius:50%;object-fit:cover;border:3px solid #dbeafe;display:block;margin:0 auto 8px"><?php endif;?>
    <div style="font-size:22px;font-weight:900;color:#1e3a8a;text-transform:uppercase"><?=htmlspecialchars($school['school_name']??'SCHOOL NAME')?></div>
    <div style="font-size:11px;color:#64748b;margin-top:2px"><?=htmlspecialchars($school['school_detail']??'')?></div>
    <div style="font-size:11px;color:#475569;display:flex;gap:14px;justify-content:center;margin-top:3px;flex-wrap:wrap">
      <?php if(!empty($school['school_email'])):?><span>✉ <?=htmlspecialchars($school['school_email'])?></span><?php endif;?>
      <?php if(!empty($school['school_phone'])):?><span>📞 <?=htmlspecialchars($school['school_phone'])?></span><?php endif;?>
    </div>
    <div style="margin-top:10px;font-size:14px;font-weight:800;color:#1e3a8a;letter-spacing:2px;text-transform:uppercase">── ACADEMIC RESULT SHEET ──</div>
  </div>
  <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:14px">
    <?php foreach(['Class'=>$class_row_info['class_name']??'—','Level'=>$class_row_info['level_name']??'—','Term'=>$term,'Year'=>$year,'Students'=>$total_students] as $lbl=>$val):?>
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:8px;text-align:center">
      <div style="font-size:9px;color:#64748b;text-transform:uppercase;font-weight:600"><?=$lbl?></div>
      <div style="font-size:13px;font-weight:700;color:#0f172a;margin-top:2px"><?=htmlspecialchars((string)$val)?></div>
    </div>
    <?php endforeach;?>
  </div>
  <div style="overflow-x:auto">
  <table class="rtable">
    <thead>
      <tr>
        <th rowspan="2" style="width:22px">#</th>
        <th rowspan="2" style="text-align:left;padding-left:8px;min-width:180px">Student Name</th>
        <?php foreach($subject_array as $sub):?><th colspan="5" class="sub-hdr"><?=htmlspecialchars($sub['subject_name'])?></th><?php endforeach;?>
        <th rowspan="2">Total</th><th rowspan="2">Average</th><th rowspan="2">Grade</th><th rowspan="2">Rank</th><th rowspan="2">Decision</th>
      </tr>
      <tr><?php foreach($subject_array as $sub):?><th class="sub-col">T1<br>/30</th><th class="sub-col">T2<br>/30</th><th class="sub-col">T3<br>/40</th><th class="sub-col">Exam</th><th class="sub-col">Final%</th><?php endforeach;?></tr>
    </thead>
    <tbody>
    <?php foreach($class_rows as $rank=>$row):$g=$row['grade'];[$gbg,$gfg]=grColorR($g);?>
    <tr>
      <td style="color:#94a3b8;font-size:10px"><?=$rank+1?></td>
      <td class="sname"><?=htmlspecialchars($row['student']['fullname'])?></td>
      <?php foreach($subject_array as $sub):$m=$row['sub_marks'][$sub['subject_id']];?>
      <td><?=$m['test1']?></td><td><?=$m['test2']?></td><td><?=$m['test3']?></td><td><?=$m['exam']?></td>
      <td style="font-weight:700;color:#1d4ed8"><?=$m['final_mark']?>%</td>
      <?php endforeach;?>
      <td style="font-weight:700;color:#2563eb"><?=$row['total']?></td>
      <td style="font-weight:800;color:#7c3aed"><?=$row['average']?>%</td>
      <td><span class="gbadge" style="background:<?=$gbg?>;color:<?=$gfg?>"><?=$g?></span></td>
      <td style="font-weight:700;color:#854d0e;background:#fef9c3"><?=$rank+1?></td>
      <td><?php if($row['pass']):?><span class="gbadge" style="background:#dcfce7;color:#166534">PASS</span><?php else:?><span class="gbadge" style="background:#fee2e2;color:#dc2626">FAIL</span><?php endif;?></td>
    </tr>
    <?php endforeach;?>
    </tbody>
    <tfoot><tr style="background:#eff6ff;font-weight:700">
      <td colspan="2" style="text-align:right;padding-right:8px;border:1px solid #bfdbfe;color:#1e3a8a;font-weight:700">CLASS AVERAGE</td>
      <?php foreach($subject_array as $sub):$sf=array_map(fn($r)=>$r['sub_marks'][$sub['subject_id']]['final_mark'],$class_rows);$sa=$total_students?round(array_sum($sf)/$total_students,1):0;?>
      <td colspan="4" style="border:1px solid #bfdbfe"></td><td style="font-weight:800;color:#7c3aed;border:1px solid #bfdbfe"><?=$sa?>%</td>
      <?php endforeach;?>
      <td style="border:1px solid #bfdbfe"></td>
      <td style="font-weight:800;color:#7c3aed;border:1px solid #bfdbfe"><?=$class_avg?>%</td>
      <?php [$gbg,$gfg]=grColorR(getGrade($class_avg));?>
      <td style="border:1px solid #bfdbfe"><span class="gbadge" style="background:<?=$gbg?>;color:<?=$gfg?>"><?=getGrade($class_avg)?></span></td>
      <td colspan="2" style="border:1px solid #bfdbfe"></td>
    </tr></tfoot>
  </table></div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:18px">
    <div style="background:#dcfce7;border-radius:12px;padding:14px;text-align:center"><div style="font-size:9px;color:#166534;text-transform:uppercase;font-weight:700;letter-spacing:1px">Promoted</div><div style="font-size:28px;font-weight:900;color:#15803d"><?=count(array_filter($class_rows,fn($r)=>$r['pass']))?></div></div>
    <div style="background:#fee2e2;border-radius:12px;padding:14px;text-align:center"><div style="font-size:9px;color:#dc2626;text-transform:uppercase;font-weight:700;letter-spacing:1px">Failed</div><div style="font-size:28px;font-weight:900;color:#dc2626"><?=count(array_filter($class_rows,fn($r)=>!$r['pass']))?></div></div>
    <div style="background:#dbeafe;border-radius:12px;padding:14px;text-align:center"><div style="font-size:9px;color:#1d4ed8;text-transform:uppercase;font-weight:700;letter-spacing:1px">Total</div><div style="font-size:28px;font-weight:900;color:#1d4ed8"><?=$total_students?></div></div>
    <div style="background:#ede9fe;border-radius:12px;padding:14px;text-align:center"><div style="font-size:9px;color:#7c3aed;text-transform:uppercase;font-weight:700;letter-spacing:1px">Class Avg</div><div style="font-size:28px;font-weight:900;color:#7c3aed"><?=$class_avg?>%</div></div>
  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:30px;margin-top:24px">
    <?php foreach(['Class Teacher','Head Teacher','School Stamp'] as $s):?><div><div style="font-size:11px;font-weight:700;margin-bottom:22px"><?=$s?></div><div style="border-bottom:2px solid #000"></div></div><?php endforeach;?>
  </div>
  <div style="text-align:center;margin-top:12px;font-size:10px;color:#94a3b8;border-top:1px solid #e2e8f0;padding-top:8px">Generated: <?=date('d M Y H:i')?> · <?=htmlspecialchars($school['school_name']??'')?></div>
</div><!-- end .rc -->
</div><!-- end .rc-wrapper -->
<?php elseif($mode==='class'&&$class_id&&$term&&$year):?>
<div class="dcard" style="text-align:center;padding:40px"><div style="font-size:40px;margin-bottom:10px">👥</div><p style="color:rgba(255,255,255,.4)">No students found in this class.</p></div>
<?php endif;?>

</div><!-- page-content -->
<div style="background:#12122a;border-top:1px solid #1e1e3f;padding:12px 24px;text-align:center;color:rgba(255,255,255,.2);font-size:12px">
  © <?=date('Y')?> SPMS · School Parent Management System
</div>
</div><!-- main -->
</div><!-- flex -->
<script>
function toggleTermS(){var t=document.getElementById('rtypeS');if(t)document.getElementById('termBoxS').style.opacity=(t.value==='year')?'0.4':'1';}
if(document.getElementById('rtypeS'))toggleTermS();
</script>
</body>
</html>
