<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - CCMS</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="auth-page">
    <div class="container">
        <div class="form-card">
            <div class="icon">
                <img src="assets/CCMS_logo.png" alt="College Logo" class="college-logo">
            </div>
            <h1>Forgot Password</h1>
            <p class="subtitle">Enter your registered email to reset password</p>

            <form method="POST" action="reset_password.php">
                <?php include('errors.php'); ?>
                <div class="form-group">
                    <label for="email">Registered Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="student@college.edu" required>
                </div>

                <button type="submit" name="verify_email" class="btn-sign-in">
                    Verify Email →
                </button>
            </form>

            <p class="register-link" style="margin-top: 20px; text-align: center;">
                <a href="login.php">Back to Login</a>
            </p>
        </div>
    </div>

    <script src="js/common.js"></script>
</body>
</html>
