<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .navbar {
      background: linear-gradient(90deg, #0f172a, #1e293b, #334155); /* premium gradient */
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .navbar-nav .nav-link {
      color: #e2e8f0 !important;
      transition: 0.3s;
    }
    .navbar-nav .nav-link:hover {
      color: #38bdf8 !important; /* cyan hover */
    }
    .profile-dropdown {
      color: #e2e8f0 !important;
      cursor: pointer;
    }
    .dropdown-menu {
      background: #1e293b;
      border: none;
    }
    .dropdown-menu a {
      color: #e2e8f0 !important;
      transition: 0.3s;
    }
    .dropdown-menu a:hover {
      background: #334155;
      color: #38bdf8 !important;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <a class="navbar-brand text-white" href="index.php">
    <i class="fa-solid fa-chart-line"></i> Admin Panel
  </a>
  <button class="navbar-toggler text-white" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa fa-home"></i> Home</a></li>
      <li class="nav-item"><a class="nav-link" href="products.php"><i class="fa fa-box"></i> Products</a></li>
      <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a></li>
      <li class="nav-item"><a class="nav-link" href="users.php"><i class="fa fa-users"></i> Users</a></li>

      <!-- Profile dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle profile-dropdown" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
          <i class="fa fa-user-circle"></i> Admin
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <a class="dropdown-item" href="settings.php"><i class="fa fa-cog"></i> Settings</a>
          <a class="dropdown-item" href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </div>
      </li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
