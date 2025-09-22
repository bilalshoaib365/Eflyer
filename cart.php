<?php
include('config/db.php');
session_start();

// Agar user login nahi hai to login page pe bhej do
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_wallet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT wallet FROM users WHERE id=$user_id"))['wallet'];

// Add to cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    header("Location: cart.php");
    exit;
}

// Update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $product_id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    }
}

// Remove item
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Cart</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-100 p-6">
  <div class="bg-white/20 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-4xl">
    <h2 class="bg-gradient-to-r from-blue-900 to-blue-600 text-white text-center py-3 rounded-lg font-semibold text-xl mb-6">🛒 Your Shopping Cart</h2>
    <p class="text-gray-800 font-semibold mb-4">💰 Wallet Balance: <span class="text-blue-700">$<?php echo $user_wallet; ?></span></p>

    <?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
      <div class="text-center text-gray-700">
        <p class="mb-4">Your cart is empty!</p>
        <a href="index.php" class="bg-blue-900 text-white px-5 py-2 rounded-lg hover:opacity-90 transition">Shop Now</a>
      </div>
    <?php else: ?>
      <form method="POST" class="space-y-4">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-blue-900 text-white">
                <th class="p-3 rounded-tl-lg">Product</th>
                <th class="p-3">Price</th>
                <th class="p-3">Qty</th>
                <th class="p-3">Total</th>
                <th class="p-3 rounded-tr-lg">Action</th>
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
                <td class="p-3 text-blue-800">$<?php echo $product['price']; ?></td>
                <td class="p-3">
                  <input type="number" name="qty[<?php echo $product_id; ?>]" value="<?php echo $qty; ?>" min="1" class="w-16 px-2 py-1 border border-gray-300 rounded-lg text-center">
                </td>
                <td class="p-3 text-orange-600 font-bold">$<?php echo $total; ?></td>
                <td class="p-3">
                  <a href="cart.php?remove=<?php echo $product_id; ?>" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm">Remove</a>
                </td>
              </tr>
              <?php } ?>
              <tr class="bg-gray-100 font-bold">
                <td colspan="3" class="p-3 text-right">Grand Total</td>
                <td class="p-3 text-blue-900">$<?php echo $grand_total; ?></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="flex justify-between items-center mt-6">
          <button type="submit" name="update_cart" class="bg-blue-900 hover:bg-blue-800 text-white px-5 py-2 rounded-lg">Update Cart</button>
          <?php if ($user_wallet >= $grand_total): ?>
            <a href="checkout.php" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">Checkout</a>
          <?php else: ?>
            <p class="text-red-600 font-semibold">❌ Insufficient Balance to checkout</p>
          <?php endif; ?>
        </div>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
