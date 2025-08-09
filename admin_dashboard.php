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
    <link rel="stylesheet" href="style/admindash.css" type="text/css">
    <link rel="stylesheet" href="style/alltable.css" type="text/css">

    <title>Vivid Apartments - Admin Dashboard</title>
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


    <div id="admin_dash_main_container">
        <div>
            <center>
                <h1>Admin Dashboard</h1>
            </center>
        </div>
        <div class="admin_detail_container">
            <div>
                <label>Apartment Manage:</label>
                <button onclick="window.location.href='apartment_manage.php'">Update</button>
            </div>
            <div>
                <label>Update Account:</label>
                <button onclick="window.location.href='adminupdateform.php'">Update</button>
            </div>
            <div>
                <label>New Account:</label>
                <button onclick="window.location.href='new_admin.php'">Update</button>
            </div>
            <div>
                <form method="POST" action="DBConnect/DB_Signout.php">
                    <label>Sign Out From Account</label>
                    <button type="submit">Sign Out</button>
                </form>
            </div>
        </div>
    </div>

    <center>

        <table class="tablestyle">
            <tr>
                <th>Admin NIC</th>
                <th>Admin Name</th>
                <th>Admin DOB</th>
                <th>Admin Gender</th>
                <th>Admin Email</th>
                <th>Admin Contact</th>
                <th>Admin Image</th>
                <th>Admin Password</th>
                <th>Operation</th>
            <tr>


                <?php
            require 'DBConnect/config.php';
            global $con;
            $set=mysqli_query($con,"SELECT*FROM admindata");
            $number=mysqli_num_rows($set);
            if($number>0){
                while($output=mysqli_fetch_assoc($set)){
                    echo '<form method="POST" action="admin_dashboard.php">';
                    echo '<input type="hidden" name="delete_admin" value="'.$output['Admin_nic'].'">';
                    echo '<tr>';
                    echo '<td>'.$output['Admin_nic'].'</td>'
                        .'<td>'.$output['Admin_name'].'</td>'
                        .'<td>'.$output['Admin_DOB'].'</td>'
                        .'<td>'.$output['Admin_gender'].'</td>'
                        .'<td>'.$output['Admin_Email'].'</td>'
                        .'<td>'.$output['Admin_mobile'].'</td>'
                        .'<td>'.$output['Admin_image'].'</td>'
                        .'<td>'.$output['Admin_password'].'</td>'
                        .'<td><button><a href ="adminupdateform.php"></a>Update</button>
                         <button type="submit">Delete</button></td>';
            
                    echo '</tr></form>';

                


                }

                if(isset($_POST['delete_admin'])){
                    $deletetmp=$_POST['delete_admin'];
                    $deleteID="DELETE FROM admindata WHERE admin_nic='$deletetmp'";
                    $con->query($deleteID);
                }
    
                
            }
              


            ?>
        </table>
    </center>

</body>