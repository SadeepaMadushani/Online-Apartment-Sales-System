<?php
require 'config.php';

$sub=$_POST["subject"];
$msg=$_POST["message"];


$sql="INSERT INTO contact1 VALUES('','$sub','$msg')";

if($con->query($sql))
{
    //echo"Insert successful";
    header('location:../contactus.php');
}
else{
    echo"error".$con->error;
}

$con->close();



?>