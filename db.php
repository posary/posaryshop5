<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bosary_shop";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
