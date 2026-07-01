<?php
include '../includes/connection.php';

function generateStudentCode($conn) {
    do {
        $code = 'STU' . rand(10000, 99999);
        $chk  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT student_id FROM students WHERE student_code='$code'"));
    } while ($chk);
    return $code;
}

function escF($conn,$key,$post) { return mysqli_real_escape_string($conn, trim($post[$key] ?? '')); }

if (isset($_POST['save'])) {
    $fn=$_POST['fullname']; $gen=$_POST['gender']; $cid=(int)$_POST['class_id'];
    $yr=escF($conn,'academic_year',$_POST); $ey=(int)($_POST['enrollment_year']??date('Y'));
    $dob=escF($conn,'dob',$_POST);
    $co=escF($conn,'country',$_POST)?:'Rwanda'; $pv=escF($conn,'province',$_POST);
    $di=escF($conn,'district',$_POST); $se=escF($conn,'sector',$_POST);
    $cl=escF($conn,'cell',$_POST); $vi=escF($conn,'village',$_POST);
    $fn2=escF($conn,'father_name',$_POST); $fp=escF($conn,'father_phone',$_POST);
    $mn=escF($conn,'mother_name',$_POST); $mp=escF($conn,'mother_phone',$_POST);
    $fn=mysqli_real_escape_string($conn,trim($fn));
    $cr=mysqli_fetch_assoc(mysqli_query($conn,"SELECT level_id FROM classes WHERE class_id='$cid'"));
    $lid=(int)($cr['level_id']??0);
    // Override with manually selected level if provided
    if (!empty($_POST['level_id'])) $lid=(int)$_POST['level_id'];
    $code=generateStudentCode($conn);
    mysqli_query($conn,"INSERT INTO students (student_code,fullname,gender,dob,class_id,level_id,academic_year,enrollment_year,country,province,district,sector,cell,village,father_name,father_phone,mother_name,mother_phone) VALUES ('$code','$fn','$gen','$dob','$cid','$lid','$yr','$ey','$co','$pv','$di','$se','$cl','$vi','$fn2','$fp','$mn','$mp')");
    header("Location: students.php?msg=added"); exit();
}
if (isset($_POST['delete'])) {
    mysqli_query($conn,"DELETE FROM students WHERE student_id='".(int)$_POST['student_id']."'");
    header("Location: students.php?msg=deleted"); exit();
}
$edit=null;
if (isset($_POST['edit'])) {
    $edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE student_id='".(int)$_POST['student_id']."'"));
}
if (isset($_POST['update'])) {
    $id=(int)$_POST['student_id'];
    $fn=mysqli_real_escape_string($conn,trim($_POST['fullname'])); $gen=$_POST['gender']; $cid=(int)$_POST['class_id'];
    $yr=escF($conn,'academic_year',$_POST); $ey=(int)($_POST['enrollment_year']??date('Y'));
    $dob=escF($conn,'dob',$_POST);
    $co=escF($conn,'country',$_POST)?:'Rwanda'; $pv=escF($conn,'province',$_POST);
    $di=escF($conn,'district',$_POST); $se=escF($conn,'sector',$_POST);
    $cl=escF($conn,'cell',$_POST); $vi=escF($conn,'village',$_POST);
    $fn2=escF($conn,'father_name',$_POST); $fp=escF($conn,'father_phone',$_POST);
    $mn=escF($conn,'mother_name',$_POST); $mp=escF($conn,'mother_phone',$_POST);
    $cr=mysqli_fetch_assoc(mysqli_query($conn,"SELECT level_id FROM classes WHERE class_id='$cid'"));
    $lid=(int)($cr['level_id']??0);
    if (!empty($_POST['level_id'])) $lid=(int)$_POST['level_id'];
    mysqli_query($conn,"UPDATE students SET fullname='$fn',gender='$gen',dob='$dob',class_id='$cid',level_id='$lid',academic_year='$yr',enrollment_year='$ey',country='$co',province='$pv',district='$di',sector='$se',cell='$cl',village='$vi',father_name='$fn2',father_phone='$fp',mother_name='$mn',mother_phone='$mp' WHERE student_id='$id'");
    header("Location: students.php?msg=updated"); exit();
}

