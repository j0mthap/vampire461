<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "vampire_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");
?>
