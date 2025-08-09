<!-- amaya -->

<?php
include 'config.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="DELETE from review where R_ID=$id";
    $result=mysqli_query($con,$sql);
    if($result)
    {
       // echo "deleted successfully";
        header('location:../review.php');
    }else
    {
        // die("connection failed".connect_error);
    }

}
