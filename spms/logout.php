<?php
session_start();
unset($_SESSION['spms_parent'],$_SESSION['spms_admin']);
header("Location: index.php"); exit();
?>
