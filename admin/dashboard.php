<?php
include 'layout.php';
include '../includes/connection.php';

/* TOTAL COUNTS */

$students = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM students"));

$teachers = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM teachers"));

$subjects = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM subjects"));

$classes = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM classes"));

$levels = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM levels"));

$assignments = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM teacher_subjects"));
?>

<style>

.dashboard-card{
    position:relative;
    overflow:hidden;
    border-radius:28px;
    padding:28px;
    transition:0.4s;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

.dashboard-card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 40px rgba(0,0,0,0.12);
}

.dashboard-icon{
    width:70px;
    height:70px;
    border-radius:22px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
}

.quick-btn{
    padding:14px 20px;
    border-radius:18px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:10px;
}

.quick-btn:hover{
    transform:translateY(-3px);
}

.wave{
    position:absolute;
    right:-20px;
    bottom:-20px;
    width:120px;
    height:120px;
    border-radius:50%;
    opacity:0.1;
}

</style>

<div class="space-y-8">

    <!-- TOP HEADER -->

    <div class="bg-gradient-to-r from-blue-900 via-blue-700 to-indigo-700 rounded-[30px] p-8 shadow-xl text-white relative overflow-hidden">

        <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mt-20 -mr-20"></div>

        <div class="absolute bottom-0 left-0 w-52 h-52 bg-white/10 rounded-full -mb-20 -ml-20"></div>

        <div class="relative z-10">

            <h1 class="text-4xl font-bold mb-3">
                Welcome <?php echo $_SESSION['fullname']; ?> 👋
            </h1>

            <p class="text-blue-100 text-lg">
                School Marks Management Dashboard
            </p>

            <div class="mt-6 flex flex-wrap gap-4">

                <a href="students.php"
                   class="bg-white text-blue-800 hover:bg-blue-100 px-6 py-3 rounded-2xl font-semibold transition">

                    Manage Students

                </a>

                <a href="teachers.php"
                   class="bg-blue-800/40 hover:bg-blue-800/60 border border-white/20 px-6 py-3 rounded-2xl font-semibold transition">

                    Manage Teachers

                </a>

            </div>

        </div>

    </div>

    <!-- STATISTICS -->

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- STUDENTS -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-blue-600"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Students
                    </p>

                    <h1 class="text-5xl font-bold text-blue-800 mt-3">
                        <?= $students; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        Registered students
                    </p>

                </div>

                <div class="dashboard-icon bg-blue-100 text-blue-700">

                    👨‍🎓

                </div>

            </div>

        </div>

        <!-- TEACHERS -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-green-600"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Teachers
                    </p>

                    <h1 class="text-5xl font-bold text-green-700 mt-3">
                        <?= $teachers; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        Active teachers
                    </p>

                </div>

                <div class="dashboard-icon bg-green-100 text-green-700">

                    👨‍🏫

                </div>

            </div>

        </div>

        <!-- SUBJECTS -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-purple-600"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Subjects
                    </p>

                    <h1 class="text-5xl font-bold text-purple-700 mt-3">
                        <?= $subjects; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        Available subjects
                    </p>

                </div>

                <div class="dashboard-icon bg-purple-100 text-purple-700">

                    📚

                </div>

            </div>

        </div>

        <!-- CLASSES -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-red-600"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Classes
                    </p>

                    <h1 class="text-5xl font-bold text-red-700 mt-3">
                        <?= $classes; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        School classes
                    </p>

                </div>

                <div class="dashboard-icon bg-red-100 text-red-700">

                    🏫

                </div>

            </div>

        </div>

        <!-- LEVELS -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-orange-500"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Levels
                    </p>

                    <h1 class="text-5xl font-bold text-orange-600 mt-3">
                        <?= $levels; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        Education levels
                    </p>

                </div>

                <div class="dashboard-icon bg-orange-100 text-orange-600">

                    🎯

                </div>

            </div>

        </div>

        <!-- ASSIGNMENTS -->

        <div class="dashboard-card bg-white">

            <div class="wave bg-indigo-600"></div>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Teacher Assignments
                    </p>

                    <h1 class="text-5xl font-bold text-indigo-700 mt-3">
                        <?= $assignments; ?>
                    </h1>

                    <p class="text-gray-400 text-sm mt-3">
                        Subject allocations
                    </p>

                </div>

                <div class="dashboard-icon bg-indigo-100 text-indigo-700">

                    📝

                </div>

            </div>

        </div>

    </div>

    <!-- QUICK ACTIONS -->

    <div class="bg-white rounded-[30px] p-8 shadow-lg">

        <div class="flex items-center justify-between mb-8">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Quick Actions
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Fast access to management sections
                </p>

            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

            <a href="students.php"
               class="quick-btn bg-blue-50 hover:bg-blue-100 text-blue-700">

                👨‍🎓 Manage Students

            </a>

            <a href="teachers.php"
               class="quick-btn bg-green-50 hover:bg-green-100 text-green-700">

                👨‍🏫 Manage Teachers

            </a>

            <a href="subjects.php"
               class="quick-btn bg-purple-50 hover:bg-purple-100 text-purple-700">

                📚 Manage Subjects

            </a>

            <a href="assign.php"
               class="quick-btn bg-orange-50 hover:bg-orange-100 text-orange-700">

                📝 Assign Teachers

            </a>

            <a href="manage_classes.php"
               class="quick-btn bg-red-50 hover:bg-red-100 text-red-700">

                🏫 Manage Classes

            </a>

            <a href="levels.php"
               class="quick-btn bg-indigo-50 hover:bg-indigo-100 text-indigo-700">

                🎯 Manage Levels

            </a>

            <a href="results.php"
               class="quick-btn bg-pink-50 hover:bg-pink-100 text-pink-700">

                📊 Student Results

            </a>

            <a href="logout.php"
               class="quick-btn bg-gray-100 hover:bg-gray-200 text-gray-700">

                🚪 Logout

            </a>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>