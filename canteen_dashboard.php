<?php
include("connection.php");
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'canteen') {
    echo "<script>alert('Access denied!'); window.location.href='login.php';</script>";
    exit;
}

$qry = "SELECT orders.id, users.username, meals.name AS meal_name, meals.meal_time,
               orders.quantity, orders.total_price, orders.order_date FROM orders
        JOIN meals ON orders.meal_id = meals.id
        JOIN users ON orders.user_id = users.id
        WHERE DATE(orders.order_date) = CURDATE()
        ORDER BY orders.id ASC";

$result = mysqli_query($conn, $qry);

$today = date("Y-m-d");
$qry1 = "SELECT * FROM meals WHERE available_date >= '$today'";
$qry2 = "Delete FROM meals WHERE available_date < CURDATE()";
$qry5 = "ALTER TABLE meals AUTO_INCREMENT = 1";
mysqli_query($conn, $qry5);
mysqli_query($conn, $qry2);

$result1 = mysqli_query($conn, $qry1);
?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="refresh" content="25">

    <title>
        .Dashboard.
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            /* sidebar width */
            height: 100vh;
            /* FULL height of screen */
            background: rgba(54, 58, 99, 0.95);
            /* violet shade */
            padding-top: 20px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            /* items stay at top */
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffcc00;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
        }

        .main-content {
            margin-left: 300px;
            /* Push content right to avoid overlap */
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .b {
            background: crimson;
            width: 220px;
            height: 50px;
            font-size: 15px;
            margin: 20px auto 0;
            display: block;
            transition: all 0.2s ease-in-out;
            border: none;
            border-radius: 5px;
        }

        .b {
            background: crimson;
            width: 220px;
            height: 50px;
            font-size: 15px;
            margin: 20px auto 0;
            display: block;
        }

        .b:hover {
            background: #b71c1c;
            transform: scale(1.08);
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Canteen Dashboard</h2>
        <a href="#">*📊 Sales Dashboard*</a>
        <a href="canteen_add.php">🍔 Add Meals</a>
        <a href="logout.php" onclick="return confirm('Log out?')">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>🍽️ All Orders Received</h2>

        <table>
            <tr>
                <th>Username</th>
                <th>Meal</th>
                <th>Time</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Date</th>
                <th>Token [PAID]</th>
            </tr>

            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
              <td>{$row['username']}</td>
              <td>{$row['meal_name']}</td>
              <td>{$row['meal_time']}</td>
              <td>{$row['quantity']}</td>
              <td>₹{$row['total_price']}</td>
              <td>{$row['order_date']}</td>
              <td>{$row['id']}</td>
            </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No orders found.</td></tr>";
            }
            ?>
        </table><br><br><br><br>
    </div>

</body>

</html>