<?php
session_start();
include '../config/db.php';
if (($_SESSION['food_role']??'') !== 'admin') { header("Location: ../dashboard/index.php"); exit(); }
$id = (int)($_GET['id'] ?? 0);
if ($id && $id !== (int)($_SESSION['food_user_id']??0)) {
    mysqli_query($conn,"DELETE FROM food_users WHERE id=$id");
}
header("Location: view.php?msg=deleted"); exit();
?>
