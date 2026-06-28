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

    // check email exists
    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("Email already registered");
    }

    // hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO students 
        (full_name, admission_id, department, email, phone, password)
        VALUES
        ('$full_name','$admission_id','$department','$email','$phone','$hashed_password')";

    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
        exit();
    } else {
        die("Registration failed");
    }
}

/* =====================
   STUDENT LOGIN
===================== */

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id']   = $row['student_id'];
            $_SESSION['full_name']    = $row['full_name'];
            $_SESSION['admission_id'] = $row['admission_id'];
            $_SESSION['email']        = $row['email'];

            header("Location: student.php");
            exit();
}
 else {
            die("Incorrect password");
        }
    } else {
        die("Email not found");
    }
}
