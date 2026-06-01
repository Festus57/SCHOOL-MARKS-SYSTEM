<?php
session_start();
include '../config/db.php';
$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM food_categories WHERE id=$id");
header("Location: view.php");
exit();
?>
