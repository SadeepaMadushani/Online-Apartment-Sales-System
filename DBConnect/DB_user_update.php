<?php 
session_start();

require 'config.php';
global $con;
$UName = $_POST['user_name'];
$UDOB=$_POST['user_DOB'];
$UMobile=$_POST['user_mobile'];
$UImage=$_POST['user_img'];

$UID=$_SESSION['session_globalID'];

$SQL= "UPDATE users SET UName='$UName',UDOB='$UDOB',UMobile='$UMobile',UImage='$UImage' WHERE UNIC='$UID' ";
if($con->query($SQL)){
    echo '<script> alert("Update Successful")</script>';
    echo '<script> window.location.href="../user_dashboard.php"</script>';
    $_SESSION['session_globalName']=$UName;

}

$con->close();
?>