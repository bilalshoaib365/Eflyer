<?php
include('config/db.php');
session_start();

// Agar user login nahi hai
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Agar cart empty hai
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-100'>
            <div class='bg-white/20 backdrop-blur-md shadow-lg rounded-2xl p-8 max-w-lg text-center'>
              <h2 class='text-red-600 text-xl font-bold mb-4'>❌ Your cart is empty!</h2>
              <a href='index.php' class='bg-blue-900 text-white px-6 py-2 rounded-lg hover:opacity-90 transition'>Shop Now</a>
            </div>
          </div>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Wallet balance
$user_wallet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT wallet FROM users WHERE id=$user_id"))['wallet'];

// Place order
if (isset($_POST['place_order'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Total calculate
    $total = 0;
    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");
        $product = mysqli_fetch_assoc($result);
        $total += $product['price'] * $qty;
    }

    // Wallet check
    if ($user_wallet < $total) {
        echo "<div class='min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-100'>
                <div class='bg-white/20 backdrop-blur-md shadow-lg rounded-2xl p-8 max-w-lg text-center'>
                  <h2 class='text-red-600 text-xl font-bold mb-4'>❌ Insufficient Balance!</h2>
                  <p class='mb-4'>Your Wallet: <span class='text-blue-700 font-bold'>$$user_wallet</span> | Required: <span class='text-orange-600 font-bold'>$$total</span></p>
                  <a href='cart.php' class='bg-blue-900 text-white px-6 py-2 rounded-lg hover:opacity-90 transition'>Go back to Cart</a>
                </div>
              </div>";
        exit;
    }

    // Save order
    mysqli_query($conn, "INSERT INTO orders (user_id, fullname, email, phone, address, total) 
        VALUES ($user_id, '$fullname', '$email', '$phone', '$address', '$total')");

    $order_id = mysqli_insert_id($conn);

    // Order items
    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");
        $product = mysqli_fetch_assoc($result);
        $price = $product['price'];

        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES ($order_id, $product_id, $qty, $price)");
    }
   // Wallet se amount cut karo
    $new_balance = $user_wallet - $total;
    mysqli_query($conn, "UPDATE users SET wallet=$new_balance WHERE id=$user_id");

    // Cart clear
    $_SESSION['cart'] = [];

    // ✅ Redirect to homepage with success flag
    header("Location: index.php?order=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-100 p-6">
  <div class="bg-white/20 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-3xl">
    <h2 class="bg-gradient-to-r from-blue-900 to-blue-600 text-white text-center py-3 rounded-lg font-semibold text-xl mb-6">🛍 Checkout</h2>

    <p class="mb-4 text-gray-800 font-semibold">💰 Wallet Balance: <span class="text-blue-700">$<?php echo $user_wallet; ?></span></p>

    <h3 class="text-lg font-bold text-gray-800 mb-3">🛒 Your Order</h3>
    <div class="overflow-x-auto mb-6">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-blue-900 text-white">
            <th class="p-3 rounded-tl-lg">Product</th>
            <th class="p-3">Qty</th>
            <th class="p-3">Price</th>
            <th class="p-3 rounded-tr-lg">Total</th>
          </tr>
        </thead>
        <tbody class="bg-white/40">
          <?php
          $grand_total = 0;
          foreach ($_SESSION['cart'] as $product_id => $qty) {
              $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");
              $product = mysqli_fetch_assoc($result);
              $total = $product['price'] * $qty;
              $grand_total += $total;
          ?>
          <tr class="border-b border-gray-200">
            <td class="p-3 font-semibold text-gray-800"><?php echo $product['name']; ?></td>
            <td class="p-3"><?php echo $qty; ?></td>
            <td class="p-3 text-blue-800">$<?php echo $product['price']; ?></td>
            <td class="p-3 text-orange-600 font-bold">$<?php echo $total; ?></td>
          </tr>
          <?php } ?>
          <tr class="bg-gray-100 font-bold">
            <td colspan="3" class="p-3 text-right">Grand Total</td>
            <td class="p-3 text-blue-900">$<?php echo $grand_total; ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <h3 class="text-lg font-bold text-gray-800 mb-3">📦 Shipping Details</h3>
    <form method="POST" class="space-y-4">
      <input type="text" name="fullname" placeholder="Full Name" required class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 focus:ring-2 focus:ring-blue-500">
      <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 focus:ring-2 focus:ring-blue-500">
      <input type="text" name="phone" placeholder="Phone" required class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 focus:ring-2 focus:ring-blue-500">
      <textarea name="address" placeholder="Address" required class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 focus:ring-2 focus:ring-blue-500"></textarea>

      <button type="submit" name="place_order" class="w-full bg-gradient-to-r from-blue-900 to-blue-600 text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">Place Order</button>
    </form>
  </div>
</body>
</html>
