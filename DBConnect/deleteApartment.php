<?php
require 'config.php';

  
        $a_id = $_POST["a_id"];
        $sql="DELETE FROM apartments WHERE a_id = '$a_id' ";

        

        if($con->query($sql))
        {
           
           header("location:../apartment_manage.php");
        }
        else
        {
            echo "Not Deleted";
        }
    

?>