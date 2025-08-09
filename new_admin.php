<!-- Devshan -->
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
    <link rel="stylesheet" href="style/newadmin.css" type="text/css">

    <title>Vivid Apartments - Add New Admin</title>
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
    <div class="admin_main_container">
        <div class="admin_container">
            <div class="inputbox1">
                <h1>Add New Admin Details</h1>
            </div>

            <div class="inputbox2">
                <form action="DBConnect/DB_NewAdmin.php" method="POST">
                    <div>
                        <label>NIC:</label> <br>
                        <input type="text" name="admin_NIC" placeholder="Enter NIC" required class="inputbox">
                    </div>
                    <div>
                        <label>Name:</label> <br>
                        <input type="text" name="admin_Name" placeholder="Enter Name" required class="inputbox">
                    </div>
                    <div>
                        <label>Date of Birth:</label> <br>
                        <input type="date" name="admin_DOB" placeholder="Enter DOB" required class="inputbox">
                    </div>
                    <div>
                        <label>Gender:</label> <br>
                        <input type="radio" value="M" name="admin_Gender" required>Male
                        <input type="radio" value="F" name="admin_Gender" required>Female
                    </div>
                    <div>
                        <label>Email:</label> <br>
                        <input type="email" name="admin_Email" placeholder="Enter Email" required class="inputbox">
                    </div>
                    <div>
                        <label>Contact No:</label> <br>
                        <input type="tel" name="admin_Contact" placeholder="Enter Contact" required class="inputbox">
                    </div>
                    
                    <div>
                        <label>Password:</label> <br>
                        <input type="password" name="admin_Password" placeholder="Enter Password" required
                            class="inputbox">
                    </div>
                    <div class="new_admin_btn">
                        <input type="submit" value="Submit" class="admin_submit_btn" name="submitbtn">
                        <input type="button" value="Cancel" class="admin_cancel_btn">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>