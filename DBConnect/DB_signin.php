<?php
require 'config.php';

global $con;
$user_email = $_POST['user_email'];
$user_password = $_POST['user_password'];

$sql = "SELECT UEmail,UPassword,UName,UNIC FROM users WHERE UEmail='$user_email' and UPassword='$user_password'";
$result = $con->query($sql);

if ($result->num_rows ===1) { //check if the result have one row
    session_destroy();
    session_start();
    $row = $result->fetch_assoc();
    $UName = $row["UName"];
    echo "<script>alert('Welcome $UName')</script>"; // display welcome message
    header("Location: ../index.php"); //redirect to the index page
    $_SESSION['session_UNIC']=$row["UNIC"];
    $_SESSION['session_UName']=$row["UName"];
    $_SESSION['session_globalID']=$row["UNIC"];
    $_SESSION['session_globalName']=$row["UName"];
    exit();
    
    } 
else {
    header("Location: ../signin.php");
   }

$con->close();
?>