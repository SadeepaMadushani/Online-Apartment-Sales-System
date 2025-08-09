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
    <link rel="stylesheet" href="style/user_dash.css" type="text/css">
    <link rel="stylesheet" href="style/alltable.css" type="text/css">

    <title>Vivid Apartments - User Dashboard</title>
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

    <!-- <img src="images/logo.png"> -->


    <div id="user_dash_main_container">

        <div>
            <center>
            <h1>User Dashboard</h1>
</center>
        </div>
        <div class="user_detail_container">
            <div class="user_dash_img">
                <img src="images/noimage.jpg" id="tmpimg">
            </div>
            <div>
                <form method="POST" action="DBConnect/DB_deleteuser.php">
                    <label>Delete Account</label>
                    <button type="submit">Delete</button>
                </form>
            </div>
            <div>
                <label>Update Account</label>
                <button onclick="window.location.href='user_update.php'">Update</button>
            </div>
            <div>
                <form method="POST" action="DBConnect/DB_Signout.php">
                    <label>Sign Out From Account</label>
                    <button type="submit">Sign Out</button>
                </form>
            </div>

        </div>

    </div>








    <?php

        require 'DBConnect/config.php'; // connect DB

        $SEID=$_SESSION['session_globalID'];


        $SQL="SELECT UImage,UName,UEmail FROM users WHERE UNIC='$SEID'"; //SQL query

        $result = $con->query($SQL);//execute the query and assign the result to a variable

        $path1='images/ProfileImages/';//default path to the image folder

        //check if the query returned any rows
        if($result->num_rows>0){

            $row = $result->fetch_assoc();//fetch the result as an associative array
            $path2=$row["UImage"];//get the image name from the associative array

            if($row["UImage"]==NULL){
                echo '<script>document.getElementById("tmpimg").src="images/noimage.jpg";</script>';
            }

            else{
            echo '<script>document.getElementById("tmpimg").src="'.$path1.$path2.'";</script>';
            }


            echo '<h3>Name: '.$row['UName'].'</h3>';
            echo '<h3>Email: '.$row['UEmail'].'</h3>';
        }
        $con->close();
    ?>

    </div>
    <center>
        <?php include'DBConnect/bookedapartment.php'?>
    </center>


</body>