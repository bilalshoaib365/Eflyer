<?php
include('header.php');
include('../config/db.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Products</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #DDF4E7;
        }
        .table thead {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
        }
        .table tbody tr:hover {
            background: rgba(37, 99, 235, 0.05);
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
        .search-box {
            max-width: 250px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header mb-4">
        <h2 class="font-weight-bold"><i class="fa fa-box"></i> Products Management</h2>
        <form method="GET" class="form-inline">
            <input type="text" name="q" class="form-control search-box" placeholder="🔍 Search product...">
            <button type="submit" class="btn btn-primary ml-2">Search</button>
        </form>
        <a href="add_product.php" class="btn btn-success ml-3">+ Add Product</a>
    </div>

    <table class="table table-bordered shadow-sm bg-white rounded">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $where = "";
        if (isset($_GET['q']) && $_GET['q'] != "") {
            $search = mysqli_real_escape_string($conn, $_GET['q']);
            $where = "WHERE name LIKE '%$search%' OR category LIKE '%$search%'";
        }

        $result = mysqli_query($conn, "SELECT * FROM products $where ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>\${$row['price']}</td>
                <td>{$row['category']}</td>
                <td><img src='../uploads/{$row['image']}' width='50' class='rounded'></td>
                <td>
                    <a href='edit_product.php?id={$row['id']}' class='btn btn-primary btn-sm'>
                        <i class='fa fa-edit'></i> Edit
                    </a>
                    <a href='delete_product.php?id={$row['id']}'
                       class='btn btn-danger btn-sm'
                       onclick='return confirm(\"⚠️ Are you sure you want to delete this product?\");'>
                       <i class='fa fa-trash'></i> Delete
                    </a>
                </td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
