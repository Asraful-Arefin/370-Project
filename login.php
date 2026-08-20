<?php
require 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM Users WHERE email = '$email' AND role = '$role'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        header("Location: view_data.php");
        exit();
    } else {
        $message = "User not found! Check your email and role.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>BRACU Parking - Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 50px; background-color: #f4f4f4; }
        .box { width: 320px; margin: auto; padding: 25px; background: white; border: 1px solid #ccc; border-radius: 5px; }
        h2 { text-align: center; color: #003366; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #003366; color: white; border: none; margin-top: 15px; cursor: pointer; font-weight: bold; }
        .error { color: red; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="box">
        <h2>BRACU Parking Login</h2>
        
        <?php if ($message != "") echo "<p class='error'>$message</p>"; ?>

        <form method="POST" action="login.php">
            <label>Email Address:</label>
            <input type="email" name="email" value="tanvir.ahmed@g.bracu.ac.bd" required>

            <label>User Role:</label>
            <select name="role">
                <option value="Student">Student</option>
                <option value="Faculty">Faculty</option>
                <option value="Staff">Staff</option>
                <option value="Visitor">Visitor</option>
            </select>

            <button type="submit">Login (SELECT Query)</button>
        </form>
    </div>

</body>
</html>