<?php
include('../config/db.php');
session_start();

if (!isset($_GET['id'])) {
    die("Product ID missing!");
}
$id = $_GET['id'];

// product delete
mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: products.php?msg=deleted");
exit;
