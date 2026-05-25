<?php
include 'layout.php';
include '../includes/connection.php';

/* =========================
   SAVE CLASS
========================= */

if(isset($_POST['save'])){

    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $level_id = $_POST['level_id'];
    $academic_year = $_POST['academic_year'];

    $check = mysqli_query($conn,

    "SELECT * FROM classes

    WHERE class_name='$class_name'
    AND level_id='$level_id'
    AND academic_year='$academic_year'
    ");

    if(mysqli_num_rows($check) > 0){

        echo "
        <script>
        alert('Class already exists in this year');
        </script>
        ";

    }else{

        mysqli_query($conn,

        "INSERT INTO classes(

        class_name,
        level_id,
        academic_year

        )

        VALUES(

        '$class_name',
        '$level_id',
        '$academic_year'

        )");

        echo "
        <script>
        alert('Class Created Successfully');
        window.location='classes.php';
        </script>
        ";
    }
}

/* =========================
   SEARCH
========================= */

$search = $_GET['search'] ?? '';

/* =========================
   LOAD LEVELS
========================= */

$levels = mysqli_query($conn,
"SELECT * FROM levels
ORDER BY level_name ASC");

/* =========================
   LOAD CLASSES
========================= */

$classes = mysqli_query($conn,

"SELECT classes.*,
levels.level_name

FROM classes

JOIN levels
ON classes.level_id = levels.level_id

WHERE
classes.class_name LIKE '%$search%'
OR levels.level_name LIKE '%$search%'
OR classes.academic_year LIKE '%$search%'

ORDER BY classes.academic_year DESC,
classes.class_name ASC
");
?>

<div class="p-4 md:p-8">

    <!-- HEADER -->

    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-6 md:p-8 text-white mb-8 shadow-lg">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h1 class="text-3xl md:text-4xl font-black">
                    Manage Classes
                </h1>

                <p class="text-blue-100 mt-2">
                    Create classes according to academic year and level
                </p>

            </div>

            <div class="bg-white/20 backdrop-blur-lg px-5 py-3 rounded-2xl">

                <h1 class="text-sm text-blue-100">
                    Total Classes
                </h1>

                <h2 class="text-3xl font-bold">

                    <?php echo mysqli_num_rows($classes); ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- CREATE CLASS -->

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8 mb-8">

        <div class="mb-6">

            <h1 class="text-2xl font-bold text-blue-900">
                Create New Class
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Add class with level and academic year
            </p>

        </div>

        <form method="POST"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- CLASS -->

            <div>

                <label class="text-sm font-semibold text-gray-700 block mb-2">

                    Class Name

                </label>

                <input type="text"
                       name="class_name"
                       placeholder="Example: SODB"
                       class="w-full border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300"
                       required>

            </div>

            <!-- LEVEL -->

            <div>

                <label class="text-sm font-semibold text-gray-700 block mb-2">

                    Level

                </label>

                <select name="level_id"
                        class="w-full border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300"
                        required>

                    <option value="">
                        Select Level
                    </option>

                    <?php while($level = mysqli_fetch_assoc($levels)){ ?>

                    <option value="<?= $level['level_id'] ?>">

                        <?= $level['level_name'] ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- YEAR -->

            <div>

                <label class="text-sm font-semibold text-gray-700 block mb-2">

                    Academic Year

                </label>

                <input type="text"
                       name="academic_year"
                       placeholder="2026"
                       class="w-full border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300"
                       required>

            </div>

            <!-- BUTTON -->

            <div class="flex items-end">

                <button type="submit"
                        name="save"
                        class="w-full bg-blue-800 hover:bg-blue-900 text-white p-3 rounded-2xl font-semibold transition duration-300 shadow-lg">

                    Create Class

                </button>

            </div>

        </form>

    </div>

    <!-- SEARCH -->

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 mb-8">

        <form method="GET"
              class="flex flex-col md:flex-row gap-4">

            <input type="text"
                   name="search"
                   value="<?= $search ?>"
                   placeholder="Search class, level or year..."
                   class="flex-1 border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300">

            <button class="bg-blue-800 hover:bg-blue-900 text-white px-8 py-3 rounded-2xl font-semibold">

                Search

            </button>

        </form>

    </div>

    <!-- CLASS TABLE -->

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-auto">

            <table class="w-full min-w-[900px]">

                <thead>

                    <tr class="bg-blue-900 text-white">

                        <th class="p-4 text-left text-white">
                            ID
                        </th>

                        <th class="p-4 text-left text-white">
                            Class
                        </th>

                        <th class="p-4 text-left text-white">
                            Level
                        </th>

                        <th class="p-4 text-left text-white">
                            Academic Year
                        </th>

                        <th class="p-4 text-center text-white">
                            Edit
                        </th>

                        <th class="p-4 text-center text-white">
                            Delete
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    while($row = mysqli_fetch_assoc($classes)){
                    ?>

                    <tr class="border-b hover:bg-blue-50 transition">

                        <!-- ID -->

                        <td class="p-4 font-semibold text-gray-700">

                            <?= $row['class_id'] ?>

                        </td>

                        <!-- CLASS -->

                        <td class="p-4">

                            <div class="font-bold text-blue-900 text-lg">

                                <?= $row['class_name'] ?>

                            </div>

                        </td>

                        <!-- LEVEL -->

                        <td class="p-4">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                <?= $row['level_name'] ?>

                            </span>

                        </td>

                        <!-- YEAR -->

                        <td class="p-4">

                            <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold">

                                <?= $row['academic_year'] ?>

                            </span>

                        </td>

                        <!-- EDIT -->

                        <td class="p-4 text-center">

                            <a href="edit_class.php?id=<?= $row['class_id'] ?>"
                               class="bg-blue-100 hover:bg-blue-200 text-blue-800 px-5 py-2 rounded-xl text-sm font-semibold transition">

                                Edit

                            </a>

                        </td>

                        <!-- DELETE -->

                        <td class="p-4 text-center">

                            <a href="delete_class.php?id=<?= $row['class_id'] ?>"
                               onclick="return confirm('Delete this class?')"
                               class="bg-red-100 hover:bg-red-200 text-red-700 px-5 py-2 rounded-xl text-sm font-semibold transition">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include 'footer.php';
?>