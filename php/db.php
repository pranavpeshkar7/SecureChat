<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "secure_chat";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Function to check if connection is alive
function is_connected($conn) {
    return $conn && mysqli_ping($conn);
}
?>