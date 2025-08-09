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

    <div class="scrollarea_main_container">
        <div class="scrollarea_box_1">
            <div class="scrollarea_box_1_img"></div>
            <div class="scrollarea_box_1_txt">
                <h1>Live the Lifestyle You Deserve!</h1>
            </div>
        </div>
        <div class="scrollarea_box_2">
            <div class="scrollarea_box_2_txt">
                <h1>Find Your Dream Apartment</h1>
            </div>
            <div class="scrollarea_box_2_img"></div>
        </div>

        <div class="scrollarea_box_3">
        <div class="allapartments_main_container">
        <h1>Apartments</h1>
        <div class="allapartments_container">


            <?php include'DBConnect/DB_allapartments.php'?>

        </div>

    </div>
            
        </div>

        

    </div>


</body>

</html>