<?php
$host = "localhost:3307"; // use new port
$user = "root";
$pass = "";
$db   = "real_estate_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>




