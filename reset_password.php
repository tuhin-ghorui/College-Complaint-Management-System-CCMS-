<?php
require "config/db.php";
session_start();

/* =====================
   VERIFY EMAIL
===================== */

if (isset($_POST['verify_email'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");

    if (mysqli_num_rows($check) == 1) {
        $_SESSION['reset_email'] = $email;
    } else {
        die("Email not found. <a href='forgot_password.php'>Try again</a>");
    }
}

/* =====================
   RESET PASSWORD
===================== */

if (isset($_POST['reset_password'])) {

    if (!isset($_SESSION['reset_email'])) {
        header("Location: login.php");
        exit();
    }

    $new_password = $_POST['new_password'];
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    $email = $_SESSION['reset_email'];

    mysqli_query($conn, "UPDATE students SET password='$hashed' WHERE email='$email'");

    unset($_SESSION['reset_email']);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h2>Reset Password</h2>

<form method="POST">
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <button type="submit" name="reset_password">Update Password</button>
</form>

</body>
</html>
