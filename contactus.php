<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"href="style/contact.css" type="text/css">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/navbar.css" type="text/css">
    <link rel="stylesheet" href="style/footer.css" type="text/css">
    <script type="text/javascript" src="DBConnect/contactscript.js"></script>
</head>

<body>

    <?php
    require'DBConnect/config.php';
    ?>

 <section class="contact">
    
    <div class="content">
        <h2>Contact Us</h2>
        
    </div>

    <div class="container">
        <div class="contactDetails">
            <div class="box">
                <div class="icon"><i class="fa-solid fa-house"></i></div>
                <div class="text">
                    <h3>Address</h3>
                    <p>152, Senanayaka Road, Nugegoda, Sri Lanka</p>
                </div>
            </div>
            <div class="box">
                <div class="icon"><i class="fa-solid fa-phone"></i></div>
                <div class="text">
                    <h3>Phone</h3>
                    <p>+94 778 579 666</p>
                </div>
            </div>
            <div class="box">
                <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                <div class="text">
                    <h3>Email</h3>
                    <p>info@vivid.lk</p>
                </div>
            </div>
            
        </div>

        <div class="contactform">
            <span id="errorMessage" class="error"></span>
            <form method="post" action="DBConnect/contactinsert.php" id="form" >
                <h2>Send message</h2>
                
                <div class="inputbox1">
                    <label>Subject</label></br>
                    <input type="text" name="subject" placeholder="Subject" id="Subject">

                </div>
                <div class="inputbox2">
                    <label>Your message</label></br>
                    <textarea name="message" placeholder="Type Message" id="Message"></textarea>

                </div>
                <div class="btn">
                <input type="submit" value="Submit"> <input type="reset" value="Reset">
                </div>

            </form>
        </div>

    </div>
</section>

<table class="table_content" >
<thead>
    <tr >
        <th style="color:white;">CID</th>
        <th style="color:white;">Suject</th>
        <th style="color:white;">Message</th>
        <th style="color:white;">Update</th>
        <th style="color:white;">Delete</th>
    </tr>
</thead>
<tbody>

<?php

$sql="SELECT CID,CSubject,CMessage FROM contact1";

$result=$con->query($sql);


if($result->num_rows>0)
{

    
    while($row=$result->fetch_assoc())
    {
        $cid=$row['CID'];
        $sub=$row['CSubject'];
        $msg=$row['CMessage'];
        
        echo"
        <tr>
        <td>$row[CID]</td>
        <td>$row[CSubject]</td>
        <td>$row[CMessage]</td>
        <td><button class='update_btn'><a href='contactupdate.php? updateid=".$cid."'>Update</a></button></td>
        <td><button class='delete_btn'><a href='DBConnect/reviewdelete.php? deleteid=".$cid."'>Delete</a></button></td>
        </tr>
    
        ";
        
    }
    
}
else{
    echo"NO DATA";
}


?>

</tbody>
</table>

</body>
</html>