$search=mysqli_real_escape_string($conn,trim($_GET['search']??''));
$students=mysqli_query($conn,"SELECT s.*,c.class_name,COALESCE(l.level_name,'—') as level_name FROM students s LEFT JOIN classes c ON s.class_id=c.class_id LEFT JOIN levels l ON s.level_id=l.level_id WHERE s.fullname LIKE '%$search%' OR s.student_code LIKE '%$search%' OR c.class_name LIKE '%$search%' OR s.district LIKE '%$search%' ORDER BY s.student_id DESC");
$total=mysqli_num_rows($students);
$classes=mysqli_query($conn,"SELECT c.*,COALESCE(l.level_name,'—') as level_name FROM classes c LEFT JOIN levels l ON c.level_id=l.level_id ORDER BY c.class_name ASC");
$levels =mysqli_query($conn,"SELECT * FROM levels ORDER BY level_name ASC");
include 'layout.php';
?>

<style>
*{font-family:'Outfit',sans-serif;}
.sinp{width:100%;padding:9px 12px;border-radius:9px;background:#f8fafc;border:1px solid #e2e8f0;outline:none;font-size:12.5px;transition:.3s;}
.sinp:focus{border-color:#2563eb;background:white;}
.slbl{display:block;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;}
.sec-hdr{font-size:11px;font-weight:800;color:#1e3a8a;text-transform:uppercase;letter-spacing:.8px;padding:10px 0 6px;border-bottom:1px solid #e2e8f0;margin:16px 0 12px;display:flex;align-items:center;gap:6px;}
.code-badge{background:#1e3a8a;color:white;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;font-family:monospace;letter-spacing:1px;}

/* Table wrapper — hide scrollbar but allow scroll */
.tbl-wrap{
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;          /* Firefox */
    -ms-overflow-style:none;       /* IE/Edge */
}
.tbl-wrap::-webkit-scrollbar{ display:none; } /* Chrome/Safari */

/* Form responsive */
@media(max-width:1024px){
    .lg\:grid-cols-4{grid-template-columns:1fr 1fr !important;}
}
@media(max-width:768px){
    .sm\:grid-cols-2{grid-template-columns:1fr 1fr !important;}
    .lg\:grid-cols-4{grid-template-columns:1fr 1fr !important;}
    /* Hide less important columns on tablet */
    .col-district,.col-father,.col-mother{ display:none; }
    .tbl-wrap table{ min-width:0 !important; }
}
@media(max-width:520px){
    .sm\:grid-cols-2,.lg\:grid-cols-4{ grid-template-columns:1fr !important; }
    /* On mobile show only essentials */
    .col-level,.col-year{ display:none; }
    .tbl-wrap table{ font-size:11px; }
    .tbl-wrap table th,.tbl-wrap table td{ padding:8px 8px !important; }
    .code-badge{ font-size:10px; padding:3px 8px; }
}
</style>

<!-- HEADER BANNER -->
<div class="bg-gradient-to-r from-blue-900 via-blue-700 to-indigo-700 rounded-3xl p-7 text-white mb-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 w-56 h-56 bg-white/10 rounded-full -mt-16 -mr-16"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black">👨‍🎓 Students Management</h1>
            <p class="text-blue-100 mt-1 text-sm">Manage students — auto-generates unique student code on registration</p>
        </div>
        <div class="bg-white/20 backdrop-blur px-6 py-4 rounded-2xl text-center">
            <p class="text-blue-100 text-xs">Total Students</p>
            <p class="text-4xl font-black"><?= $total ?></p>
        </div>
    </div>
</div>

<!-- ALERTS -->
<?php
$alerts=['added'=>['green','✅ Student added — student code generated automatically.'],
         'updated'=>['blue','✏️ Student updated successfully.'],
         'deleted'=>['red','🗑️ Student deleted.']];
if(isset($_GET['msg'])&&isset($alerts[$_GET['msg']])):
[$c,$t]=$alerts[$_GET['msg']];?>
<div class="bg-<?=$c?>-50 border border-<?=$c?>-300 text-<?=$c?>-800 p-4 rounded-2xl mb-5"><?=$t?></div>
<?php endif;?>

<!-- SEARCH -->
<div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-5">
    <form method="GET" class="flex gap-3 flex-wrap">
        <input type="text" name="search" class="sinp flex-1 min-w-48"
               placeholder="🔍 Search by name, student code, class, district..."
               value="<?=htmlspecialchars($search)?>">
        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-xl text-sm font-semibold transition">Search</button>
        <?php if($search):?><a href="students.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold transition">Clear</a><?php endif;?>
    </form>
</div>

<!-- ADD / EDIT FORM -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h2 class="text-lg font-bold text-blue-900 mb-1">
        <?=$edit?'✏️ Edit Student':'➕ Add New Student'?>
    </h2>
    <?php if(!$edit):?>
    <p class="text-xs text-gray-400 mb-5">A unique student code (STU + 5 digits) will be auto-generated when you save.</p>
    <?php else:?>
    <p class="text-xs text-gray-400 mb-5">Student Code: <span class="code-badge"><?=htmlspecialchars($edit['student_code']??'—')?></span> · This code is permanent.</p>
    <?php endif;?>

    <form method="POST" class="space-y-5">
        <?php if($edit):?><input type="hidden" name="student_id" value="<?=$edit['student_id']?>"><?php endif;?>

        <!-- PERSONAL INFO -->
        <div>
            <div class="sec-hdr">👤 Personal Information</div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 form-grid-3">
                <div><label class="slbl">Full Name *</label><input type="text" name="fullname" class="sinp" placeholder="e.g. John Doe" value="<?=htmlspecialchars($edit['fullname']??'')?>" required></div>
                <div><label class="slbl">Gender *</label>
                    <select name="gender" class="sinp" required>
                        <option value="">-- Gender --</option>
                        <option value="Male"   <?=($edit['gender']??'')==='Male'  ?'selected':''?>>Male</option>
                        <option value="Female" <?=($edit['gender']??'')==='Female'?'selected':''?>>Female</option>
                    </select>
                </div>
                <div><label class="slbl">Date of Birth</label><input type="date" name="dob" class="sinp" value="<?=htmlspecialchars($edit['dob']??'')?>"></div>
            </div>
        </div>

        <!-- ACADEMIC INFO -->
        <div>
            <div class="sec-hdr">🎓 Academic Information</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div><label class="slbl">Class *</label>
                    <select name="class_id" class="sinp" required>
                        <option value="">-- Select Class --</option>
                        <?php while($c=mysqli_fetch_assoc($classes)):?>
                        <option value="<?=$c['class_id']?>" <?=($edit['class_id']??'')==$c['class_id']?'selected':''?>><?=htmlspecialchars($c['class_name'])?> <?=$c['level_name']!=='—'?'— '.$c['level_name']:''?> <?=!empty($c['academic_year'])?'('.$c['academic_year'].')':''?></option>
                        <?php endwhile;?>
                    </select>
                </div>
                <div><label class="slbl">Level</label>
                    <select name="level_id" class="sinp">
                        <option value="">-- Select Level --</option>
                        <?php while($lv=mysqli_fetch_assoc($levels)):?>
                        <option value="<?=$lv['level_id']?>" <?=($edit['level_id']??'')==$lv['level_id']?'selected':''?>><?=htmlspecialchars($lv['level_name'])?></option>
                        <?php endwhile;?>
                    </select>
                </div>
                <div><label class="slbl">Academic Year *</label><input type="text" name="academic_year" class="sinp" placeholder="e.g. 2026-2027" value="<?=htmlspecialchars($edit['academic_year']??'')?>" required></div>
                <div><label class="slbl">Enrollment Year</label><input type="number" name="enrollment_year" class="sinp" min="2000" max="2099" placeholder="<?=date('Y')?>" value="<?=htmlspecialchars($edit['enrollment_year']??date('Y'))?>"></div>
            </div>
        </div>

        <!-- LOCATION -->
        <div>
            <div class="sec-hdr">📍 Location (Address)</div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 form-grid-3">
                <div><label class="slbl">Country</label><input type="text" name="country" class="sinp" placeholder="Rwanda" value="<?=htmlspecialchars($edit['country']??'Rwanda')?>"></div>
                <div><label class="slbl">Province</label>
                    <select name="province" class="sinp">
                        <option value="">-- Select Province --</option>
                        <?php foreach(['Kigali City','Northern Province','Southern Province','Eastern Province','Western Province'] as $pv):?>
                        <option value="<?=$pv?>" <?=($edit['province']??'')===$pv?'selected':''?>><?=$pv?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                <div><label class="slbl">District</label><input type="text" name="district" class="sinp" placeholder="e.g. Gasabo" value="<?=htmlspecialchars($edit['district']??'')?>"></div>
                <div><label class="slbl">Sector</label><input type="text" name="sector" class="sinp" placeholder="e.g. Kimironko" value="<?=htmlspecialchars($edit['sector']??'')?>"></div>
                <div><label class="slbl">Cell</label><input type="text" name="cell" class="sinp" placeholder="e.g. Bibare" value="<?=htmlspecialchars($edit['cell']??'')?>"></div>
                <div><label class="slbl">Village</label><input type="text" name="village" class="sinp" placeholder="e.g. Kagugu" value="<?=htmlspecialchars($edit['village']??'')?>"></div>
            </div>
        </div>

        <!-- PARENTS INFO -->
        <div>
            <div class="sec-hdr">👨‍👩‍👧 Parent / Guardian Information</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 form-grid-2">
                <div class="bg-blue-50 rounded-xl p-4 space-y-3">
                    <p class="text-xs font-bold text-blue-700 uppercase">Father / Guardian</p>
                    <div><label class="slbl">Father's Name</label><input type="text" name="father_name" class="sinp" placeholder="Father's full name" value="<?=htmlspecialchars($edit['father_name']??'')?>"></div>
                    <div><label class="slbl">Father's Phone</label><input type="text" name="father_phone" class="sinp" placeholder="+250 700 000 000" value="<?=htmlspecialchars($edit['father_phone']??'')?>"></div>
                </div>
                <div class="bg-pink-50 rounded-xl p-4 space-y-3">
                    <p class="text-xs font-bold text-pink-600 uppercase">Mother / Guardian</p>
                    <div><label class="slbl">Mother's Name</label><input type="text" name="mother_name" class="sinp" placeholder="Mother's full name" value="<?=htmlspecialchars($edit['mother_name']??'')?>"></div>
                    <div><label class="slbl">Mother's Phone</label><input type="text" name="mother_phone" class="sinp" placeholder="+250 700 000 000" value="<?=htmlspecialchars($edit['mother_phone']??'')?>"></div>
                </div>
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-3 flex-wrap pt-2">
            <?php if($edit):?>
            <button type="submit" name="update" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-xl font-semibold text-sm transition"><i class="fa fa-save mr-1"></i> Update Student</button>
            <a href="students.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-3 rounded-xl font-semibold text-sm transition">Cancel</a>
            <?php else:?>
            <button type="submit" name="save" class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-xl font-semibold text-sm transition"><i class="fa fa-user-plus mr-1"></i> Add Student (Auto-generate Code)</button>
            <?php endif;?>
        </div>
    </form>
</div>

<!-- STUDENTS TABLE -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between flex-wrap gap-3">
        <h2 class="text-lg font-bold text-blue-900">📋 Students List</h2>
        <span class="text-sm text-gray-400"><?=$total?> student<?=$total!=1?'s':''?></span>
    </div>
    <div class="tbl-wrap">
    <table class="w-full">
        <thead>
            <tr class="bg-blue-900 text-white text-xs">
                <th class="p-3 text-left">Code</th>
                <th class="p-3 text-left">Student</th>
                <th class="p-3 text-left">Gender</th>
                <th class="p-3 text-left">Class</th>
                <th class="p-3 text-left col-level">Level</th>
                <th class="p-3 text-left col-district">District</th>
                <th class="p-3 text-left col-father">Father</th>
                <th class="p-3 text-left col-mother">Mother</th>
                <th class="p-3 text-left col-year">Year</th>
                <th class="p-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($total>0): while($row=mysqli_fetch_assoc($students)):
            $yrsince=(int)($row['enrollment_year']??0);
            $yrsLeft=$yrsince>0?max(0,3-(date('Y')-$yrsince)):null;
        ?>
        <tr class="border-b hover:bg-blue-50 transition">
            <td class="p-3">
                <span class="code-badge"><?=htmlspecialchars($row['student_code']??'—')?></span>
                <?php if($yrsLeft!==null):?>
                <div class="text-xs mt-1 <?=$yrsLeft<=1?'text-red-500':'text-gray-400'?>"><?=$yrsLeft?> yr<?=$yrsLeft!=1?'s':''?> left</div>
                <?php endif;?>
            </td>
            <td class="p-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-700 text-white rounded-full flex items-center justify-center text-xs font-bold"><?=strtoupper(substr($row['fullname'],0,1))?></div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm"><?=htmlspecialchars($row['fullname'])?></p>
                        <?php if(!empty($row['dob'])):?><p class="text-xs text-gray-400"><?=date('d M Y',strtotime($row['dob']))?></p><?php endif;?>
                    </div>
                </div>
            </td>
            <td class="p-3"><span class="<?=$row['gender']==='Male'?'bg-blue-100 text-blue-700':'bg-pink-100 text-pink-700'?> px-2 py-0.5 rounded-full text-xs font-semibold"><?=htmlspecialchars($row['gender']??'—')?></span></td>
            <td class="p-3 text-sm font-medium text-gray-700"><?=htmlspecialchars($row['class_name']??'—')?></td>
            <td class="p-3 col-level"><span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold"><?=htmlspecialchars($row['level_name']??'—')?></span></td>
            <td class="p-3 col-district text-xs text-gray-500"><?=htmlspecialchars($row['district']??'—')?></td>
            <td class="p-3 col-father text-xs text-gray-600"><?=htmlspecialchars($row['father_name']??'—')?><?=!empty($row['father_phone'])?'<br><span class="text-gray-400">'.$row['father_phone'].'</span>':''?></td>
            <td class="p-3 col-mother text-xs text-gray-600"><?=htmlspecialchars($row['mother_name']??'—')?><?=!empty($row['mother_phone'])?'<br><span class="text-gray-400">'.$row['mother_phone'].'</span>':''?></td>
            <td class="p-3 col-year"><span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-semibold"><?=htmlspecialchars($row['academic_year']??'—')?></span></td>
            <td class="p-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <form method="POST" class="inline"><input type="hidden" name="student_id" value="<?=$row['student_id']?>">
                        <button type="submit" name="edit" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition"><i class="fa fa-edit mr-1"></i>Edit</button>
                    </form>
                    <form method="POST" class="inline" onsubmit="return confirm('Delete <?=htmlspecialchars(addslashes($row['fullname']))?> (<?=htmlspecialchars($row['student_code']??'')?>)?')">
                        <input type="hidden" name="student_id" value="<?=$row['student_id']?>">
                        <button type="submit" name="delete" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition"><i class="fa fa-trash mr-1"></i>Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endwhile; else:?>
        <tr><td colspan="10" class="text-center py-14 text-gray-400"><div class="text-5xl mb-3">👨‍🎓</div><p class="font-semibold">No students found.</p></td></tr>
        <?php endif;?>
        </tbody>
    </table>
    </div>
</div>

<?php include 'footer.php'; ?>
