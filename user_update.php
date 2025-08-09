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
    <link rel="stylesheet" href="style/updateUser.css" type="text/css">

    <title>Vivid Apartments - Update User Details</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon"><!-- title logo -->
</head>

<body>
    <header class="navbar_main_container">
        <ul class="navbar_sub_container_1">
            <li><img src="images/logo.png" class="navbar_logo" alt="logo"></li><!-- navbar logo-->
            <<li><a href="index.php">Home</a></li>
            <li><a href="allapartments.php">Apartments</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="review.php">Reviews</a></li>
            <li><?php include 'DBConnect/navbarLogin.php'; ?></li>
        </ul>
    </header>

    <div class="updateuser_main">
        <!-- to center main container-->

        <div class="updateuser_container">
            <div class="updateuser_box_1">
                <h1>Update User Details</h1>
            </div>

            <div class="updateuser_box_2">

                <form method="POST" action="DBConnect/DB_user_update.php">

                    <div class="updateuser_form_box">

                        <div>
                            <!-- User Name-->
                            <div>
                                <label>Name:</label><br>
                                <input type="text" name="user_name" placeholder="Enter Name" class="updateuser_txt_box"
                                    id="update_user_name" required>
                            </div>
                            <!-- DOB-->
                            <div>
                                <label>Date of Birth:</label><br>
                                <input type="date" name="user_DOB" class="updateuser_txt_box" id="update_user_dob"required>
                            </div>
                        </div>

                        <div>

                            <!--Mobile NUmber-->
                            <div>
                                <label>Mobile Number:</label><br>
                                <input type="tel" name="user_mobile" placeholder="0XXXXXXXXX" class="updateuser_txt_box" id="update_user_mobile"
                                    required>
                            </div>
                            <!-- User image -->
                            <div>
                                <label>Profile Image:</label><br>
                                <input type="text" id="update_user_img" name="user_img" placeholder="imagename.png" class="updateuser_txt_box" title="copy your images to images/profileimages folder and type the image name with file extension ">
                                
                            </div>
                        </div>
                    </div>

                    <div id="updateuser_button">
                        <input type="submit" value="Update" class="updateuser_box_2_update_btn" name="Updatebtn">
                        <input type="button" value="Cancel" class="updateuser_box_2_cancel_btn">
                    </div>
                </form>
            </div>
        </div>

    </div>

    <?php 
require "DBConnect/config.php";


global $con;
$sql = "SELECT UName,UDOB,UMobile,UImage FROM users WHERE UNIC ='$_SESSION[session_globalID]'";

$result= $con->query($sql);
if($result->num_rows>0){
    $row=$result->fetch_assoc();

    echo '<script>document.getElementById("update_user_name").value="'.$row["UName"].'";</script>';
    echo '<script>document.getElementById("update_user_dob").value="'.$row["UDOB"].'";</script>';
    echo '<script>document.getElementById("update_user_mobile").value="'.$row["UMobile"].'";</script>';
    echo '<script>document.getElementById("update_user_img").value="'.$row["UImage"].'";</script>';
}

?>

</body>