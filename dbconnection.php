<?php
$host = "localhost";
$username = "root";
$password = "";
$databasename = "healthline_db";
$connection = mysqli_connect($host, $username, $password, $databasename);
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
// ✅ Set charset (important)
mysqli_set_charset($connection, "utf8mb4");
?>
