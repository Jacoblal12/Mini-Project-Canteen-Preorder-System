<?php
session_start();
include("connection.php");
$username = $_SESSION['username'];

// ✅ Get user ID
$user_result = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($user_result);

// Handle form submission
if (isset($_POST['submit'])) {
    $user_id = $user['id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $today = date("Y-m-d");

    $query = "INSERT INTO feedback (user_id, message, feedback_date) 
              VALUES ('$user_id', '$message', '$today')";
    if (mysqli_query($conn, $query)) {
        $success = "Feedback submitted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        textarea {
            width: 100%;
            height: 120px;
            padding: 10px;
        }

        button {
            padding: 8px 16px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .message {
            margin-bottom: 10px;
            color: green;
        }

        .error {
            margin-bottom: 10px;
            color: red;
        }

        .b {
            padding: 8px 14px;
            background: green;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .b:hover {
            background: #36bc79ff;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <h2>Submit Your Feedback</h2>
    <?php if (isset($success)) echo "<p class='message'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="">
        <textarea name="message" placeholder="Type your feedback here..." required></textarea><br><br>
        <button type="submit" name="submit">Submit Feedback</button>
    </form><br><br>
    <a href="customer_dashboard.php"><button class="b">Dashboard 🚶‍➡️</button></a>
</body>

</html>