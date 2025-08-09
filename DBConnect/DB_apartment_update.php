<!-- Kumod -->

<?php

require 'config.php';


global $con;

$Aid =$_POST['a_id'];
$Aavalability = $_POST['a_available'];
$Aprice=$_POST['a_price'];
$Akichen=$_POST['a_kitchen'];
$Abedroom=$_POST['a_badroom'];
$Asize=$_POST['a_size'];
$Acity=$_POST['a_city'];
$Adescrip=$_POST['a_descrip'];
$Aaddress=$_POST['a_address'];
$Amap=$_POST['a_map'];




$sql = "UPDATE apartments SET a_kitchen='$Akichen',a_map='$Amap',a_availability='$Aavalability',a_price='$Aprice',a_bedroom='$Abedroom',a_size='$Asize',a_city='$Acity',a_descrip='$Adescrip',a_address='$Aaddress' WHERE a_id ='$Aid'  ";
$con->query($sql);

// if ($con->query($sql)) {
//     echo '<script>alaert("Update Successful")</script>';
//     header("Location: addApartment.php");
// } else {
//     echo "Error: ";
// }
$con->close();



?>