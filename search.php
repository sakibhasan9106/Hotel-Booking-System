<?php
session_start();
include 'db.php';

$booking = null;
$error   = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];

    $result = mysqli_query($conn, "
        SELECT bookings.*, rooms.room_number, rooms.type, rooms.price,
               guests.name, guests.email
        FROM bookings
        JOIN rooms  ON bookings.room_id  = rooms.id
        JOIN guests ON bookings.guest_id = guests.id
        WHERE bookings.id = '$booking_id'
    ");

    $booking = mysqli_fetch_assoc($result);

    if (!$booking) {
        $error = "No booking found with this ID.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Search Booking - Hotel</title></head>
<body>

<h1>Search Booking</h1>
<hr>
<a href="index.php">Home</a>
<hr>

<form method="POST">
    Enter Booking ID: <input type="number" name="booking_id" required>
    <input type="submit" value="Search">
</form>

<br>

<?php if ($error): ?>
    <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($booking): ?>
<h2>Booking Found</h2>
<table border="1" cellpadding="8">
    <tr><td>Booking ID</td><td><?php echo $booking['id']; ?></td></tr>
    <tr><td>Guest Name</td><td><?php echo $booking['name']; ?></td></tr>
    <tr><td>Email</td><td><?php echo $booking['email']; ?></td></tr>
    <tr><td>Room</td><td><?php echo $booking['room_number']; ?> (<?php echo $booking['type']; ?>)</td></tr>
    <tr><td>Check-in</td><td><?php echo $booking['check_in']; ?></td></tr>
    <tr><td>Check-out</td><td><?php echo $booking['check_out']; ?></td></tr>
    <tr><td>Status</td><td><?php echo strtoupper($booking['status']); ?></td></tr>
</table>
<?php endif; ?>

</body>
</html>
