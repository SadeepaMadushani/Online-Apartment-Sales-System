<?php

require 'config.php';

global $con;

$Adnic=$_POST["admin_NIC"];
$Adname=$_POST["admin_Name"];
$Addob=$_POST["admin_DOB"];
$Adgender=$_POST["admin_Gender"];
$Ademail=$_POST["admin_Email"];
$Adcontact=$_POST["admin_Contact"];
$Adimage=$_POST["admin_Image"];
$Adpassword=$_POST["admin_Password"];

$sql="INSERT INTO admindata(Admin_nic,Admin_name,Admin_DOB,Admin_gender,Admin_Email,Admin_mobile,Admin_password) VALUE('$Adnic','$Adname','$Addob','$Adgender','$Ademail','$Adcontact','$Adpassword')";

if($con->query($sql))
{
    header("Location: ../admin_dashboard.php");
    echo"Insert successfull";
}
else{
    echo"Error".$con->error;
}
$con->close();
?>