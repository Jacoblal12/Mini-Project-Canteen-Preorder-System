<?php
include("connection.php");
session_start();

if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'student' && $_SESSION['role'] != 'teaching_staff')) {
    echo "<script>alert('Access denied!, Login first'); window.location.href='login.html';</script>";
    exit;
}

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Fetch the order to get quantity and meal_id
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id"));

    if ($order) {
        $meal_id = $order['meal_id'];
        $qty = $order['quantity'];

        // Update meals table (return the quantity)
        mysqli_query($conn, "UPDATE meals SET quantity = quantity + $qty WHERE id = $meal_id");

        // Delete order
        mysqli_query($conn, "DELETE FROM orders WHERE id = $order_id");

        echo "<script>alert('✅ Order cancelled'); window.location.href='customer_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Order not found'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request'); window.history.back();</script>";
}
