<?php
$con = new mysqli("localhost", "root", "", "vividapartments");
if ($con->connect_error) {
    die("connection failed" . $con->connect_error);
}
?>
