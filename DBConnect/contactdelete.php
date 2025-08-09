<?php
include 'config.php';
if(isset($_GET['deleteid']))
{
    $cid=$_GET['deleteid'];

    $sql="DELETE FROM contact1 WHERE CID=$cid";
    $result=mysqli_query($con,$sql);

    if($result)
    {
        header('location:../contactusS.php');

    }
    else
    {
        // die("connection failed".connect_error);
    }

}
?>