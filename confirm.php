<?php
session_start();
include 'db.php';

$booking_id = $_GET['booking_id'];

$result = mysqli_query($conn, "
    SELECT bookings.*, rooms.room_number, rooms.type, rooms.price,
           guests.name, guests.email, guests.phone
    FROM bookings
    JOIN rooms  ON bookings.room_id  = rooms.id
    JOIN guests ON bookings.guest_id = guests.id
    WHERE bookings.id = '$booking_id'
");

$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo "Booking not found.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Booking Confirmed - Hotel</title></head>
<body>

<h1>Booking Confirmed!</h1>
<hr>
<a href="index.php">Home</a>
<hr>

<h2>Booking Details</h2>
<table border="1" cellpadding="8">
    <tr><td><b>Booking ID</b></td><td><?php echo $booking['id']; ?></td></tr>
    <tr><td>Guest Name</td><td><?php echo $booking['name']; ?></td></tr>
    <tr><td>Email</td><td><?php echo $booking['email']; ?></td></tr>
    <tr><td>Phone</td><td><?php echo $booking['phone']; ?></td></tr>
    <tr><td>Room Number</td><td><?php echo $booking['room_number']; ?></td></tr>
    <tr><td>Room Type</td><td><?php echo $booking['type']; ?></td></tr>
    <tr><td>Price/night</td><td><?php echo $booking['price']; ?> BDT</td></tr>
    <tr><td>Check-in</td><td><?php echo $booking['check_in']; ?></td></tr>
    <tr><td>Check-out</td><td><?php echo $booking['check_out']; ?></td></tr>
    <tr><td>Status</td><td><?php echo strtoupper($booking['status']); ?></td></tr>
</table>

<br>
<p>Save your Booking ID: <b><?php echo $booking['id']; ?></b></p>

</body>
</html>
