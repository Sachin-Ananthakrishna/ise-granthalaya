<?php
$connection = mysqli_connect("localhost", "root", "", "Granthalaya");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 for security
mysqli_set_charset($connection, "utf8");
?>
