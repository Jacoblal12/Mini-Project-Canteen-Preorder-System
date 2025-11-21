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
$total = 0;

// ✅ Store orders for display
$order_summary = [];
$inserted_order_ids = [];
if (isset($_POST['orders']) && isset($_POST['quantity'])) {
	foreach ($_POST['orders'] as $meal_name => $slots) {
		$qty = intval($_POST['quantity'][$meal_name]);

		// ✅ Get meal price from DB (for safety)
		$price_result = mysqli_query($conn, "SELECT price FROM meals WHERE name='$meal_name' AND available_date=CURDATE() LIMIT 1");
		$meal = mysqli_fetch_assoc($price_result);
		$unit_price = $meal['price'];

		$total_price = $unit_price * $qty;

		foreach ($slots as $slot) {
			// ✅ Insert into orders table
			$query = "INSERT INTO orders (user_id, meal_id, order_date, quantity, total_price)
                VALUES ('$user_id',
                        (SELECT id FROM meals WHERE name='$meal_name' AND meal_time='$slot' AND available_date=CURDATE() LIMIT 1),
                        CURDATE(),
                        '$qty',
                        '$total_price')";

			$qry = "UPDATE meals 
                SET quantity = quantity - $qty 
                WHERE name = '$meal_name' AND available_date = CURDATE()";

			mysqli_query($conn, $qry);

			if (!mysqli_query($conn, $query)) {
				echo "<script>alert('❌ Error placing order for $meal_name ($slot)'); window.history.back();</script>";
				exit;
			} else {
				$inserted_order_ids[] = mysqli_insert_id($conn);
			}
		}

		// ✅ Save details for displaying later
		$order_summary[] = [
			'meal' => $meal_name,
			'qty' => $qty,
			'price' => $total_price
		];
	}

	$_SESSION['last_order_ids'] = $inserted_order_ids;

	echo "<script>alert('✅ Order for $username placed successfully!');</script>";
} else {
	echo "<script>alert('❌ No meals selected'); window.history.back();</script>";
	exit;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>

<head>
	<title>Payment page 📠💸💳</title>

	<style>
		body {
			font-family: Arial, sans-serif;
			background: #f2f2f2;
			padding: 20px;
			background-image: url('images/can.jpg');
			backdrop-filter: blur(8px);
			background-size: cover;
			background-repeat: no-repeat;
		}

		.profile {
			background: #d6c6b8ff;
			padding: 30px;
			border-radius: 10px;
			width: 320px;
			min-height: 350px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
			transition: transform 0.2s ease-in-out;
			margin: 0 auto;
		}

		.total-price {
			text-align: right;
		}
	</style>

	<script>
		function cl() {
			if (verifyUPI()) {
				alert("Payment successful ✅");
				window.location.href = 'token.php';
			} else {
				alert("Payment Unsuccessful ❌");
			}

		}

		function verifyUPI() {
			const upi = document.getElementById('upi_id').value.trim();
			const btn = document.getElementById('verify_btn');

			// Must contain exactly one '@'
			const atCount = (upi.match(/@/g) || []).length;
			if (atCount !== 1) {
				alert("Wrong UPI ID.");
				btn.style.backgroundColor = ""; // reset color
				return;
			}

			// Check alphanumeric on both sides
			const parts = upi.split('@');
			const regex = /^[a-zA-Z0-9]+$/;
			if (!regex.test(parts[0]) || !regex.test(parts[1])) {
				alert("Only alphanumeric characters are allowed except '@'.");
				btn.style.backgroundColor = ""; // reset color
				return;
			}

			// Valid UPI: turn button green
			btn.style.backgroundColor = "green";
			btn.style.color = "white";
			alert("✅ UPI ID verified!");
			return true
		}
	</script>

</head>

<body>
	<form method="post" action="">
		<div class="profile">
			<h2>👤 My Order Summary</h2>

			<?php foreach ($order_summary as $order): ?>
				<p><strong>Meal:</strong> <?= htmlspecialchars($order['meal']); ?></p>
				<p><strong>Quantity:</strong> <?= htmlspecialchars($order['qty']); ?></p>
				<p class="total-price"><strong>Price:</strong>₹<?= htmlspecialchars($order['price']); ?></p>
				<?php $total += $order['price']; ?>
				<hr>
			<?php endforeach; ?>

			<p class="total-price"><strong>Total Price:</strong> ₹<?= htmlspecialchars($total); ?></p>
			<p><strong>Consumer:</strong> <?= htmlspecialchars($username); ?></p><br>

			<!-- UPI input + verify button -->
			<div style="margin-top: 20px;">
				<input
					type="text"
					id="upi_id"
					placeholder="upi id:- abc123@sbi"
					style="padding: 8px; width: 250px;"
					required>
				<button
					type="button"
					id="verify_btn"
					onclick="verifyUPI()"
					style="padding: 8px 12px; margin-left: 5px; cursor: pointer;">Verify</button>
			</div>

			<button type="button" style="width: 270px; text-align: center; color: dodgerblue;" onclick="cl()">Pay</button>
		</div>
	</form>
</body>

</html>