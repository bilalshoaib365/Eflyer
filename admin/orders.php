<?php
include('header.php');
include('../config/db.php');
session_start();

// Orders fetch
$result = mysqli_query($conn, "
    SELECT o.id, o.fullname, o.total, o.status, o.created_at 
    FROM orders o 
    ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #DDF4E7;
        }
        .table thead {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            color: white;
        }
        .table tbody tr:hover {
            background: rgba(37, 99, 235, 0.08);
            transition: 0.3s;
        }
        .btn {
            border-radius: 8px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
        }
        .badge-warning { background: #facc15; color: #000; }
        .badge-info { background: #3b82f6; color: #fff; }
        .badge-success { background: #22c55e; color: #fff; }
        .badge-secondary { background: #9ca3af; color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header mb-4">
        <h2 class="font-weight-bold"><i class="fa fa-boxes"></i> Orders Management</h2>
    </div>

    <table class="table table-bordered shadow-sm bg-white rounded">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['fullname']; ?></td>
                    <td><strong>$<?php echo $row['total']; ?></strong></td>
                    <td>
                        <?php
                        if ($row['status'] == "Pending") {
                            echo "<span class='badge badge-warning'>Pending</span>";
                        } elseif ($row['status'] == "Shipped") {
                            echo "<span class='badge badge-info'>Shipped</span>";
                        } elseif ($row['status'] == "Delivered") {
                            echo "<span class='badge badge-success'>Delivered</span>";
                        } else {
                            echo "<span class='badge badge-secondary'>Unknown</span>";
                        }
                        ?>
                    </td>
                    <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
                    <td class="text-center">
                        <a href="order_view.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-sm btn-primary">
                           <i class="fa fa-eye"></i> View
                        </a>
                        <a href="order_delete.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('⚠️ Are you sure you want to delete this order?');">
                           <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
