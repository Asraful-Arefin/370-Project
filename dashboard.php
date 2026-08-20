<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>BRACU Parking Dashboard</title>

    <style>

        body {
            font-family: Arial;
            margin: 0;
            background-color: #eeeeee;
        }

        .header {
            background-color: #003366;
            color: white;
            padding: 20px;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .box {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
        }

        h2 {
            color: #003366;
        }

        .logout {
            color: red;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #003366;
            color: white;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>BRAC University Parking Management</h1>

    <p>
        Welcome,
        <b><?php echo $_SESSION['name']; ?></b>
    </p>

    <p>
        Role:
        <b><?php echo $_SESSION['role']; ?></b>
    </p>

    <a href="logout.php" style="color:white;">
        Logout
    </a>

</div>


<div class="container">

    <div class="box">

        <h2>My Account</h2>

        <p>
            <b>Name:</b>
            <?php echo $_SESSION['name']; ?>
        </p>

        <p>
            <b>Email:</b>
            <?php echo $_SESSION['email']; ?>
        </p>

        <p>
            <b>Role:</b>
            <?php echo $_SESSION['role']; ?>
        </p>

    </div>


    <div class="box">

        <h2>Parking Management</h2>

        <table>

            <tr>
                <th>Option</th>
                <th>Action</th>
            </tr>

            <tr>
                <td>My Vehicles</td>
                <td>
                    <a href="#">View Vehicles</a>
                </td>
            </tr>

            <tr>
                <td>Parking Slots</td>
                <td>
                    <a href="#">View Slots</a>
                </td>
            </tr>

            <tr>
                <td>Reservations</td>
                <td>
                    <a href="#">View Reservations</a>
                </td>
            </tr>

            <tr>
                <td>Parking Records</td>
                <td>
                    <a href="#">View Records</a>
                </td>
            </tr>

            <tr>
                <td>Payments</td>
                <td>
                    <a href="#">View Payments</a>
                </td>
            </tr>

            <tr>
                <td>Notifications</td>
                <td>
                    <a href="#">View Notifications</a>
                </td>
            </tr>

        </table>

    </div>

</div>

</body>

</html>
