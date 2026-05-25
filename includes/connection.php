<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "school_marks_management"
);

if(!$conn){
    die("Connection Failed");
}

?>