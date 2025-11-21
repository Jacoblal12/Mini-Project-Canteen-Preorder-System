<?php
include("connection.php");
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'canteen') {
    echo "<script>alert('Access denied!'); window.location.href='login.php';</script>";
    exit;
}

$today = date("Y-m-d");
$result1 = mysqli_query($conn, "SELECT * FROM meals WHERE available_date >= '$today'");
?>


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

        button {
            padding: 8px 14px;
            background: green;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        button:hover {
            background: #36bc79ff;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <h2>🍱 All Meals Available</h2>
    <table cellpadding='8'>
        <tr>
            <th>Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result1)) {
            echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['available_date']}</td>
            <td>{$row['meal_time']}</td>
            <td>{$row['quantity']}</td>
            <td>{$row['price']}</td>
            <td><a href='delete_meal.php?id={$row['id']}' onclick=\"return confirm('Delete this meal?')\">Delete</a></td>
          </tr>";
        }

        echo "<form method='POST' action='add_meal.php'>;
            <tr>
              <td><input type='text' name='meal' placeholder='Name'></td>
              <td>$today</td>
              <td><input type='checkbox' name='time[]' value='break-1'> Break-1
              <input type='checkbox' name='time[]'' value='lunch'> Lunch
              <input type='checkbox' name='time[]' value='break-2'> Break-2</td>
              <td><input type='text' name='quant' placeholder='Quantity'></td>
              <td><input type='text' name='price' placeholder='Price'></td>
              <td><input type='submit' name='submit' value='Add'></td>
            </tr>
          </form>";

        ?>
    </table><br><br>
    <a href="canteen_dashboard.php"><button class="b">Dashboard 🚶‍➡️</button></a>

</body>

</html>