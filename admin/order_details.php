<?php
include('../config/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<h2>Please <a href='login.php'>login</a> to see order details.</h2>";
    exit;
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify order belongs to logged-in user
$order = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id AND user_id=$user_id");
if (mysqli_num_rows($order) == 0) {
    echo "<h2>Order not found!</h2>";
    exit;
}
$order = mysqli_fetch_assoc($order);

// Order items
$items = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id=$order_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Order #<?php echo $order['id']; ?> Details</h2>
    <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
    <p><strong>Total:</strong> $<?php echo $order['total']; ?></p>
    <p><strong>Placed On:</strong> <?php echo $order['created_at']; ?></p>

    <h4>Items</h4>
    <table class="table table-bordered">
        <tr>
            <th>Product</th><th>Quantity</th><th>Price</th><th>Subtotal</th>
        </tr>
        <?php while ($item = mysqli_fetch_assoc($items)) { ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo $item['price']; ?></td>
                <td>$<?php echo $item['price'] * $item['quantity']; ?></td>
            </tr>
        <?php } ?>
    </table>

    <a href="user_orders.php" class="btn btn-secondary">⬅ Back to Orders</a>
</div>
</body>
</html>
