<?php
include("connection.php");

$today = date("Y-m-d");
$qry = "SELECT * FROM meals WHERE available_date >= '$today' order by meal_time";
$result = mysqli_query($conn, $qry);

echo "<table border='1' cellpadding='8'>
        <tr>
          <th>Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Action</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
  echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['available_date']}</td>
            <td>{$row['meal_time']}</td>
            <td>{$row['quantity']}</td>
            <td>{$row['price']}</td>
            <td><a href='delete_meal.php?id={$row['id']}' onclick=\"return confirm('Delete this meal?')\">Delete</a></td>
          </tr>";
}
echo "</table>";
