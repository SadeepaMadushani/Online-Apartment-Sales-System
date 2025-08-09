<?php
require 'config.php';

global $con;
$user_email = $_POST['user_email'];
$user_password = $_POST['user_password'];

$sql = "SELECT Admin_Email,Admin_password,Admin_name,Admin_nic FROM admindata WHERE Admin_Email='$user_email' and Admin_password='$user_password'";
$result = $con->query($sql);

if ($result->num_rows ===1) { //check if the result have one row
    session_destroy();
    session_start();
    $row = $result->fetch_assoc();
    $UName = $row["Admin_name"];
    echo "<script>alert('Welcome $UName')</script>"; // display welcome message
    header("Location: ../index.php"); //redirect to the index page
    $_SESSION['session_adminNIC']=$row["Admin_nic"];
    $_SESSION['session_adminName']=$row["Admin_name"];
    $_SESSION['session_globalID']=$row["Admin_nic"];
    $_SESSION['session_globalName']=$row["Admin_name"];
    exit();
    
    } 
else {
    header("Location: ../adminsignin.php");
   }

$con->close();
?>

<!-- idea - get the admin and user values and lator comapre it -->