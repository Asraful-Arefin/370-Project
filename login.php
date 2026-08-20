<?php
session_start();
require 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM Users 
            WHERE email = '$email' 
            AND role = '$role'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Wrong password!";
        }

    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>BRACU Parking Login</title>

    <style>

        body {
            font-family: Arial;
            background-color: #eeeeee;
        }

        .login-box {
            width: 350px;
            margin: 100px auto;
            padding: 25px;
            background-color: white;
            border: 1px solid #ccc;
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #003366;
            color: white;
            border: none;
        }

        .error {
            color: red;
            text-align: center;
        }

    </style>

</head>

<body>

<div class="login-box">

    <h2>BRACU Parking</h2>

    <p style="text-align:center;">
        Parking Management System
    </p>

    <?php
    if ($message != "") {
        echo "<p class='error'>$message</p>";
    }
    ?>

    <form method="POST">

        <label>Email:</label>

        <input
            type="email"
            name="email"
            placeholder="Enter email"
            required
        >

        <label>Password:</label>

        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <label>Role:</label>

        <select name="role" required>

            <option value="">Select Role</option>

            <option value="student">Student</option>

            <option value="faculty">Faculty</option>

            <option value="staff">Staff</option>

            <option value="visitor">Visitor</option>

            <option value="admin">Admin</option>

        </select>

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>
