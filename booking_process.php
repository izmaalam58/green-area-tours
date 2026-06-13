<?php
session_start();
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $package = $_POST['package'];
    $destination = $_POST['destination'];

    $sql = "INSERT INTO bookings (user_name, email, package, destination)
            VALUES ('$name', '$email', '$package', '$destination')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>