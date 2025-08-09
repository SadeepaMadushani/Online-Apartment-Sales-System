<?php 
session_start();
require 'config.php';
$apid=$_POST['book_now_value'];
$BUID=$_SESSION['session_globalID'];
$available="Available";

global $con;


$SQLAV="SELECT a_availability FROM apartments WHERE a_id='$apid'";
$result=$con->query($SQLAV);
if($result->num_rows==1)
{
    $row=$result->fetch_assoc();
    if($row['a_availability']==$available)
    {
        $SQL="UPDATE apartments SET UNIC='$BUID',a_availability='Not Available'  WHERE a_id='$apid'";
        if($con->query($SQL)){
        echo '<script> alert("Congratulations! You Successfully Bookccc an Apartment")</script>';
        echo '<script>window.location.href="../index.php"</script>';
        }

    }

    else{
        echo '<script> alert("ERROR! Your Apartment id Not Available of Something Else")</script>';
        echo '<script>window.location.href="../index.php"</script>';
    
    }
}

$con->close();
?>