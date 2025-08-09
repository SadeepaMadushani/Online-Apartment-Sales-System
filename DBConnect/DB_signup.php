<?php

require 'config.php';
global $con;
$UNIC = $_POST["user_NIC"];
$UName = $_POST["user_name"];
$UDOB = $_POST["user_DOB"];
$UGender = $_POST["user_gender"];
$UEmail = $_POST['user_email'];
$UMobile = $_POST['user_mobile'];
$UPassword = $_POST['user_password'];
$UImage=$_POST['user_img'];

$sql = "INSERT INTO users(UNIC,UName,UDOB,UGender,UEmail,UMobile,UImage,UPassword) VALUE('$UNIC','$UName','$UDOB','$UGender','$UEmail','$UMobile','$UImage','$UPassword')";


if ($con->query($sql)) {
    
    header("Location: ../signin.php");
} else {
    echo "Error: " . $con->error;
}
$con->close();


?>