<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- google Font -free- https://fonts.google.com/ -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish">

    <link rel="stylesheet" href="style/signin.css" type="text/css">
    <link rel="stylesheet" href="style/main.css" type="text/css">


    <title>Sign In</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon"><!-- title logo -->
</head>
<body>

<div class="signin_main">
    <div class="signin_container">
        <div class="signin_box_1"><h1>Admin Sign In</h1></div>

        <div class="signin_box_2">
            <form class="signin_form_box" action="DBConnect/DB_adminsignin.php" method="POST" enctype="multipart/form-data">
                <div>
                    <label>Email:</label><br>
                    <input type="text" name="user_email" placeholder="Enter Email" class="signin_txt_box" required>
                </div>
                <div>
                    <label>Password:</label><br>
                    <input type="text" name="user_password" placeholder="Enter Password" class="signin_txt_box" required>
                </div>
                <div>
                    <input type="submit" value="Sign In" class="signin_box_2_Signin_btn">
                    <input type="button" value="Cancel" class="signin_box_2_cancel_btn">
                </div>
                <div class="signin_link">
                    <a href="forget_password.php">Forget Password?</a><br>
                    <a href="signup.php">Sign Up</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>