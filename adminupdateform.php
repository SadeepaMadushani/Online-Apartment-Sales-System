<!-- devshan -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- google Font -free- https://fonts.google.com/ -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish">

    <!--external Stylesheets-->
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/navbar.css" type="text/css">
    <link rel="stylesheet" href="style/updateadmin.css" type="text/css">
    <link rel="stylesheet" href="style/footer.css" type="text/css">
    <link rel="stylesheet" href="style/allapartments.css" type="text/css">

    <title>Vivid Apartments</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon"><!-- title logo -->
</head>

<body>
    <header class="navbar_main_container">
        <ul class="navbar_sub_container_1">
            <li><img src="images/logo.png" class="navbar_logo" alt="logo"></li><!-- navbar logo-->
            <li><a href="index.php">Home</a></li>
            <li><a href="allapartments.php">Apartments</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="review.php">Reviews</a></li>
            <li><?php include 'DBConnect/navbarLogin.php'; ?></li>
        </ul>
    </header>


    <div class="updateadmin_maincont">


        <div class="updateadmin_container">
            <div class="updateadmin_box1">
                <h1>Update User Details</h1>
            </div>

            <div class="updateadmin_box2">

                <form method="POST" action="adminupdateform.php">
                    <div class="updateadmin_formbox">

                    </div>
            </div>


            <div>

                <div>
                    <label>NIC:</label><br>
                    <input type="text" name="admin_NIC" placeholder="Enter Name" class="updateadmin_txtbox" required>
                </div>
                <div>
                    <label>Name:</label><br>
                    <input type="text" name="ADMIN_name" placeholder="Enter Name" class="updateadmin_txtbox" required>
                </div>

                
            </div>

            <div>


                <div>
                    <label>Mobile Number:</label><br>
                    <input type="tel" name="ADMIN_mobile" class="updateadmin_txtbox" placeholder="Enter Contact">

                </div>

                <div>
                    <label>DOB:</label><br>
                    <input type="date" name="ADMIN_dob" class="updateadmin_txtbox">

                </div>
            </div>
        </div>

        <div id="updateadmin_button">
            <input type="submit" value="Update" class="update_btn" name="Updatebutton"><br>
            <button class="btn"><a href="addashboard.php?">Back</a></button>

        </div>
        </form>
    </div>
    </div>

    </div>




    <?php 



 require 'DBConnect/config.php';

 global $con;
 $Adnic=$_POST["admin_NIC"];
 $Adname = $_POST['ADMIN_name'];
$Addob=$_POST['ADMIN_dob'];
 $Admobile=$_POST['ADMIN_mobile'];




echo $Adname;


$Sql= "UPDATE admindata SET Admin_name='$Adname',Admin_DOB='$Addob',Admin_mobile='$Admobile' WHERE Admin_nic='$Adnic' ";
 if($con->query($Sql)){
     
 }

$con->close();
?>


</body>

</html>