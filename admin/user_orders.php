<?php
include('../config/db.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<h2>Please <a href='login.php'>login</a> to see your orders.</h2>";
    exit;
}

$user_id = $_SESSION['user_id'];

// User ke orders fetch karo
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>📦 My Orders</h2>
    <?php if (mysqli_num_rows($orders) > 0) { ?>
        <table class="table table-bordered">
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php while ($order = mysqli_fetch_assoc($orders)) { ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td>$<?php echo $order['total']; ?></td>
                    <td><?php echo ucfirst($order['status']); ?></td>
                    <td><?php echo $order['created_at']; ?></td>
                    <td>
                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>You have not placed any orders yet. <a href="index.php">Shop Now</a></p>
    <?php } ?>
</div>
</body>
</html>
