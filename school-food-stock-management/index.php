<?php
// Entry point — redirect to login or dashboard
session_start();
if (isset($_SESSION['food_user_id'])) {
    header("Location: dashboard/index.php");
} else {
    header("Location: auth/login.php");
}
exit();
?>
