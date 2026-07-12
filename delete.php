<?php
$conn = new mysqli("localhost", "root", "", "eventmanagement");

$id = $_GET['id'] ?? 0;

// delete in correct order
$conn->query("DELETE FROM payments WHERE booking_id='$id'");
$conn->query("DELETE FROM bookings WHERE booking_id='$id'");

header("Location: index.php");
?>