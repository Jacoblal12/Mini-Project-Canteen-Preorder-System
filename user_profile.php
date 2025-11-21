<?php
include("connection.php");
session_start();

if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'student' && $_SESSION['role'] != 'teaching_staff')) {
  echo "<script>alert('Access denied!, Login first'); window.location.href='login.html';</script>";
  exit;
}

$username = $_SESSION['username'];
$user_result = mysqli_query($conn, "SELECT id, role, Department FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($user_result);
$user_role = $user['role'];
$user_dept = $user['Department'];
?>

<!DOCTYPE html>
<html>

<head>
  <title>Profile 👤</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url('images/can.jpg');
      backdrop-filter: blur(8px);
      background-size: cover;
      background-attachment: fixed;
      min-height: 90vh;
      padding: 40px;
      text-align: center;
    }

    .profile {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      display: inline-block;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
    }
  </style>
</head>

<body>
  <a href="customer_dashboard.php" class="back-btn">
    <button class="b">Back🚶‍➡️</button>
  </a>

  <div class="profile">
    <h2>👤 My Profile</h2>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
    <p><strong>Role:</strong> <?php echo htmlspecialchars($user_role); ?></p>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($user_dept); ?></p>
    <a href="logout.php"><button>Logout 🚶‍➡️</button></a>
  </div>
</body>

</html>