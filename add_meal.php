<?php

include('connection.php');
session_start();

$meal = $_POST['meal'];
$time = $_POST['time'];
$quant = $_POST['quant'];
$price = $_POST['price'];
$btn = $_POST['submit'];

foreach ($time as $tim) {
    $qry = "INSERT INTO meals (name, available_date, meal_time, quantity, price)
              VALUES ('$meal',CURDATE(),'$tim','$quant','$price')";

    if (mysqli_query($conn, $qry)) {
        echo "<script>alert('Successful ✅'); window.location.href = 'canteen_add.php';</script>";
    } else {
        echo "<script>alert('Something went wrong'); window.history.back();</script>";
        exit;
    }
}
echo "<script>alert('Successful ✅'); window.location.href = 'canteen_add.php';</script>";
mysqli_close($conn);
