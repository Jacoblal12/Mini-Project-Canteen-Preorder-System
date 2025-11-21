<?php
include("connection.php");
session_start();

// ✅ Check user is logged in
if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'student' && $_SESSION['role'] != 'teaching_staff')) {
  echo "<script>alert('Access denied!, Login first'); window.location.href='login.html';</script>";
  exit;
}

$username = $_SESSION['username'];

// ✅ Get user ID
$user_result = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($user_result);
$user_id = $user['id'];

if (isset($_SESSION['last_order_ids']) && count($_SESSION['last_order_ids']) > 0) {
  $ids = implode(",", $_SESSION['last_order_ids']);
  $qry = "SELECT * FROM orders WHERE id IN ($ids)";
  $result = mysqli_query($conn, $qry);
} else {
  echo "<p style='color:white;'>❌ No recent order found.</p>";
  exit;
}


echo "<html><br>
                <body style='background-image: url(\"images/can.jpg\");backdrop-filter: blur(8px); background-size: cover;  display: flex;flex-direction: column; align-items: center; justify-content: center;';>
    <div style='
    background: #954221ff; 
    padding: 10px; 
    text-align: center; 
    font-size: 26px; 
    font-weight: bold; 
    border-radius: 8px;
    color: white;'>
    Please Take screenshot or save your tokens:
</div>
<br><br><br>";

if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $mi = mysqli_query($conn, "select * from meals where id= {$row['meal_id']} ");
    echo "  <div style=' 
               margin:5px; 
               background-color: #954221ff; 
               color:#fff; 
               font-size:20px; 
                display: flex;
               justify-content: center; 
               align-items: center;
            padding: 30px;
            border-radius: 8px;
            width: 200px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            '>
        {$row['id']} 
        {$mi->fetch_assoc()['name']}
        {$row['quantity']}
      </div><br><br>";;
  }
}
echo '<button onclick="window.location.href=\'customer_dashboard.php\'" style="color: #fff; background-color: #007bff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">HOME 🏠</button>';

echo "<br><br></body></html>";
