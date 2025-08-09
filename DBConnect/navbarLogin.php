<?php 
session_start();

if(isset($_SESSION['session_globalName'])){
   $name=$_SESSION['session_globalName'];

    if(isset($_SESSION['session_UNIC']) and $_SESSION['session_globalID']==$_SESSION['session_UNIC']){
        echo '<a href="user_dashboard.php">'.$name.'</a>';
    }

    elseif(isset($_SESSION['session_adminNIC']) and $_SESSION['session_globalID']==$_SESSION['session_adminNIC']){
        echo '<a href="admin_dashboard.php">'.$name.'</a>';
    }
}
else{
    echo '<a href="signin.php">Sign In</a>';
}
?>




