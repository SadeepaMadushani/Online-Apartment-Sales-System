<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- google Font -free- https://fonts.google.com/ -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish">


    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/forget_password.css" type="text/css">


    <title>Forget Password</title>
    <link rel="icon" href="images/logo.png" type="image/x-icon"><!-- title logo -->
</head>
<body>

<div class="forget_pass_main">
    <div class="forget_pass_container">
        <div class="forget_pass_box_1"><h1>Forget Password</h1></div>

        <div class="forget_pass_box_2">
            <form class="forget_pass_form_box" method="POST" enctype="multipart/form-data" action="DBConnect/DB_forgetpass.php">
                <div>
                    <label>Email:</label><br>
                    <input type="text" name="user_email" placeholder="Enter Email" class="forget_pass_txt_box" required>
                </div>
                <div>
                    <label>New Password:</label><br>
                    <input type="text" name="new_password" placeholder="Enter New Password" class="forget_pass_txt_box"
                           required>
                </div>
                <div>
                    <input type="submit" value="Update" class="forget_pass_box_2_update_btn">
                    <input type="button" value="Cancel" class="forget_pass_box_2_cancel_btn">
                </div>
            </form>
        </div>
    </div>
</div>


</body>