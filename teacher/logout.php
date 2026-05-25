<?php
session_start();

/* DESTROY TEACHER SESSION */

unset($_SESSION['teacher_id']);
unset($_SESSION['teacher_name']);

session_destroy();

/* REDIRECT TO TEACHER LOGIN */

header("Location: login.php");
exit();
?>