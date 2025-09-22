<?php
$host = "localhost";
$user = "root";   // apna MySQL username
$pass = "";       // apna MySQL password
$db   = "ecommerce"; // apna DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
