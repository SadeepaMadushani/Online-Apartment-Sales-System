<?php
require 'DBConnect/config.php';
if(isset($_POST['update']))
{

    $ID=$_POST["updateid"];
    $name=$_POST["uname"];
    $msg=$_POST["message"];
$query="UPDATE review set Name='$name',Message='$msg' where R_ID=$ID";
$result=mysqli_query($con,$query);
    if($result)
    {
       //echo "updated successfully";
       header('location:review.php');
    }else
    {
        // die("connection failed".$result->connect_error);
    }

}
?>
<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="style.css">
    <script type="text/javascript" src="check.js"></script>
</head>
<body>
<div class="comment-box">
        <form method="post" action="reviewupdate.php">
            <br>
            <br>
            <br><br><br>
            <h2>Change details</h2>

             <input type="text" name="updateid" id="uid" placeholder="ID"><br>
            <input type="text" name="uname" id="uname" placeholder="Name" onInput="check()"><br>
            <div id ="check0"><span><small>Length more than 5</small></span></div>
            <textarea name="message" id="message" cols="30" rows="10" required="required" placeholder="Type your message"></textarea>
            <button type="submit"class="btn1" name="update" onclick="alert('Updated Successfully!')">update</button>
        
        </form>
    </div>
</body>
    </html>
