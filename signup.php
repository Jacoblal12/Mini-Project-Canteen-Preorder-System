<?php
include('connection.php');
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

$uname = strtolower($_POST['uname']);
$pwd = $_POST['pwd'];
$role = $_POST['role'];
$dept = $_POST['dept'];

$tid = isset($_POST['tid']) && $role === 'teaching_staff' ? $_POST['tid'] : NULL;

// HASH THE PASSWORD
$hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);

if ($role === 'teaching_staff') {
    $qry = "INSERT INTO users (username, password, role, Tid, department) 
            VALUES ('$uname', '$hashed_pwd', '$role', '$tid', '$dept')";
} else {
    $qry = "INSERT INTO users (username, password, role, Tid, department) 
            VALUES ('$uname', '$hashed_pwd', '$role', NULL, '$dept')";
}

if (mysqli_query($conn, $qry)) {
    header("Location: login.html");
    exit();
} else {
    echo "<script>
            alert('❌ Username already taken! Please choose another.');
            window.location.href = 'signup.html';
          </script>";
    exit();
}

mysqli_close($conn);
