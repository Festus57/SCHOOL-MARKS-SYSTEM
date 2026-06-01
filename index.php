<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        School Marks Management System
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-blue-200 min-h-screen">

    <!-- MAIN CONTAINER -->

    <div class="min-h-screen flex items-center justify-center px-4">

        <!-- CARD -->

        <div class="bg-white shadow-2xl rounded-[35px] overflow-hidden max-w-6xl w-full grid md:grid-cols-2">

            <!-- LEFT SIDE -->

            <div class="bg-blue-800 text-white p-10 flex flex-col justify-center">

                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">

                    School Marks
                    <br>
                    Management System

                </h1>

                <p class="text-blue-100 text-lg leading-relaxed mb-8">

                    Manage students, teachers, classes,
                    subjects and marks easily using one
                    powerful school system.

                </p>

                <div class="flex gap-4 flex-wrap">

                    <div class="bg-white/10 px-5 py-3 rounded-2xl">
                        📚 Students
                    </div>

                    <div class="bg-white/10 px-5 py-3 rounded-2xl">
                        👨‍🏫 Teachers
                    </div>

                    <div class="bg-white/10 px-5 py-3 rounded-2xl">
                        📝 Marks
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="p-10 md:p-14">

                <div class="text-center mb-10">

                    <h2 class="text-3xl font-bold text-gray-800 mb-3">

                        Welcome

                    </h2>

                    <p class="text-gray-500">

                        Choose your section to continue

                    </p>

                </div>

                <!-- ADMIN -->

                <a href="login.php"
                   class="group flex items-center justify-between bg-blue-700 hover:bg-blue-800 text-white rounded-3xl p-6 mb-6 transition duration-300 shadow-lg hover:scale-[1.02]">

                    <div class="flex items-center gap-4">

                        <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl">

                            👨‍💼

                        </div>

                        <div>

                            <h3 class="text-xl font-semibold">

                                Admin Panel

                            </h3>

                            <p class="text-sm text-blue-100">

                                Manage teachers, students,
                                classes and marks

                            </p>

                        </div>

                    </div>

                    <span class="text-2xl">
                        →
                    </span>

                </a>

                <!-- TEACHER -->

                <a href="teacher/login.php"
                   class="group flex items-center justify-between bg-emerald-600 hover:bg-emerald-700 text-white rounded-3xl p-6 transition duration-300 shadow-lg hover:scale-[1.02]">

                    <div class="flex items-center gap-4">

                        <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl">

                            👨‍🏫

                        </div>

                        <div>

                            <h3 class="text-xl font-semibold">

                                Teacher Panel

                            </h3>

                            <p class="text-sm text-emerald-100">

                                Manage marks and student results

                            </p>

                        </div>

                    </div>

                    <span class="text-2xl">
                        →
                    </span>

                </a>

                <!-- FOOD STOCK SYSTEM -->

                <a href="school-food-stock-management/index.php"
                   class="group flex items-center justify-between bg-green-700 hover:bg-green-800 text-white rounded-3xl p-6 mt-6 transition duration-300 shadow-lg hover:scale-[1.02]">

                    <div class="flex items-center gap-4">

                        <div class="bg-white/20 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl">

                            🍽️

                        </div>

                        <div>

                            <h3 class="text-xl font-semibold">

                                Food Stock System

                            </h3>

                            <p class="text-sm text-green-100">

                                Manage food inventory, stock &amp; suppliers

                            </p>

                        </div>

                    </div>

                    <span class="text-2xl">
                        →
                    </span>

                </a>

                <!-- FOOTER -->

                <div class="mt-10 text-center text-sm text-gray-400">

                    © <?= date('Y'); ?> School Marks Management System

                </div>

            </div>

        </div>

    </div>

</body>
</html>