<?php
include("../Assest/Connection/Connection.php");
session_start();

$userId = $_SESSION['uid'];
$bookingId = $_GET['bid'];

// Fetch booking
$selBooking = "SELECT b.*, s.slot_no, s.slot_price, p.plot_details, u.user_name, u.user_contact
               FROM tbl_booking b
               INNER JOIN tbl_slot s ON b.slot_id=s.slot_id
               INNER JOIN tbl_plot p ON s.plot_id=p.plot_id
               INNER JOIN tbl_user u ON b.user_id=u.user_id
               WHERE b.booking_id='$bookingId' AND b.user_id='$userId'";
$resBooking = $Con->query($selBooking);
$booking = $resBooking->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Slot | Booking Receipt</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .ticket-container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
        }

        .booking-id {
            font-size: 14px;
            color: #555;
        }

        .ticket-body {
            font-size: 15px;
            color: #333;
        }

        .detail-card {
            margin-bottom: 8px;
        }

        .detail-label {
            font-weight: bold;
            color: #2c3e50;
        }

        .amount-section {
            margin-top: 15px;
            padding: 10px;
            border: 2px dashed #28a745;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }

        .qr-code {
            text-align: center;
            margin-top: 15px;
        }

        .ticket-footer {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
            color: #555;
        }

        .action-buttons {
            text-align: center;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        button i {
            margin-right: 5px;
        }

        button:first-child {
            background: #007bff;
            color: #fff;
        }

        button:last-child {
            background: #6c757d;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="ticket-container">
        <div class="ticket-header">
            <div class="logo"><i class="fas fa-car"></i> ParkingReceipt</div>
            <div class="booking-id">Booking #<?php echo $bookingId; ?></div>
        </div>

        <div class="ticket-body">
            <div class="detail-card">
                <div class="detail-label">Plot</div>
                <div><?php echo $booking['plot_details']  ?></div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Slot</div>
                <div>Slot <?php echo $booking['slot_no']; ?> (₹<?php echo $booking['slot_price']; ?>/hr)</div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Booking Date</div>
                <div><?php echo $booking['booking_date']; ?></div>
            </div>
            <div class="detail-card">
                <div class="detail-label">From</div>
                <div><?php echo $booking['booking_fromdatetime']; ?></div>
            </div>
            <div class="detail-card">
                <div class="detail-label">To</div>
                <div><?php echo $booking['booking_todatetime']; ?></div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Vehicle Number</div>
                <div><?php echo $booking['user_vehicleno']; ?></div>
            </div>
            <div class="detail-card">
                <div class="detail-label">Booked By</div>
                <div><?php echo $booking['user_name'] . " (" . $booking['user_contact'] . ")"; ?></div>
            </div>

            <div class="amount-section">
                Total Amount Paid: ₹<?php echo $booking['booking_amount']; ?>
            </div>

            <div class="qr-code">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=ParkingBooking<?php echo $bookingId; ?>" alt="QR Code">
            </div>

            <div class="ticket-footer">
                Thank you for booking with us! <br> Please arrive on time and park responsibly.
            </div>
        </div>

        <div class="action-buttons">
            <button onclick="window.print()"><i class="fas fa-print"></i> Print Receipt</button>
            <button onclick="window.location.href='HomePage.php'"><i class="fas fa-home"></i> Back to Home</button>
        </div>
    </div>
</body>

</html>