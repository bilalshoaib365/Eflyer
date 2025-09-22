<?php
include('../config/db.php');
session_start();

if (!isset($_GET['id'])) {
    die("Order ID required!");
}
$order_id = intval($_GET['id']);

// Order fetch
$order = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id");
if (mysqli_num_rows($order) == 0) {
    die("Order not found!");
}
$order = mysqli_fetch_assoc($order);

// Order items fetch
$items = mysqli_query($conn, "
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id=$order_id
");

// Update status
if (isset($_POST['update_status'])) {
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: order_view.php?id=$order_id&updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Order View</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Order #<?php echo $order['id']; ?></h2>

    <?php if (isset($_GET['updated'])) { ?>
        <div class="alert alert-success">✅ Status updated successfully!</div>
    <?php } ?>

    <h4>Customer Info</h4>
    <ul>
        <li><b>Name:</b> <?php echo $order['fullname']; ?></li>
        <li><b>Email:</b> <?php echo $order['email']; ?></li>
        <li><b>Phone:</b> <?php echo $order['phone']; ?></li>
        <li><b>Address:</b> <?php echo $order['address']; ?></li>
    </ul>

    <h4>Order Items</h4>
    <table class="table table-bordered">
        <tr>
            <th>Product</th><th>Qty</th><th>Price</th><th>Total</th>
        </tr>
        <?php 
        $grand_total = 0;
        while ($item = mysqli_fetch_assoc($items)) {
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
            echo "<tr>
                    <td>{$item['name']}</td>
                    <td>{$item['quantity']}</td>
                    <td>\${$item['price']}</td>
                    <td>\${$total}</td>
                </tr>";
        }
        ?>
        <tr>
            <td colspan="3"><b>Grand Total</b></td>
            <td><b>$<?php echo $grand_total; ?></b></td>
        </tr>
    </table>

    <h4>Update Status</h4>
    <form method="POST">
        <div class="form-group">
            <select name="status" class="form-control" required>
                <option value="Pending" <?php if ($order['status']=="Pending") echo "selected"; ?>>Pending</option>
                <option value="Shipped" <?php if ($order['status']=="Shipped") echo "selected"; ?>>Shipped</option>
                <option value="Delivered" <?php if ($order['status']=="Delivered") echo "selected"; ?>>Delivered</option>
            </select>
        </div>
        <button type="submit" name="update_status" class="btn btn-success">Update</button>
        <a href="orders.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
