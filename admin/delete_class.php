<?php

include '../includes/connection.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM classes WHERE class_id='$id'");

header("Location: classes.php");

?>