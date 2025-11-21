<?php
include("connection.php");
session_start();
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>

    <style>
        body,
        html {
            margin: 0;
            height: 100%;
            font-family: Arial, sans-serif;

        }


        .background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('images/can.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            /* blur the background */
            z-index: -1;
            /* behind content */
        }

        .content {
            position: relative;
            z-index: 1;
            /* display: flex; */
            height: 100%;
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

        /* Main content */
        .main-content {
            margin-left: 300px;
            /* Push content right to avoid overlap */
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #ffd5d5ff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #007bff;
            color: #fff;
        }

        tr:hover {
            background: #ffd3d3ff;
            transform: scale(1.01);
            transition: 0.2s;
        }

        button {
            padding: 6px 10px;
            background: crimson;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: darkred;
        }
    </style>
</head>

<body>
    <div class="background"></div>
    <div class="content">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Customer Dashboard</h2>
            <a href="user_profile.php">👤 Profile</a>
            <a href="customer_order.php">🍔 Order</a>
            <a href="logout.php" onclick="return confirm('Log out?')">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h3>📦 My Orders</h3>
            <table>
                <tr>
                    <th>Meal Name</th>
                    <th>Timing</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php
                $result = mysqli_query($conn, "SELECT orders.id, meals.name AS meal_name, meals.meal_time, orders.quantity, orders.total_price, orders.order_date 
        FROM orders
        JOIN meals ON orders.meal_id = meals.id
        WHERE orders.user_id = (SELECT id FROM users WHERE username='$username')
        ORDER BY orders.order_date DESC");

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
            <td>{$row['meal_name']}</td>
            <td>{$row['meal_time']}</td>
            <td>{$row['quantity']}</td>
            <td>₹{$row['total_price']}</td>
            <td>{$row['order_date']}</td>
            <td>
              <form method='POST' action='cancel_order.php' onsubmit=\"return confirm('Cancel this order?');\">
                <input type='hidden' name='order_id' value='{$row['id']}'>
                <button type='submit'>Cancel ❌</button>
              </form>
            </td>
          </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No orders found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>

</html>