<?php
include 'db.php';

// Fetch available rooms
$rooms = $conn->query("SELECT * FROM rooms WHERE status='Available'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Panel</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        .header {
            background: #2a5298;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            width: 400px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
        }

        .large-container {
            width: 600px;
        }

        h2, h3 {
            text-align: center;
            color: #333;
        }

        h3 {
            margin-top: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2a5298;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #1e3c72;
        }

        label.field-label {
            display: block;
            margin: 8px 0 2px 0;
            font-weight: bold;
            color: #555;
        }

        .no-room {
            color: red;
            text-align: center;
            padding: 20px;
        }
        
        /* Card-like structure for rooms */
        .room-container {
            max-height: 250px;
            overflow-y: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            padding: 15px;
            margin: 15px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }

        /* Custom scrollbar */
        .room-container::-webkit-scrollbar {
            width: 8px;
        }
        .room-container::-webkit-scrollbar-thumb {
            background: #bbb;
            border-radius: 4px;
        }
        .room-container::-webkit-scrollbar-thumb:hover {
            background: #888;
        }

        .room-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: 0.2s;
            cursor: pointer;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .room-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            border-color: #2a5298;
        }

        .room-card input[type="radio"] {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
            transform: scale(1.2);
        }

        .room-type {
            font-size: 16px;
            font-weight: bold;
            color: #2a5298;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .room-no {
            font-size: 14px;
            color: #666;
        }

        /* Payment status radio buttons */
        .payment-options {
            display: flex;
            gap: 15px;
            margin: 10px 0 15px 0;
        }

        .payment-option {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
            font-weight: bold;
            font-size: 14px;
        }

        .payment-option:hover {
            border-color: #2a5298;
        }

        .payment-option.paid {
            color: #2e7d32;
        }

        .payment-option.not-paid {
            color: #c62828;
        }

        .payment-option input[type="radio"]:checked ~ .pay-label-paid {
            color: #2e7d32;
        }

        .payment-option input[type="radio"] {
            transform: scale(1.3);
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>User Panel</h1>
</div>

<!-- Merged Add Customer & Book Room Form -->
<div class="container large-container">
    <h2>Customer & Room Booking</h2>
    <form action="add_customer.php" method="POST">
        
        <!-- Personal Details -->
        <h3>Personal Details</h3>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="address" placeholder="Address">
        
        <!-- Booking Details -->
        <h3>Booking Details</h3>
        <label class="field-label">Number of Rooms:</label>
        <input type="number" name="no_of_rooms" placeholder="e.g. 1" required min="1">

        <label class="field-label">Check-in Date:</label>
        <input type="date" name="checkin_date" required>
        
        <label class="field-label">Check-out Date:</label>
        <input type="date" name="checkout_date" required>

        <label class="field-label">Payment Status:</label>
        <div class="payment-options">
            <label class="payment-option paid">
                <input type="radio" name="payment_status" value="Paid" required>
                <span>✅ Paid</span>
            </label>
            <label class="payment-option not-paid">
                <input type="radio" name="payment_status" value="Not Paid">
                <span>❌ Not Paid</span>
            </label>
        </div>

        <h3>Select Available Room:</h3>
        <div class="room-container">
        <?php
        if ($rooms->num_rows > 0) {
            while($row = $rooms->fetch_assoc()) {
                echo "<label class='room-card'>
                        <input type='radio' name='available_room_no' value='".$row['room_id']."' required>
                        <div class='room-type'>".$row['room_type']."</div>
                        <div class='room-no'>Room No: ".$row['room_id']."</div>
                      </label>";
            }
        } else {
            echo "<div class='no-room' style='grid-column: 1 / -1;'>No rooms available at the moment.</div>";
        }
        ?>
        </div>
        
        <button type="submit">Submit & Book</button>
    </form>
</div>

</body>
</html>