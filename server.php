<?php
session_start();
require "config/db.php";

/* =====================
   STUDENT REGISTRATION
===================== */

if (isset($_POST['register'])) {
    $full_name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $admission_id = mysqli_real_escape_string($conn, $_POST['admission_id']);
    $department   = mysqli_real_escape_string($conn, $_POST['department']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $phone        = mysqli_real_escape_string($conn, $_POST['phone']);
    $password     = $_POST['password'];
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        $_SESSION['errors'] = ["Passwords do not match."];
        header("Location: register.php");
        exit();
    }

    // check email exists
    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['errors'] = ["Email already registered."];
        header("Location: register.php");
        exit();
    }

    // hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO students 
        (full_name, admission_id, department, email, phone, password)
        VALUES
        ('$full_name','$admission_id','$department','$email','$phone','$hashed_password')";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = ["Registration successful! Please login."];
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['errors'] = ["Registration failed. Please try again."];
        header("Location: register.php");
        exit();
    }
}

/* =====================
   LOGIN (ALL ROLES)
===================== */

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'] ?? 'student';

    if ($role === 'student') {
        $result = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])) {
                $_SESSION['role']         = 'student';
                $_SESSION['student_id']   = $row['student_id'];
                $_SESSION['full_name']    = $row['full_name'];
                $_SESSION['admission_id'] = $row['admission_id'];
                $_SESSION['email']        = $row['email'];
                header("Location: student.php");
                exit();
            } else {
                $_SESSION['errors'] = ["Incorrect password."];
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = ["Email not found for student role."];
            header("Location: login.php");
            exit();
        }
    } elseif ($role === 'faculty') {
        $result = mysqli_query($conn, "SELECT * FROM faculty WHERE email='$email'");
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])) {
                $_SESSION['role']       = 'faculty';
                $_SESSION['faculty_id'] = $row['faculty_id'];
                $_SESSION['full_name']  = $row['full_name'];
                $_SESSION['email']      = $row['email'];
                // Redirect to faculty dashboard if available, or stay with alert
                $_SESSION['success'] = ["Logged in successfully as Faculty."];
                header("Location: login.php");
                exit();
            } else {
                $_SESSION['errors'] = ["Incorrect password."];
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = ["Email not found for faculty role."];
            header("Location: login.php");
            exit();
        }
    } elseif ($role === 'admin') {
        $result = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])) {
                $_SESSION['role']       = 'admin';
                $_SESSION['admin_id']    = $row['admin_id'];
                $_SESSION['full_name']  = $row['admin_name'];
                $_SESSION['email']      = $row['email'];
                $_SESSION['success'] = ["Logged in successfully as Admin."];
                header("Location: login.php");
                exit();
            } else {
                $_SESSION['errors'] = ["Incorrect password."];
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = ["Email not found for admin role."];
            header("Location: login.php");
            exit();
        }
    }
}

/* =====================
   AJAX: SUBMIT COMPLAINT
===================== */

if (isset($_POST['action']) && $_POST['action'] === 'submit_complaint') {
    header('Content-Type: application/json');

    if (!isset($_SESSION['student_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $student_id   = $_SESSION['student_id'];
    $raw_category = $_POST['category'] ?? 'Others';
    
    // Normalize category for DB Enum ('Infrastructure','Academic','Billing','Others')
    $category_map = [
        'infrastructure' => 'Infrastructure',
        'academic'       => 'Academic',
        'billing'        => 'Billing',
        'others'         => 'Others'
    ];
    $category = $category_map[strtolower($raw_category)] ?? 'Others';

    $priority     = mysqli_real_escape_string($conn, $_POST['priority'] ?? 'Medium');
    $is_anonymous = isset($_POST['anonymous']) ? 1 : 0;
    $title        = mysqli_real_escape_string($conn, $_POST['subject'] ?? '');
    $description  = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if (empty($title) || empty($description)) {
        echo json_encode(['status' => 'error', 'message' => 'Subject and Description are required.']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO complaints (student_id, category, title, description, priority, is_anonymous, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issssi", $student_id, $category, $title, $description, $priority, $is_anonymous);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Complaint submitted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database insert failed: ' . $stmt->error]);
    }
    $stmt->close();
    exit();
}

/* =====================
   AJAX: FETCH COMPLAINTS
===================== */

if (isset($_GET['action']) && $_GET['action'] === 'fetch_complaints') {
    header('Content-Type: application/json');

    if (!isset($_SESSION['student_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $stmt = $conn->prepare("SELECT complaint_id, category, title, description, priority, is_anonymous, status, created_at FROM complaints WHERE student_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    $stmt->close();

    echo json_encode(['status' => 'success', 'complaints' => $complaints]);
    exit();
}
?>
