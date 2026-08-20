<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "brac_parking"
);

if (!$conn) {

    die("Connection failed: " . mysqli_connect_error());

}

?>
