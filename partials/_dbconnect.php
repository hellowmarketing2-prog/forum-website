<?php
// InfinityFree database settings
// Update these values from your cPanel > MySQL Databases
$servername = "localhost"; // InfinityFree MySQL host
$username   = "root";        // e.g. if0_41402885_idiscuss
$password   = "";
$database   = "idiscuss";            // e.g. if0_41402885_idiscuss

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
