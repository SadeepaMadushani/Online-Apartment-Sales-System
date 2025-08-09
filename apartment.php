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
    <link rel="stylesheet" href="style/apartment.css" type="text/css">
    <link rel="stylesheet" href="style/footer.css" type="text/css">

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




    <div class="apartment_main_container">
        <div class="apartment_full_img_container">
            <img src="images/noimage.jpg" alt="apartment image" class="apartment_full_img" id="apartment_img">
        </div>

        <div class="apartment_content_main_container_1">
            <div class="apartment_content_sub_1">
                <div>
                    <h2>Apartment ID</h2><br>
                    <h3 id="apartmentID"></h3><br>
                </div>

                <div>
                    <h2>Availability</h2><br>
                    <h3 id="apartment_availability"></h3><br>
                </div>
                <div>
                    <h2>Price(LKR.)</h2><br>
                    <h3 id="apartment_Price"></h3><br>
                </div>

            </div>
            <div class="apartment_content_sub_1">
                <div>
                    <h2>Kitchen</h2><br>
                    <h3 id="apartment_kitchen"></h3>
                </div>

                <div>
                    <h2>Bedrooms</h2><br>
                    <h3 id="apartment_bedroom"></h3>
                </div>
                <div>
                    <h2>City</h2><br>
                    <h3 id="apartment_city"></h3>
                </div>
            </div>
        </div>
        <div class="apartment_content_main_container_2">
            <div>
                <h2>Description</h2><br>
                <h3 id="apartment_description"></h3>
            </div>
            <div>
                <h2>Address</h2><br>
                <h3 id="apartment_Address"></h3>
            </div>
        </div>
        


    </div>

    <?php 

        require 'DBConnect/config.php';
        global $con;

        $sql = "SELECT a_id,a_availability,a_price,a_kitchen,a_bedroom,a_city,a_descrip,a_address,a_map,a_img From apartments WHERE a_id='$_SESSION[session_aid]'";
        $result = $con->query($sql);

        if($result->num_rows>0){

            $row=$result->fetch_assoc();

            echo '<script>document.getElementById("apartmentID").innerHTML="'.$row["a_id"].'";</script>';

            {
                    if($row["a_img"]==NULL)
                {
                    echo '<script>document.getElementById("apartment_img").src="images/noimage.jpg";</script>';

                }
                else{
                    echo '<script>document.getElementById("apartment_img").src="images/apartmentimages/'.$row["a_img"].'";</script>';

                }
            }

            
            echo '<script>document.getElementById("apartment_availability").innerHTML="'.$row["a_availability"].'";</script>';
            echo '<script>document.getElementById("apartment_Price").innerHTML="'.$row["a_price"].'";</script>';
            echo '<script>document.getElementById("apartment_kitchen").innerHTML="'.$row["a_kitchen"].'";</script>';
            echo '<script>document.getElementById("apartment_bedroom").innerHTML="'.$row["a_bedroom"].'";</script>';
            echo '<script>document.getElementById("apartment_city").innerHTML="'.$row["a_city"].'";</script>';
            echo '<script>document.getElementById("apartment_description").innerHTML="'.$row["a_descrip"].'";</script>';
            echo '<script>document.getElementById("apartment_Address").innerHTML="'.$row["a_address"].'";</script>';
            

            
            echo '<div class="apartment_main_container">';
            echo '<div class="apartment_book_now_container">';
            echo '<h2>Book Now</h2><br>';
            echo '<form method="POST" action="DBConnect/DB_booking.php">';
            echo '<input type="hidden" name="book_now_value" value="'.$_SESSION['session_aid'].'">';
            echo '<button type="submit"  class="apartment_book_button">Book</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            
            
            echo '<div class="apartment_main_container"><div class="apartment_googlemap_container">';
            echo '<h2>Google Map</h2><br>';
            echo '<div id="apartment_GMap">'.$row["a_map"].'</div>';
            echo '</div></div>';

        }

        
    
        $con->close();
    ?>
</body>