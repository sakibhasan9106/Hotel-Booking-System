<?php
session_start();
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM rooms WHERE status='available'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hotel Booking System</title>
</head>
<body>

<h1>Hotel Booking System</h1>
<hr>

<p>
    <?php if (isset($_SESSION['guest_id'])): ?>
        Welcome, <?php echo $_SESSION['guest_name']; ?> |
        <a href="my_bookings.php">My Bookings</a> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a> |
        <a href="register.php">Register</a>
    <?php endif; ?>
    | <a href="search.php">Search Booking</a>
</p>
<hr>

<h2>Available Rooms</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Room No</th>
        <th>Type</th>
        <th>Price (per night)</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['room_number']; ?></td>
        <td><?php echo $row['type']; ?></td>
        <td><?php echo $row['price']; ?> BDT</td>
        <td><a href="book.php?room_id=<?php echo $row['id']; ?>">Book Now</a></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
