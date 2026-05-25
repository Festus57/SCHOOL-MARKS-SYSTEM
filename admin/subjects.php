<?php
include '../includes/connection.php';

/* DELETE SUBJECT */
if(isset($_POST['delete'])){

    $id = $_POST['subject_id'];

    mysqli_query($conn,
    "DELETE FROM subjects
    WHERE subject_id='$id'");

    header("Location: subjects.php");
    exit();
}

/* SAVE SUBJECT */
if(isset($_POST['save'])){

    $subject = trim($_POST['subject']);

    mysqli_query($conn,
    "INSERT INTO subjects(subject_name)
    VALUES('$subject')");

    header("Location: subjects.php");
    exit();
}

/* LOAD EDIT */
$edit = null;

if(isset($_POST['edit'])){

    $id = $_POST['subject_id'];

    $query = mysqli_query($conn,
    "SELECT * FROM subjects
    WHERE subject_id='$id'");

    $edit = mysqli_fetch_assoc($query);
}

/* UPDATE */
if(isset($_POST['update'])){

    $id = $_POST['subject_id'];
    $subject = trim($_POST['subject']);

    mysqli_query($conn,
    "UPDATE subjects SET
    subject_name='$subject'
    WHERE subject_id='$id'");

    header("Location: subjects.php");
    exit();
}

/* LOAD SUBJECTS */
$subjects = mysqli_query($conn,
"SELECT * FROM subjects
ORDER BY subject_id DESC");

/* IMPORTANT */
include 'layout.php';
?>
<div class="card">

    <!-- HEADER -->

    <div class="flex justify-between items-center mb-7">

        <div>

            <h1 class="text-2xl font-semibold text-blue-900">
                Manage Subjects
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Add, edit and delete school subjects
            </p>

        </div>

    </div>

    <!-- FORM -->

    <form method="POST"
          class="flex flex-col md:flex-row gap-3 mb-8">

        <?php if($edit){ ?>

        <input type="hidden"
               name="subject_id"
               value="<?= $edit['subject_id']; ?>">

        <?php } ?>

        <input type="text"
               name="subject"
               placeholder="Enter Subject Name"
               value="<?= $edit['subject_name'] ?? ''; ?>"
               class="w-full border border-gray-200 bg-gray-100 p-3 rounded-2xl text-sm outline-none focus:border-blue-500 focus:bg-white transition"
               required>

        <?php if($edit){ ?>

        <button type="submit"
                name="update"
                class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-2xl text-sm transition">

            Update Subject

        </button>

        <?php } else { ?>

        <button type="submit"
                name="save"
                class="bg-blue-800 hover:bg-blue-900 text-white px-7 py-1 rounded-2xl text-sm transition">

            Add Subject

        </button>

        <?php } ?>

    </form>

    <!-- TABLE -->

    <div class="overflow-auto rounded-2xl border border-gray-100">

        <table class="w-full">

            <thead>

                <tr class="bg-blue-50 text-blue-900">

                    <th class="p-4 text-left text-sm font-semibold">
                        ID
                    </th>

                    <th class="p-4 text-left text-sm font-semibold">
                        Subject Name
                    </th>

                    <th class="p-4 text-left text-sm font-semibold">
                        Edit
                    </th>

                    <th class="p-4 text-left text-sm font-semibold">
                        Delete
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php while($row = mysqli_fetch_assoc($subjects)){ ?>

                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                    <!-- ID -->

                    <td class="p-4 text-gray-600 text-sm">
                        <?= $row['subject_id']; ?>
                    </td>

                    <!-- NAME -->

                    <td class="p-4 font-medium text-gray-800 text-sm">
                        <?= $row['subject_name']; ?>
                    </td>

                    <!-- EDIT -->

                    <td class="p-4">

                        <form method="POST">

                            <input type="hidden"
                                   name="subject_id"
                                   value="<?= $row['subject_id']; ?>">

                            <button type="submit"
                                    name="edit"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-xs transition">

                                Edit

                            </button>

                        </form>

                    </td>

                    <!-- DELETE -->

                    <td class="p-4">

                        <form method="POST"
                              onsubmit="return confirm('Delete this subject?')">

                            <input type="hidden"
                                   name="subject_id"
                                   value="<?= $row['subject_id']; ?>">

                            <button type="submit"
                                    name="delete"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs transition">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>