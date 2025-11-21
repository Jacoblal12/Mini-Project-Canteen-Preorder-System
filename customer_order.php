<style>
  body {
    font-family: Arial, sans-serif;
    background: #f8f9fa;
    padding: 20px;
    background-image: url('images/can.jpg');
    backdrop-filter: blur(8px);
    background-size: cover;
    background-attachment: fixed;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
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
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
  }

  table tr {
    background-color: #d6c6b8ff;
  }

  table tr:hover {
    background-color: #ffd3d3ff;
    transform: scale(1.01);
    transition: 0.2s;
  }

  .quantity-wrapper {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .quantity-wrapper button {
    width: 32px;
    height: 32px;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.2s;
  }

  .quantity-wrapper .b1 {
    background: coral;
    color: white;
  }

  .quantity-wrapper .b1:hover {
    background: #e06a4e;
  }

  .quantity-wrapper input {
    width: 55px;
    text-align: center;
    font-size: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 4px;
    background: #fff;
  }

  button {
    padding: 10px 18px;
    background: #007bff;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.2s;
  }

  button:hover {
    background: #0056b3;
  }

  .sold-out {
    color: red;
    font-weight: bold;
  }

  .back-button {
    padding: 10px 18px;
    background: goldenrod;
    /* custom color */
    border: none;
    color: black;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    transition: 0.2s;
  }

  .back-button:hover {
    background: #b8860b;
    /* darker goldenrod shade */
  }
</style>



<script>
  function increaseQuantity(mealName) {
    const qty = document.getElementById('qty_' + mealName);
    const current = parseInt(qty.value);
    const max = parseInt(qty.max);

    if (current < max) {
      qty.value = current + 1;
      updateTotal(mealName);
    }
  }

  function decreaseQuantity(mealName) {
    const qty = document.getElementById('qty_' + mealName);
    const current = parseInt(qty.value);
    const min = parseInt(qty.min);

    if (current > min) {
      qty.value = current - 1;
      updateTotal(mealName);
    }
  }

  function updateTotal(mealName) {
    const unitPrice = parseFloat(document.getElementById('unit_' + mealName).innerText);
    const qty = parseInt(document.getElementById('qty_' + mealName).value);
    const total = unitPrice * qty;
    document.getElementById('total_' + mealName).innerText = total.toFixed(2);
  }
</script>



<?php

include("connection.php");
session_start();

if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'student' && $_SESSION['role'] != 'teaching_staff')) {
  echo "<script>alert('Access denied!, Login first'); window.location.href='login.html';</script>";
  exit;
}

$today = date("Y-m-d");

$query = "SELECT name, MIN(price) AS price, Min(quantity) as quantity, available_date, GROUP_CONCAT(meal_time) AS times
          FROM meals
          WHERE available_date = CURDATE()
          GROUP BY name, available_date";

$result = mysqli_query($conn, $query);

echo "<a href='customer_dashboard.php' class='back-btn'>
  <button class='back-button'>Back 🚶‍➡️</button></a>";

echo "<form method='post' action='place_order.php'>";

echo "<table border='1' cellpadding='8' class='table'>
        <tr>
          <th>Meal Name</th>
          <th>Available Times</th>
          <th>Price(1)</th>
          <th>Quantity</th>
          <th>Total(item)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
  $meal_name = $row['name'];
  $times = explode(",", $row['times']); // Available slots for this meal
  $unit_price = $row['price'];
  $quant = $row['quantity'];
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

  echo "<td>
    ₹<span id='unit_$meal_name'>$unit_price</span>
  </td>";

  // Add the quantity picker for this meal
  echo "<td>";
  if ($quant > 0) {
    echo "<div class='quantity-wrapper'>
  <button type='button' onclick=\"decreaseQuantity('$meal_name')\" class=\"b1\">-</button>
  <input 
      type='number' 
      name='quantity[{$meal_name}]' 
      id='qty_$meal_name' 
      value='0' 
      min='0' 
      max='{$row['quantity']}' 
      readonly >
  <button type='button' onclick=\"increaseQuantity('$meal_name')\" class=\"b1\">+</button>
</div>";
  } else {
    echo "<div class='quantity-wrapper'>Sorry🥲 Sold out</div></td>";
  }

  echo "<td>
    ₹<span id='total_$meal_name'>0</span>
  </td>";

  echo "</tr>";
}

echo "</table>";

echo "<br><button type='submit'>Place Order</button>";
echo "</form>";
?>