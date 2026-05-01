<?php
require_once './config/db.php';

header('Content-Type: application/json');

if (!isset($_GET['name']) || empty($_GET['name'])) {
    echo json_encode([]);
    exit();
}

$name = $conn->real_escape_string($_GET['name']);

$query = "SELECT b.id, b.status, b.check_in, b.check_out, r.room_no, r.type, h.name as hotel_name 
          FROM bookings b 
          JOIN rooms r ON b.room_id = r.id 
          JOIN hotels h ON b.hotel_id = h.id 
          WHERE b.guest_name = '$name' 
          ORDER BY b.id DESC";

$result = $conn->query($query);
$bookings = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

echo json_encode($bookings);
?>
