<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM guests WHERE email='$email'");
    $guest  = mysqli_fetch_assoc($result);

    if ($guest && password_verify($pass, $guest['password'])) {
        $_SESSION['guest_id']   = $guest['id'];
        $_SESSION['guest_name'] = $guest['name'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Wrong email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - Hotel</title></head>
<body>

<h1>Guest Login</h1>
<hr>
<a href="index.php">Home</a> | <a href="register.php">Register</a>
<hr>

<?php if ($error): ?>
    <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <table>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Login"></td>
        </tr>
    </table>
</form>

</body>
</html>
