<?php
include('../config/db.php');
session_start();

// Example counts (replace with your actual queries)
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders"))['c'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products"))['c'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as s FROM orders"))['s'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
   body {
      background-color: #DDF4E7;  /* 👈 ab fix ho gaya */
      min-height: 100vh;
    }
    .navbar {
      border-radius: 0 0 12px 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }   


    .dashboard-card {
      border-radius: 16px;
      padding: 24px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .dashboard-card:hover {
      transform: translateY(-5px);
    }
    .card-icon {
      font-size: 40px;
      opacity: 0.8;
    }
  </style>
</head>
<body>

<?php include('header.php'); ?> <!-- header include -->

<div class="container mt-5">
  <h2 class="mb-4 font-weight-bold">📊 Admin Dashboard</h2>
  <div class="row">
    
    <div class="col-md-3 mb-4">
      <div class="dashboard-card" style="background: linear-gradient(135deg,#2563eb,#1e40af);">
        <div>
          <h4><?php echo $total_users; ?></h4>
          <p>Users</p>
        </div>
        <i class="fa fa-users card-icon"></i>
      </div>
    </div>

    <div class="col-md-3 mb-4">
      <div class="dashboard-card" style="background: linear-gradient(135deg,#059669,#065f46);">
        <div>
          <h4><?php echo $total_orders; ?></h4>
          <p>Orders</p>
        </div>
        <i class="fa fa-shopping-cart card-icon"></i>
      </div>
    </div>

    <div class="col-md-3 mb-4">
      <div class="dashboard-card" style="background: linear-gradient(135deg,#d97706,#b45309);">
        <div>
          <h4><?php echo $total_products; ?></h4>
          <p>Products</p>
        </div>
        <i class="fa fa-box card-icon"></i>
      </div>
    </div>

    <div class="col-md-3 mb-4">
      <div class="dashboard-card" style="background: linear-gradient(135deg,#dc2626,#991b1b);">
        <div>
          <h4>$<?php echo $total_revenue; ?></h4>
          <p>Revenue</p>
        </div>
        <i class="fa fa-dollar-sign card-icon"></i>
      </div>
    </div>

  </div>
</div>

</body>
</html>
