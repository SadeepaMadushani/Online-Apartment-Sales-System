<?php 
session_start();
$SID=$_SESSION['session_globalID'];
require 'config.php';
global $con;
$sql= "DELETE FROM users Where UNIC='$SID'";
if ($con->query($sql)){
    echo '<script>alert("your account has been successfully deleted")</script>';
    // session_destroy();
    echo '<script>window.location.href="../index.php"</script>';
}


?>