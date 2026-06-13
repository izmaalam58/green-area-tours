<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "green_area_tours";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>