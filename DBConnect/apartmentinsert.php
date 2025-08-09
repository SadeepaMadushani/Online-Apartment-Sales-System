<?php

require "config.php";

global $con;
$Aavalability=$_POST['a_available'];
$Aprice=$_POST['a_price'];
$Akichen=$_POST['a_kichen'];
$Abedroom=$_POST['a_badroom'];
$Asize=$_POST['a_size'];
$Acity=$_POST['a_city'];
$Adescrip=$_POST['a_descrip'];
$Aaddress=$_POST['a_address'];
$Amap=$_POST['a_map'];
$Aimg=$_POST['a_img'];

 $sql = "INSERT INTO apartments(a_availability,	a_price,a_kitchen,a_bedroom,a_size,a_city,a_descrip,a_address,a_map,a_img)
 VALUE ('$Aavalability',$Aprice,'$Akichen','$Abedroom','$Asize','$Acity','$Adescrip','$Aaddress','$Amap','$Aimg')";

if ($con->query($sql)) {
    echo "Insert Successful";
    header("Location: ../apartment_manage.php");
} else {
    echo "Error: " . $con->error;
}
$con->close();



?>