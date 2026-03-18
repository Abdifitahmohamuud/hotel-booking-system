<?php
$host     = "mysql"; // service name from docker-compose
$user     = "root";
$password = "root";
$database = "hotel_management";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>