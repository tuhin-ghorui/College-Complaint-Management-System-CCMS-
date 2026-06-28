<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Complaint Management System - Login</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="auth-page">
    <div class="container">
        <div class="form-card">
            <div class="icon">
                <img src="assets/CCMS_logo.png" alt="College Logo" class="college-logo">
            </div>
            <h1>College Complaint Management System</h1>
            <p class="subtitle">Sign in to continue</p>
            
            <form method="POST" action="server.php">
                <?php include('errors.php'); ?>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group forgot-link">
                    <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                </div>


                <div class="form-group">
                    <label for="role">Login As</label>
                    <select id="role" name="role" required>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" name="login" class="btn-sign-in">
                    <span>→</span> Sign In
                </button>
            </form>

            <p class="register-link">
                New student? <a href="register.php">Register here</a>
            </p>
        </div>
    </div>

    <script src="js/common.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
