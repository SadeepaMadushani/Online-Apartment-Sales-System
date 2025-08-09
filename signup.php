<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- google Font -free- https://fonts.google.com/ -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish">

    <link rel="stylesheet" href="style/signup.css" type="text/css">
    <link rel="stylesheet" href="style/main.css" type="text/css">


    <title>Sign In</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon"><!-- title logo -->
</head>
<body>

<div class="signup_main"><!-- to center main container-->

    <div class="signup_container">
        <div class="signup_box_1">
            <h1>Signup</h1>
        </div>

        <div class="signup_box_2">
            <form method="POST" action="DBConnect/DB_signup.php" enctype="multipart/form-data">
                <div class="signup_form_box">
                    <div><!--Signup_form_box child 1-->
                        <!-- NIC Number-->
                        <div>
                            <label>NIC:</label><br>
                            <input type="text" name="user_NIC" placeholder="Enter NIC Number" class="signup_txt_box"
                                   required>
                        </div>
                        <!-- User Name-->
                        <div>
                            <label>Name:</label><br>
                            <input type="text" name="user_name" placeholder="Enter Name" class="signup_txt_box"
                                   required>
                        </div>
                        <!-- DOB-->
                        <div>
                            <label>Date of Birth:</label><br>
                            <input type="date" name="user_DOB" class="signup_txt_box" required>
                        </div>
                        <!-- gender-->
                        <div>
                            <label>Gender:</label><br>
                            <input type="radio" class="user_gender" value="M" name="user_gender" required>Male
                            <input type="radio" class="user_gender" value="F" name="user_gender">Female
                        </div>
                    </div>

                    <div class="test"><!--Signup_form_box child 2-->

                        <!-- Email -->
                        <div>
                            <label>Email:</label><br>
                            <input type="email" name="user_email" placeholder="aba@gmail.com" class="signup_txt_box"
                                   required>
                        </div>

                        <!--Mobile NUmber-->
                        <div>
                            <label>Mobile Number:</label><br>
                            <input type="tel" name="user_mobile" placeholder="0XXXXXXXXX" class="signup_txt_box"
                                   required>
                        </div>
                        <!-- User image -->
                        <div>
                            <label>Profile Image name:</label><br>
                            <input type="text" name="user_img" placeholder="imagename.png" class="signup_txt_box" title="copy your images to images/profileimages folder and type the image name with file extension ">
                        </div>
                        <!--password-->
                        <div>
                            <label>Password</label><br>
                            <input type="password" name="user_password" class="signup_txt_box"
                                   placeholder="Enter Password" required>
                        </div>

                    </div>
                </div>

                <div id="signup_button">
                    <input type="submit" value="Signup" class="signup_box_2_Signup_btn" name="submitbtn">
                    <input type="button" value="Cancel" class="signup_box_2_cancel_btn">
                </div>
                <div id="signup_already_exist">
                    <a href="signin.php">Already have an Account?</a>
                </div>
            </form>
        </div>
    </div>

</div>

</body>