<?php
$host = "localhost";
$user = "u157752058_pay";
$pass = "mn8kQ5?V";
$dbname = "u157752058_pay";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
