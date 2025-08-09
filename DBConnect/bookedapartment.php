<?php 
require 'config.php';
$BID=$_SESSION['session_globalID'];
global $con;
$sql="SELECT a_id,a_address,a_price FROM apartments WHERE UNIC=$BID";

echo '<h2>Booked Apartment</h2>';
echo '<table class="tablestyle">';
echo '<tr>';
echo '<th>Booked Apartment ID</th>';
echo '<th>Address</th>';
echo '<th>Prize</th>';
echo '</tr>';
$result=$con->query($sql);
if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        echo '<tr>';
        echo '<td>'.$row['a_id'].'</td>';
        echo '<td>'.$row['a_address'].'</td>';
        echo '<td>'.$row['a_price'].'</td>';
        echo '</tr>';
    }
}


$con->close();


?>