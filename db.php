<?php
$host = "localhost";
$user = "sakib";
$pass = "sakib123";
$db   = "hotel_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
