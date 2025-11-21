<?php
include("connection.php");

// Default: show today’s feedback
$date = date("Y-m-d");
if (isset($_GET['feedback_date'])) {
    $date = $_GET['feedback_date'];
}

$query = "SELECT f.id, u.username, f.message, f.feedback_date
          FROM feedback f
          JOIN users u ON f.user_id = u.id
          WHERE f.feedback_date = '$date'
          ORDER BY f.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback View</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        input[type=date] {
            padding: 6px;
        }

        button {
            padding: 6px 12px;
            cursor: pointer;
            background: #007bff;
            color: white;
            border: none;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <h2>Feedbacks for Canteen</h2>

    <form method="GET" action="">
        <label for="feedback_date">Select Date: </label>
        <input type="date" name="feedback_date" id="feedback_date" value="<?php echo $date; ?>">
        <button type="submit">View</button>
    </form>

    <table>
        <tr>
            <th>User</th>
            <th>Feedback</th>
            <th>Date</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['message']}</td>
                        <td>{$row['feedback_date']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No feedback found for $date.</td></tr>";
        }
        ?>
    </table>
</body>

</html>