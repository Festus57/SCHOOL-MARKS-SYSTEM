<?php
include 'layout.php';
include '../includes/connection.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM classes WHERE class_id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $class = $_POST['class'];

    mysqli_query($conn,
    "UPDATE classes
    SET class_name='$class'
    WHERE class_id='$id'");

    header("Location: classes.php");
}
?>

<div class="bg-white p-6 rounded-2xl shadow max-w-xl">

    <h1 class="text-2xl font-bold mb-6 text-blue-900">
        Edit Class
    </h1>

    <form method="POST">

        <input type="text"
               name="class"
               value="<?php echo $row['class_name']; ?>"
               class="border border-gray-300 p-2 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-400"
               required>

        <button type="submit"
                name="update"
                class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-lg text-sm"

            Update Class
        </button>

    </form>

</div>

<?php
include 'footer.php';
?>