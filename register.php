<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM guests WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email is already registered.";
    } else {
        mysqli_query($conn, "INSERT INTO guests (name, email, phone, password) VALUES ('$name','$email','$phone','$pass')");
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register - Hotel</title></head>
<body>

<h1>Guest Registration</h1>
<hr>
<a href="index.php">Home</a> | <a href="login.php">Login</a>
<hr>

<?php if ($error): ?>
    <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <table>
        <tr>
            <td>Name:</td>
            <td><input type="text" name="name" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>Phone:</td>
            <td><input type="text" name="phone" required></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Register"></td>
        </tr>
    </table>
</form>

</body>
</html>
