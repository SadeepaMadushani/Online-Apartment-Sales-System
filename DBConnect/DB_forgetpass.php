<?php 

session_start();

require 'config.php';
global $con;

$prefill=$_POST['user_email'];



$user_email = $_POST['user_email'];
$user_password = $_POST['new_password'];


$SQL="UPDATE users SET UPassword='$user_password' WHERE UEmail='$user_email'";
if($con->query($SQL)){
    header("Location: ../signin.php");
}

$con->close();

?>