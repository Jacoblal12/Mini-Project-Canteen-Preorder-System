<!-- <!DOCTYPE html>
<html>
<head>
  <title>Student Dashboard</title>
  <style>
    body { font-family: Arial; margin: 20px; }
    h2 { color: #444; }
    .meal-box { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
    .actions { margin-top: 20px; }
  </style>
</head>
<body>

  <h2>Welcome, [Student Name]</h2>

  <h3>Today's Available Meals</h3>
   This section will be dynamically loaded from PHP 
  <div id="today-meals" display="flex" justify-content="center">
    <p>Loading meals...</p>
  </div>

  <div class="actions" >
    <a href="order_meal.html">📅 Pre-Order a Meal</a><br><br>
    <a href="my_orders.html">🧾 View My Orders</a><br><br>
    <a href="logout.php">🚪 Logout</a>
  </div>

</body>
</html> -->

<?php
include("connection.php");

$today = date("Y-m-d");

$query = "SELECT name, available_date, GROUP_CONCAT(meal_time) AS times
          FROM meals
          WHERE available_date = '$today'
          GROUP BY name, available_date";

$result = mysqli_query($conn, $query);

echo "<form method='post' action='place_order.php'>";

echo "<table border='1' cellpadding='8'>
        <tr>
          <th>Meal Name</th>
          <th>Available Times</th>
          <th>Quantity</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
  $meal_name = $row['name'];
  $times = explode(",", $row['times']); // Available slots for this meal

  echo "<tr>
          <td>$meal_name</td>
          <td>";

  // Show checkboxes for available slots only
  foreach ($times as $slot) {
    echo "<label>
            <input type='checkbox' name='orders[{$meal_name}][]' value='$slot'> $slot
          </label> ";
  }

  echo "</td>";

  // Add the quantity picker for this meal
  echo "<td>
    <div class='quantity-wrapper'>
      <button type='button' onclick=\"decreaseQuantity('$meal_name')\">-</button>
      <input type='number' name='quantity[{$meal_name}]' id='qty_$meal_name' value='1' min='1' readonly>
      <button type='button' onclick=\"increaseQuantity('$meal_name')\">+</button>
    </div>
  </td>";

  echo "</tr>";
}

echo "</table>";

echo "<button type='submit'>Place Order</button>";
echo "</form>";
?>



