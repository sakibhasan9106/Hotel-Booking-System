<?php
session_start();
include 'db.php';

if (!isset($_SESSION['guest_id'])) {
    header("Location: login.php");
    exit();
}

$room_id = $_GET['room_id'];
$result  = mysqli_query($conn, "SELECT * FROM rooms WHERE id='$room_id'");
$room    = mysqli_fetch_assoc($result);

if (!$room || $room['status'] != 'available') {
    echo "Room not available.";
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guest_id  = $_SESSION['guest_id'];

    if ($check_in >= $check_out) {
        $error = "Check-out date must be after check-in date.";
    } else {
        mysqli_query($conn, "INSERT INTO bookings (guest_id, room_id, check_in, check_out) VALUES ('$guest_id','$room_id','$check_in','$check_out')");
        $booking_id = mysqli_insert_id($conn);
        mysqli_query($conn, "UPDATE rooms SET status='booked' WHERE id='$room_id'");
        header("Location: confirm.php?booking_id=$booking_id");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Book Room - Hotel</title></head>
<body>

<h1>Book Room</h1>
<hr>
<a href="index.php">Home</a>
<hr>

<h2>Room Details</h2>
<table border="1" cellpadding="8">
    <tr><td>Room Number</td><td><?php echo $room['room_number']; ?></td></tr>
    <tr><td>Type</td><td><?php echo $room['type']; ?></td></tr>
    <tr><td>Price</td><td><?php echo $room['price']; ?> BDT / night</td></tr>
</table>

<br>

<?php if ($error): ?>
    <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<h2>Your Details</h2>
<form method="POST">
    <table>
        <tr>
            <td>Check-in Date:</td>
            <td><input type="date" name="check_in" required></td>
        </tr>
        <tr>
            <td>Check-out Date:</td>
            <td><input type="date" name="check_out" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Confirm Booking"></td>
        </tr>
    </table>
</form>

</body>
</html>
