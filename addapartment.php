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
    <link rel="stylesheet" href="style/newindex.css" type="text/css">
    <link rel="stylesheet" href="style/footer.css" type="text/css">
	<link rel="stylesheet" href="style/addapartment.css" type="text/css">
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
				<h1>Add New Apartment</h1>
			</div>
		<form method="POST" action="DBConnect/apartmentinsert.php">
				<div class="new_apartment_form_container">
					<div class="new_apartment_from_box_1">
						<div>
							<h4>Availability:</h4><br>
							<input type="radio" class="kichen" value="Available" name="a_available" required>Available<br>
							<input type="radio" class="kichen" value="Not Available" name="a_available">Not Available
						</div>
						<div>
							<h4>Price(LKR):</h4><br>
							<input type="number" name="a_price" class="new_apartment_text"><br>
						</div>
						<div>
							<h4>Kichen:</h4><br>
							<input type="radio" class="kichen" value="Available" name="a_kichen" required>Available<br>
							<input type="radio" class="kichen" value="Not Available" name="a_kichen">Not Available
						</div>
						<div>
							<h4>Bedroom:</h4><br>
							<input type="number" name="a_badroom"class="new_apartment_text">
									
						</div>
						<div>
							<h4>Size(square root):</h4><br>
							<input type="number" name="a_size"class="new_apartment_text">
						</div>
						<div>
							<h4>City:</h4><br>
							<input type="text" name="a_city"class="new_apartment_text">
						</div>
						<div>
							<h4>Apartment Image Name:</h4><br>
							<input type="text" name="a_img"class="new_apartment_text">
						</div>

					</div>

					<div class="new_apartment_from_box_2">
						<div>
							<h4 id="add_Description">Add Description:</h4>
							<textarea class="new_apartment_text2" name="a_descrip" rows="4" cols="50" ></textarea>
						</div>
						<div>
								<h4 id="add_address">Add Full Address:</h4>
								<textarea class="new_apartment_text2" name="a_address" rows="4" cols="50"></textarea>
						</div>
						<div>
								<h4 id="add_map">Add Map Link:</h4>
								<textarea class="new_apartment_text2" name="a_map" rows="4" cols="50"></textarea>
						</div>
					</div>

				</div>
				<div>
						<center>
						<input type="submit" value="Submit" onclick="Submit()" class="signup_btn">
						<input type="button" value="Cancle" class="cancel_btn">
						</center>
					</div>

		</form>
		</div>
	</div>
</body>
</html>

