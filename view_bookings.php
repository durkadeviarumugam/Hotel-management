<?php
include 'db.php';

$sql = "SELECT customer_id, name, phone, email, address, no_of_rooms, checkin_date, checkout_date, available_room_no, payment_status 
        FROM Customers ORDER BY customer_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bookings</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #1e1e2f;
            color: white;
        }

        .header {
            background: #111;
            padding: 15px;
            text-align: center;
        }

        .table-wrapper {
            width: 95%;
            max-width: 1100px;
            margin: 30px auto;
            background: #2a2a40;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            padding: 12px 15px;
            text-align: center;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        th:first-child { border-radius: 8px 0 0 0; }
        th:last-child { border-radius: 0 8px 0 0; }

        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #3a3a55;
            font-size: 14px;
        }

        tr:hover td {
            background: #33334d;
        }

        .badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 12px;
            font-size: 12px;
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

        .no-data {
            text-align: center;
            padding: 30px;
            color: #aaa;
        }

        .back-link {
            display: block;
            text-align: center;
            margin: 25px auto;
            text-decoration: none;
            background: #667eea;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            width: fit-content;
        }

        .back-link:hover {
            background: #5a67d8;
        }
    </style>

</head>
<body>

<div class="header">
    <h1>Booking Details</h1>
</div>

<div class="table-wrapper">
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Rooms</th>
        <th>Room No</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Payment</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $badge_class = ($row['payment_status'] == 'Paid') ? 'badge-paid' : 'badge-not-paid';
        echo "<tr>
                <td>{$row['customer_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['email']}</td>
                <td>{$row['address']}</td>
                <td>{$row['no_of_rooms']}</td>
                <td>{$row['available_room_no']}</td>
                <td>{$row['checkin_date']}</td>
                <td>{$row['checkout_date']}</td>
                <td><span class='badge $badge_class'>{$row['payment_status']}</span></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='10' class='no-data'>No bookings found.</td></tr>";
}
?>

</table>
</div>

<a class="back-link" href="admin.html">⬅ Back to Admin</a>

</body>
</html>