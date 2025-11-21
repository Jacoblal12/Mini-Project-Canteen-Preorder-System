<?php
include("connection.php");
session_start();

$password = $_POST['pwd'];

// ✅ Case 1: Teacher login using Tid
if (isset($_POST['tid']) && !empty($_POST['tid'])) {
    $tid = $_POST['tid'];
    $query = "SELECT * FROM users WHERE Tid = '$tid' AND role = 'teaching_staff'";
}
// ✅ Case 2: Normal login using username
elseif (isset($_POST['uname']) && !empty($_POST['uname'])) {
    $username = strtolower($_POST['uname']);
    $query = "SELECT * FROM users WHERE username = '$username'";
} else {
    echo "<script>alert('❌ Invalid login request.'); window.history.back();</script>";
    exit;
}

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    // 🔐 Verify hashed password
    if (password_verify($password, $user['password'])) {

        // Store session values
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['tid'] = $user['Tid']; // null for students

        // Redirect based on role
        if ($user['role'] == 'canteen') {
            header("Location: canteen_dashboard.php");
        } elseif ($user['role'] == 'student' || $user['role'] == 'teaching_staff') {
            header("Location: customer_dashboard.php");
        }

        exit();
    } else {
        echo "<script>alert('❌ Incorrect password'); window.history.back();</script>";
        exit();
    }
} else {
    echo "<script>alert('❌ No user found'); window.history.back();</script>";
    exit();
}

mysqli_close($conn);
