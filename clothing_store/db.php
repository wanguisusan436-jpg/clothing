<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "clothing_store";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>