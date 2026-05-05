<?php
include 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

// New fields from the merged form
$no_of_rooms = $_POST['no_of_rooms'];
$checkin_date = $_POST['checkin_date'];
$checkout_date = $_POST['checkout_date'];
$available_room_no = $_POST['available_room_no'];
$payment_status = $_POST['payment_status'];

$sql = "INSERT INTO Customers (name, phone, email, address, no_of_rooms, checkin_date, checkout_date, available_room_no, payment_status)
        VALUES ('$name', '$phone', '$email', '$address', '$no_of_rooms', '$checkin_date', '$checkout_date', '$available_room_no', '$payment_status')";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #00b09b, #96c93d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            width: 400px;
        }

        h2 {
            color: #333;
        }

        .success {
            color: green;
            font-weight: bold;
            margin: 15px 0;
        }

        .error {
            color: red;
            font-weight: bold;
            margin: 15px 0;
        }

        .details {
            margin-top: 15px;
            text-align: left;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

        .details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
        }

        .badge-paid {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-not-paid {
            background: #ffebee;
            color: #c62828;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background: #00b09b;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }

        a:hover {
            background: #009688;
        }
    </style>

</head>
<body>

<div class="card">

<?php
if ($conn->query($sql) === TRUE) {
    // Optionally update the room status to 'Booked' so it won't show as available anymore
    $conn->query("UPDATE rooms SET status='Booked' WHERE room_id='$available_room_no'");

    echo "<h2>✅ Customer Added & Room Booked Successfully</h2>";
    $badge_class = ($payment_status == 'Paid') ? 'badge-paid' : 'badge-not-paid';
    echo "<div class='details'>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Room No:</strong> $available_room_no</p>
            <p><strong>Check-in:</strong> $checkin_date</p>
            <p><strong>Check-out:</strong> $checkout_date</p>
            <p><strong>Payment:</strong> <span class='badge $badge_class'>$payment_status</span></p>
          </div>";
} else {
    echo "<h2>❌ Error Occurred</h2>";
    echo "<p class='error'>" . $conn->error . "</p>";
}
?>

<a href="index.html">⬅ Back to Home</a>

</div>

</body>
</html>