<?php

include 'includes/connection.php';

$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname,email,password,role)
VALUES(
'Teacher IT',
'admin@gmail.com',
'$password',
'admin'
)";

$query = mysqli_query($conn,$sql);

if($query){
    echo "Admin Created";
}else{
    echo "Failed";
}

?>