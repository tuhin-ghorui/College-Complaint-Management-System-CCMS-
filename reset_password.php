<?php
require "config/db.php";
session_start();

/* =====================
   VERIFY EMAIL
===================== */
if (isset($_POST['verify_email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $stmt  = $conn->prepare("SELECT student_id FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['reset_email'] = $email;
    } else {
        $_SESSION['errors'] = ["Email not found in student records."];
        header("Location: forgot_password.php");
        exit();
    }
    $stmt->close();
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
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password !== $confirm_password) {
        $_SESSION['errors'] = ["Passwords do not match."];
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $email  = $_SESSION['reset_email'];

        $stmt = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed, $email);
        $stmt->execute();
        $stmt->close();

        unset($_SESSION['reset_email']);
        $_SESSION['success'] = ["Password updated successfully! Please login with your new password."];
        header("Location: login.php");
        exit();
    }
}

// If user direct accesses without valid reset session
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - CCMS</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="auth-page">
    <div class="container">
        <div class="form-card">
            <div class="icon">
                <img src="assets/CCMS_logo.png" alt="College Logo" class="college-logo">
            </div>
            <h1>Reset Password</h1>
            <p class="subtitle">Set a new password for <?php echo htmlspecialchars($_SESSION['reset_email']); ?></p>

            <form method="POST" action="reset_password.php">
                <?php include('errors.php'); ?>
                <div class="form-group">
                    <label for="new_password">New Password <span class="required">*</span></label>
                    <input type="password" id="new_password" name="new_password" placeholder="Minimum 6 characters" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password <span class="required">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>
                </div>

                <button type="submit" name="reset_password" class="btn-sign-in">
                    Update Password →
                </button>
            </form>

            <p class="register-link" style="margin-top: 20px; text-align: center;">
                <a href="login.php">Cancel & Return to Login</a>
            </p>
        </div>
    </div>

    <script src="js/common.js"></script>
</body>
</html>
