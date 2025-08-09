<!-- amaya -->
<?php
require 'config.php';
$name=$_POST["uname"];
$msg=$_POST["message"];

$sql="INSERT INTO review VALUES('','$name','$msg',NOW())";
if($con->query($sql))
{
   // echo "Insert successfully";
   header('location:../review.php');
}
else{
    echo "Error".$con->error;
}
$con->close();

?>