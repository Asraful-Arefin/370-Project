<?php
require 'db_connect.php';

// SELECT Queries
$user_result = mysqli_query($conn, "SELECT * FROM Users");
$slot_result = mysqli_query($conn, "SELECT * FROM Parking_Slots");
?>
<!DOCTYPE html>
<html>
<head>
    <title>BRACU Parking - View Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1, h2 { color: #003366; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #003366; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .logout { display: inline-block; margin-bottom: 20px; color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <h1>BRAC University Parking Management</h1>
    <a href="login.php" class="logout">&larr; Logout</a>

    <h2>1. Users Table (SELECT * FROM Users)</h2>
    <table>
        <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($user_result)) { ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['role']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>2. Parking Slots Table (SELECT * FROM Parking_Slots)</h2>
    <table>
        <tr>
            <th>Slot ID</th>
            <th>Zone ID</th>
            <th>Slot Number</th>
            <th>Status</th>
        </tr>
        <?php while ($slot = mysqli_fetch_assoc($slot_result)) { ?>
        <tr>
            <td><?php echo $slot['slot_id']; ?></td>
            <td><?php echo $slot['zone_id']; ?></td>
            <td><?php echo $slot['slot_number']; ?></td>
            <td><strong><?php echo $slot['status']; ?></strong></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>