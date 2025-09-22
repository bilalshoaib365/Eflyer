<?php
include('config/db.php');
session_start();

$wallet_balance = 0;
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0) {
    $uid = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT wallet FROM users WHERE id=$uid");
    if ($res && mysqli_num_rows($res) > 0) {
        $wallet_balance = mysqli_fetch_assoc($res)['wallet'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ecommerce</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<header class="bg-green shadow-md top-0 py-4 z-50">
  <div class="container mx-auto flex justify-between items-center py-4 px-6">
    <a href="index.php" class="flex items-center">
      <img src="images/eflyer_logo.png" alt="Eflyer Logo" class="h-20 w-auto object-contain">
    </a>

    <!-- Search Bar -->
    <form action="index.php" method="GET" class="flex w-1/2">
      <input type="text" name="q" placeholder="Search products..." class="flex-grow border px-4 py-2 rounded-l-lg focus:outline-none">
      <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-r-lg">Search</button>
    </form>

    <div class="flex items-center space-x-4">
      <?php if(isset($_SESSION['user_id'])): ?>
        <?php if($_SESSION['role'] === 'admin'): ?>
          <a href="admin/index.php" class="text-gray-700">Admin Panel</a>
        <?php endif; ?>

        <span class="text-gray-700 font-semibold">💰 $<?php echo $wallet_balance; ?></span>
        <a href="recharge.php" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm">Recharge</a>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm">Logout</a>
      
      <?php else: ?>
        <a href="login.php" class="bg-blue-900 hover:bg-blue-800 text-white px-3 py-1 rounded-lg text-sm">Login</a>
        <a href="register.php" class="bg-blue-900 hover:bg-blue-800 text-white px-3 py-1 rounded-lg text-sm">Register</a>
      <?php endif; ?> 

      <a href="cart.php" class="relative">🛒</a>
    </div>
  </div>
</header>
