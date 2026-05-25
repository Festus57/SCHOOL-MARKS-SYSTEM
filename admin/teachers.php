<?php
include '../includes/connection.php';

/* DELETE TEACHER */
if(isset($_POST['delete'])){

    $id = $_POST['teacher_id'];

    mysqli_query($conn,

    "DELETE FROM teachers
    WHERE teacher_id='$id'");

    header("Location: teachers.php");
    exit();
}

/* SAVE TEACHER */
if(isset($_POST['save'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $password =
    password_hash($_POST['password'],
    PASSWORD_DEFAULT);

    mysqli_query($conn,

    "INSERT INTO teachers(

    fullname,
    email,
    phone,
    password

    )

    VALUES(

    '$fullname',
    '$email',
    '$phone',
    '$password'

    )");

    header("Location: teachers.php");
    exit();
}

/* LOAD EDIT DATA */
$edit = null;

if(isset($_POST['edit'])){

    $edit_id = $_POST['teacher_id'];

    $edit_query = mysqli_query($conn,

    "SELECT * FROM teachers
    WHERE teacher_id='$edit_id'");

    $edit = mysqli_fetch_assoc($edit_query);
}

/* UPDATE TEACHER */
if(isset($_POST['update'])){

    $teacher_id = $_POST['teacher_id'];

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    /* PASSWORD OPTIONAL */

    if(!empty($_POST['password'])){

        $password =
        password_hash($_POST['password'],
        PASSWORD_DEFAULT);

        mysqli_query($conn,

        "UPDATE teachers SET

        fullname='$fullname',
        email='$email',
        phone='$phone',
        password='$password'

        WHERE teacher_id='$teacher_id'
        ");

    }else{

        mysqli_query($conn,

        "UPDATE teachers SET

        fullname='$fullname',
        email='$email',
        phone='$phone'

        WHERE teacher_id='$teacher_id'
        ");
    }

    header("Location: teachers.php");
    exit();
}

/* LOAD TEACHERS */
$teachers = mysqli_query($conn,
"SELECT * FROM teachers
ORDER BY teacher_id DESC");

/* IMPORTANT */
include 'layout.php';
?>

<div class="card">

    <!-- HEADER -->

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-2xl font-semibold text-blue-900">
                Manage Teachers
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Add, edit and delete teachers
            </p>

        </div>

    </div>

    <!-- FORM -->

    <form method="POST"
          class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">

        <!-- HIDDEN ID -->

        <?php if($edit){ ?>

        <input type="hidden"
               name="teacher_id"
               value="<?= $edit['teacher_id']; ?>">

        <?php } ?>

        <!-- FULLNAME -->

        <input type="text"
               name="fullname"
               placeholder="Full Name"
               value="<?= $edit['fullname'] ?? ''; ?>"
               class="border border-gray-200 bg-gray-100 p-3 rounded-xl outline-none focus:border-blue-500"
               required>

        <!-- EMAIL -->

        <input type="email"
               name="email"
               placeholder="Email"
               value="<?= $edit['email'] ?? ''; ?>"
               class="border border-gray-200 bg-gray-100 p-3 rounded-xl outline-none focus:border-blue-500"
               required>

        <!-- PHONE -->

        <input type="text"
               name="phone"
               placeholder="Phone"
               value="<?= $edit['phone'] ?? ''; ?>"
               class="border border-gray-200 bg-gray-100 p-3 rounded-xl outline-none focus:border-blue-500"
               required>

        <!-- PASSWORD -->

        <input type="password"
               name="password"
               placeholder="<?php if($edit){ echo 'New Password (Optional)'; } else { echo 'Password'; } ?>"
               class="border border-gray-200 bg-gray-100 p-3 rounded-xl outline-none focus:border-blue-500"
               <?php if(!$edit){ ?> required <?php } ?>>

        <!-- BUTTON -->

        <?php if($edit){ ?>

        <button type="submit"
                name="update"
                class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm transition">

            Update Teacher

        </button>

        <?php } else { ?>

        <button type="submit"
                name="save"
                class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-xl text-sm transition">

            Add Teacher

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
                        Full Name
                    </th>

                    <th class="p-4 text-left text-sm font-semibold">
                        Email
                    </th>

                    <th class="p-4 text-left text-sm font-semibold">
                        Phone
                    </th>

                    <th class="p-4 text-center text-sm font-semibold">
                        Edit
                    </th>

                    <th class="p-4 text-center text-sm font-semibold">
                        Delete
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php while($row = mysqli_fetch_assoc($teachers)){ ?>

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- ID -->

                    <td class="p-4 text-gray-700">

                        <?= $row['teacher_id']; ?>

                    </td>

                    <!-- NAME -->

                    <td class="p-4 font-medium text-gray-800">

                        <?= $row['fullname']; ?>

                    </td>

                    <!-- EMAIL -->

                    <td class="p-4 text-gray-600">

                        <?= $row['email']; ?>

                    </td>

                    <!-- PHONE -->

                    <td class="p-4 text-gray-600">

                        <?= $row['phone']; ?>

                    </td>

                    <!-- EDIT -->

                    <td class="p-4 text-center">

                        <form method="POST">

                            <input type="hidden"
                                   name="teacher_id"
                                   value="<?= $row['teacher_id']; ?>">

                            <button type="submit"
                                    name="edit"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-xs transition">

                                Edit

                            </button>

                        </form>

                    </td>

                    <!-- DELETE -->

                    <td class="p-4 text-center">

                        <form method="POST"
                              onsubmit="return confirm('Delete this teacher?')">

                            <input type="hidden"
                                   name="teacher_id"
                                   value="<?= $row['teacher_id']; ?>">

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