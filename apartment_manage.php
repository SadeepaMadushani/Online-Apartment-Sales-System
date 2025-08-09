<!-- Kumod -->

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
    <link rel="stylesheet" href="style/footer.css" type="text/css">
    <link rel="stylesheet" href="style/apartmentmanager.css" type="text/css">
    <link rel="stylesheet" href="style/alltable.css" type="text/css">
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


    <center>
    <div class="apartment_manage_main">
    

        <div class="apartment_manage_border">
            <h2 style='text-align: center'>Apartment Manager</h2><br>

            <h3>Add New Apartment</h3>
            <button><a href="addApartment.php?"> Add Apartment</a></button>
            <br>

            <br>
            <h3>Apartment Delete</h3>
            <form method="post" action="DBConnect/deleteApartment.php">
                Apartment ID <input type="text" name="a_id"><br>
                <input type="submit" value="Delete">
            </form>

            <br>
            <h3>Apartment Update</h3>
            <form method="post" action="update_apartment.php">
                Apartment ID <input type="text"><br>
                <input type="submit" value="Update">
            </form>
        </div>
    </div>
    

    <h3> Apartment List</h3>
    <table class="tablestyle">
        <tr>
            <th>A ID</th>
            <th>Availability</th>
            <th>Price</th>
            <th>Kichen</th>
            <th>Bad Room</th>
            <th>Size</th>
            <th>City</th>
            <th>Description</th>
            <th>Address</th>
            <th>Map Link</th>
        <tr>


            <?php




						require 'DBConnect/config.php';

						$sql="SELECT a_id,a_availability,a_price,a_kitchen,a_bedroom,a_size,a_city,a_descrip,a_address,a_map,a_img,UNIC FROM apartments";

						$result=$con->query($sql);

						if($result-> num_rows > 0)
						{


								while($row=$result->fetch_assoc())
								{
									

								?>

        <tr>
            <td><?php echo $row["a_id"]; ?></td>
            <td><?php echo $row["a_availability"]; ?></td>
            <td><?php echo $row["a_price"]; ?></td>
            <td><?php echo $row["a_kitchen"]; ?></td>
            <td><?php echo $row["a_bedroom"]; ?></td>
            <td><?php echo $row["a_size"]; ?></td>
            <td><?php echo $row["a_city"]; ?></td>
            <td><?php echo $row["a_descrip"]; ?></td>
            <td><?php echo $row["a_address"]; ?></td>
            <td><?php echo $row["a_map"]; ?></td>



        </tr>


        <?php
										}
											echo "</table>";
							}

							else
							{
								echo "No Results";
							}

							$con->close();		

				?>


        </div>
                        </center>

</body>

</html>