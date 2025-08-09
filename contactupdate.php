<?php

require 'DBConnect/config.php';

if(isset($_POST['update']))
{
$update_id=$_POST["C_id"];
$sub=$_POST["subject"];
$msg=$_POST["message"];

$query="UPDATE contact1 set CSubject='$sub',CMessage='$msg' where CID=$update_id";
$result=mysqli_query($con,$query);
    if($result)
    {
        header('location:contactus.php');
        
    }else
    {
        // die("connection failed".connect_error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="contact.css">

</head>

<body>
        <div class="contactform">
            <form method="POST" action="contactupdate.php">
                <h2>Send Message</h2>
                <div class="inputbox1">
                    <label>ID</label></br>
                    <input type="text" name="C_id" placeholder="id" >
                </div>
                
                <div class="inputbox1">
                    <label>Subject</label></br>
                    <input type="text" name="subject" placeholder="Subject" >

                </div>
                <div class="inputbox2">
                    <label>Your message</label></br>
                    <textarea required="required" name="message" placeholder="Message" ></textarea>

                </div>
                <div class="btn">
                <input type="submit" value="Submit" name="update"> 
                </div>

            </form>
        </div>

    




</body>
</html>







  


