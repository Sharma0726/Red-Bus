<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])){
header("Location:admin_login.php");
}

$result=mysqli_query($conn,"SELECT * FROM bookings");

echo "<h2>Bookings</h2>";

while($row=mysqli_fetch_assoc($result))
{

echo $row['name']." | Seat ".$row['seat']." | ₹".$row['amount']."<br>";

}
?>