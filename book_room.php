<?php
include 'db.php';

$customer_id = $_POST['customer_id'];
$room_id = $_POST['room_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

$total_amount = 2000;

$sql = "INSERT INTO Bookings (customer_id, room_id, check_in, check_out, total_amount)
        VALUES ($customer_id, $room_id, '$check_in', '$check_out', $total_amount)";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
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
            width: 350px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
        }

        h2 {
            color: #333;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .details {
            margin-top: 15px;
            text-align: left;
        }

        .details p {
            margin: 5px 0;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background: #ff7e5f;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }

        a:hover {
            background: #e96b50;
        }
    </style>

</head>
<body>

<div class="card">

<?php
if ($conn->query($sql) === TRUE) {
    $conn->query("UPDATE Rooms SET status='Booked' WHERE room_id=$room_id");

    echo "<h2>✅ Room Booked Successfully</h2>";
    echo "<p class='success'>Booking Confirmed</p>";

    echo "<div class='details'>
            <p><strong>Customer ID:</strong> $customer_id</p>
            <p><strong>Room ID:</strong> $room_id</p>
            <p><strong>Check-in:</strong> $check_in</p>
            <p><strong>Check-out:</strong> $check_out</p>
            <p><strong>Total Amount:</strong> ₹$total_amount</p>
          </div>";
} else {
    echo "<h2>❌ Booking Failed</h2>";
    echo "<p class='error'>" . $conn->error . "</p>";
}
?>

<a href="index.html">⬅ Back to Home</a>

</div>

</body>
</html>