<?php
include 'db.php';

// Handle Add Staff
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO staff (name, phone, role, salary) VALUES ('$name', '$phone', '$role', '$salary')";
    if ($conn->query($sql) === TRUE) {
        $msg = "✅ Staff added successfully!";
        $msg_type = "success";
    } else {
        $msg = "❌ Error: " . $conn->error;
        $msg_type = "error";
    }
}

// Handle Delete Staff
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM staff WHERE staff_id=$id");
    header("Location: manage_staff.php");
    exit();
}

// Fetch all staff
$staff = $conn->query("SELECT * FROM staff ORDER BY staff_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Staff</title>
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

        .content {
            width: 90%;
            max-width: 950px;
            margin: 30px auto;
        }

        /* Add Staff Form */
        .form-card {
            background: #2a2a40;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .form-card h2 {
            margin-top: 0;
            text-align: center;
            color: #667eea;
        }

        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .form-row input, .form-row select {
            flex: 1;
            min-width: 150px;
            padding: 10px 12px;
            border: 1px solid #444;
            border-radius: 6px;
            background: #1e1e2f;
            color: white;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-row input::placeholder {
            color: #888;
        }

        .form-row input:focus, .form-row select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-add {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #5a67d8;
        }

        /* Messages */
        .msg {
            text-align: center;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .msg.success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .msg.error {
            background: #ffebee;
            color: #c62828;
        }

        /* Staff Table */
        .table-wrapper {
            background: #2a2a40;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            overflow-x: auto;
        }

        .table-wrapper h2 {
            text-align: center;
            color: #667eea;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            padding: 12px 15px;
            text-align: center;
            font-size: 14px;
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

        .btn-delete {
            background: #e53935;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-delete:hover {
            background: #c62828;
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
    <h1>Manage Staff</h1>
</div>

<div class="content">

    <!-- Add Staff Form -->
    <div class="form-card">
        <h2>Add New Staff</h2>

        <?php if (isset($msg)) { ?>
            <div class="msg <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <input type="text" name="name" placeholder="Staff Name" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
            </div>
            <div class="form-row">
                <select name="role" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="Receptionist">Receptionist</option>
                    <option value="Housekeeping">Housekeeping</option>
                    <option value="Chef">Chef</option>
                    <option value="Security">Security</option>
                    <option value="Manager">Manager</option>
                    <option value="Waiter">Waiter</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
                <input type="number" name="salary" placeholder="Salary (₹)" required min="0">
            </div>
            <button type="submit" class="btn-add">+ Add Staff</button>
        </form>
    </div>

    <!-- Staff List Table -->
    <div class="table-wrapper">
        <h2>All Staff Members</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Salary (₹)</th>
                <th>Action</th>
            </tr>

            <?php
            if ($staff->num_rows > 0) {
                while($row = $staff->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['staff_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['role']}</td>
                        <td>₹" . number_format($row['salary']) . "</td>
                        <td>
                            <a href='manage_staff.php?delete={$row['staff_id']}' class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this staff?')\">🗑 Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='no-data'>No staff records found.</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

<a class="back-link" href="admin.html">⬅ Back to Admin</a>

</body>
</html>
