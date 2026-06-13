<?php
include 'config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request: ID missing");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM bookings WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: my_bookings.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>