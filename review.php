<!-- amaya -->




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
    <link rel="stylesheet" href="style/reviewstyle.css">
    <script type="text/javascript" src="js/reviewcheck.js"></script>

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










        <div>
            <img src="images/reviewimg.jpg" alt="apartment" id="background">
            <h2>Add Review About Our Page</h2>
        </div>
        <div class="comment-box">
            <form method="post" action="DBConnect/reviewinsert.php">

                <div>
                    <input type="text" name="uname" id="uname" placeholder="Name" onInput="check()"><br>
                </div>

                <div id="check0"><span><small>Length more than 5</small></span></div>
                <div>
                    <textarea name="message" id="message" cols="30" rows="10" required="required"
                        placeholder="Type your message"></textarea>
                </div>
                <button type="submit" class="btn1">submit</button>


            </form>
        </div>

        <br>
        <div class="container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>MESSAGE</th>
                        <th>DATE</th>
                        <th>UPDATE</th>
                        <th>DELETE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
require 'DBConnect/config.php';

$sql="SELECT R_ID,Name,Message,Date FROM review ";

$result= $con -> query($sql);

if($result->num_rows >0)
{
    
    while($row=$result->fetch_assoc())
    {
        $id=$row['R_ID'];
        $name=$row['Name'];
        $msg=$row['Message'];
        $dt=$row['Date'];
        echo "
        <tr>
        <td>$row[R_ID]</td>
        <td>$row[Name]</td>
        <td>$row[Message]</td>
        <td>$row[Date]</td>
        <td><button class='btn1'><a href='reviewupdate.php?
        updateid=".$id."'>Update</a></button></td>
        <td><button class='btn2'><a href='DBConnect/reviewdelete.php?
        deleteid=".$id."'>Delete</a></button></td>
        </tr>
        ";
    }
}
else{
    echo "NO results";
}

$con->close();

?>
                </tbody>

            </table>
        </div>

    </body>

</html>