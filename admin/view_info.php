<?php
include 'layout.php';
include '../includes/connection.php';

$student_id = $_GET['id'] ?? '';

if(empty($student_id)){
    echo "<div class='p-6 text-red-600 font-bold'>Invalid Student ID.</div>";
    include 'footer.php';
    exit();
}

// Fetch all info from students, classes, and levels tables
$query = mysqli_query($conn,
    "SELECT students.*, classes.class_name, levels.level_name 
     FROM students 
     LEFT JOIN classes ON students.class_id = classes.class_id
     LEFT JOIN levels ON students.level_id = levels.level_id
     WHERE student_id='$student_id'"
);

$student = mysqli_fetch_assoc($query);

if(!$student){
    echo "<div class='p-6 text-red-600 font-bold'>Student not found.</div>";
    include 'footer.php';
    exit();
}
?>

<div class="p-4 md:p-8 max-w-7xl mx-auto">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-[#1a0563] to-indigo-800 rounded-3xl p-8 md:p-10 text-white mb-8 shadow-xl flex flex-col md:flex-row md:items-center gap-6 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mt-20 -mr-20 blur-2xl"></div>
        
        <div class="w-24 h-24 bg-white/10 rounded-full flex items-center justify-center text-5xl font-bold border-4 border-white/20 backdrop-blur-md relative z-10">
            <?= strtoupper(substr($student['fullname'], 0, 1)) ?>
        </div>
        
        <div class="relative z-10">
            <h1 class="text-3xl md:text-5xl font-black mb-2 tracking-tight"><?= htmlspecialchars($student['fullname']) ?></h1>
            <div class="flex items-center gap-3">
                <span class="bg-white/20 px-4 py-1.5 rounded-full font-mono font-bold text-sm shadow-sm backdrop-blur-sm">
                    <?= htmlspecialchars($student['student_code'] ?? 'N/A') ?>
                </span>
                <span class="text-blue-200 text-sm font-medium">Student Profile</span>
            </div>
        </div>
    </div>

    <!-- Info Grid Layout -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- Left Side: Main Details -->
        <div class="xl:col-span-2 space-y-8">
            
            <!-- Academic Profile -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 relative overflow-hidden hover:shadow-md transition">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-10 -mt-10 blur-xl"></div>
                <h2 class="text-xl font-bold text-[#1a0563] mb-8 flex items-center gap-3 relative z-10">
                    <span class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600"><i class="fa fa-graduation-cap"></i></span> 
                    Academic Profile
                </h2>
                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 relative z-10">
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Class</p>
                        <p class="font-semibold text-gray-800 text-lg"><?= htmlspecialchars($student['class_name'] ?? '—') ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Level</p>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold"><?= htmlspecialchars($student['level_name'] ?? '—') ?></span>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Academic Year</p>
                        <p class="font-semibold text-gray-800 text-lg"><?= htmlspecialchars($student['academic_year'] ?? '—') ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Enrollment</p>
                        <p class="font-semibold text-gray-800 text-lg"><?= htmlspecialchars($student['enrollment_year'] ?? '—') ?></p>
                    </div>
                </div>
            </div>

            <!-- Personal Info -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 relative hover:shadow-md transition">
                <h2 class="text-xl font-bold text-[#1a0563] mb-8 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600"><i class="fa fa-user"></i></span> 
                    Personal Details
                </h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Gender</p>
                        <p class="font-semibold text-gray-800 text-lg"><?= htmlspecialchars($student['gender'] ?? '—') ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Date of Birth</p>
                        <p class="font-semibold text-gray-800 text-lg"><?= empty($student['dob']) ? '—' : date('d M Y', strtotime($student['dob'])) ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Location Details -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 relative hover:shadow-md transition">
                <h2 class="text-xl font-bold text-[#1a0563] mb-8 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600"><i class="fa fa-map-marker-alt"></i></span> 
                    Address Location
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Country</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['country'] ?? '—') ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Province</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['province'] ?? '—') ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">District</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['district'] ?? '—') ?></p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Sector</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['sector'] ?? '—') ?></p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Cell</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['cell'] ?? '—') ?></p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <p class="text-[11px] text-gray-400 uppercase font-extrabold tracking-widest mb-1.5">Village</p>
                        <p class="font-semibold text-gray-800 text-base"><?= htmlspecialchars($student['village'] ?? '—') ?></p>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Right Side: Parents & Actions -->
        <div class="space-y-8">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <h2 class="text-xl font-bold text-[#1a0563] mb-8 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600"><i class="fa fa-users"></i></span> 
                    Guardians
                </h2>
                
                <!-- Father -->
                <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-6 mb-6">
                    <p class="text-[10px] font-extrabold text-blue-800 uppercase tracking-widest mb-4 bg-blue-200/50 inline-block px-3 py-1 rounded-full">Father / Guardian</p>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[11px] text-gray-500 font-bold uppercase mb-1">Name</p>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($student['father_name'] ?? '—') ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-500 font-bold uppercase mb-1">Phone Number</p>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($student['father_phone'] ?? '—') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Mother -->
                <div class="bg-pink-50/70 border border-pink-100 rounded-2xl p-6">
                    <p class="text-[10px] font-extrabold text-pink-700 uppercase tracking-widest mb-4 bg-pink-200/50 inline-block px-3 py-1 rounded-full">Mother / Guardian</p>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[11px] text-gray-500 font-bold uppercase mb-1">Name</p>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($student['mother_name'] ?? '—') ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-500 font-bold uppercase mb-1">Phone Number</p>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($student['mother_phone'] ?? '—') ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="flex flex-col gap-3">
                <a href="students.php?edit_id=<?= $student['student_id'] ?>" class="w-full bg-[#1a0563] hover:bg-blue-900 text-white font-bold py-4 rounded-2xl text-center transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fa fa-edit mr-2"></i> Edit Student
                </a>
                <a href="javascript:history.back()" class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-bold py-4 rounded-2xl text-center transition shadow-sm">
                    <i class="fa fa-arrow-left mr-2"></i> Go Back
                </a>
            </div>

        </div>
        
    </div>
</div>

<?php include 'footer.php'; ?>
