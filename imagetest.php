<?php 
 $test='<img src="';
 $test1='images/">';
// echo $test.$test1;
session_start();
require 'DBConnect/config.php';
$sid= $_SESSION['session_UNIC'];

$SQL="SELECT UImage FROM users WHERE UNIC='$sid'";
$result = $con->query($SQL);
if($result->num_rows>0){
    $row = $result->fetch_assoc();
    echo $test.$row["UImage"].$test1;
}
$con->close();

?>