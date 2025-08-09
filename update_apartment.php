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
    <link rel="stylesheet" href="style/update_apartment.css" type="text/css">
    <link rel="stylesheet" href="style/footer.css" type="text/css">
	<script src="JS/addApartment.js"></script>;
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



    <div class="new_apartment_main_container">
        <div class="new_apartment_container">
            <div>
                <h1>Update Apartment</h1>
            </div>


            <form method="POST" action="DBConnect/DB_apartment_update.php">
                <div class="new_apartment_form_container">
                    <div class="new_apartment_from_box_1">
					<h4 id="update"></h4>
                        <div>
                            <h3>Re Enter Apartment ID :</h3><br>
                            <input type="text" name="a_id" class="new_apartment_text"><br>
                        </div>

                        <div>
                            <h3>Availability:</h3><br>
                            <input type="radio" class="kichen" value="Available" name="a_available"
                                required>Available<br>
                            <input type="radio" class="kichen" value="Not Available" name="a_available">Not Available
                        </div>
                        <div>
                            <label>Price(LKR):</label><br>
                            <input type="number" name="a_price" class="new_apartment_text"><br>
                        </div>
                        <div>
                            <label>Kichen:</label><br>
                            <input type="radio"  name="a_kitchen" class="kichen" value="Available">Available<br>
                            <input type="radio" name="a_kitchen" class="kichen" value="Not Available">Not Available
                        </div>
                        <div>
                            <label>Bedroom:</label><br>
                            <input type="number" name="a_badroom" class="new_apartment_text">

                        </div>
                        <div>
                            <label>Size(square root):</label><br>
                            <input type="number" name="a_size" class="new_apartment_text">
                        </div>
                        <div>
                            <label>City:</label><br>
                            <input type="text" name="a_city" class="new_apartment_text">
                        </div>

                    </div>

                    <div class="new_apartment_from_box_2">
                        <div>
                            <h4 id="add_Description">Add Description:</h4>
                            <textarea class="new_apartment_text2" name="a_descrip" rows="4" cols="50"></textarea>
                        </div>
                        <div>
                            <h4 id="add_address">Add Full Address:</h4>
                            <textarea class="new_apartment_text2" name="a_address" rows="4" cols="50"></textarea>
                        </div>
                        <div>
                            <h4 id="add_map">Add Map Link:</h4>
                            <textarea class="new_apartment_text2" rows="4" cols="50" name="a_map"></textarea>
                        </div>
                    </div>

                </div>
                <div>
                    <input type="submit" value="Submit" onclick="alert('Submited')">
                    <input type="button" value="Cancle">
                </div>

            </form>
        </div>
    </div>
</body>

</html>