<?php
include("connection.php");

// ✅ This grabs the id from the URL like ?id=3
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Safety: Escape the ID to prevent SQL injection (optional if using prepared statements)
    $id = mysqli_real_escape_string($conn, $id);

    $qry = "DELETE FROM meals WHERE id = $id";

    if (mysqli_query($conn, $qry)) {
        echo "<script>alert('✅ Meal deleted successfully'); window.location.href='canteen_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting meal'); window.history.back();</script>";
    }

    mysqli_close($conn);
} else {
    echo "<script>alert('No meal ID received'); window.history.back();</script>";
}
