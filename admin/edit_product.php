<?php
include('../config/db.php');
session_start();

// product id lena
if (!isset($_GET['id'])) {
    die("Product ID missing!");
}
$id = $_GET['id'];

// product fetch karo
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

// form submit hone par update
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    // Agar new image upload hui
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
        $update_image = ", image='$image'";
    } else {
        $update_image = "";
    }

    $query = "UPDATE products 
              SET name='$name', price='$price', description='$description', category='$category' $update_image 
              WHERE id=$id";
    mysqli_query($conn, $query);

    header("Location: products.php?msg=updated");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-200">

  <div class="bg-white/30 backdrop-blur-lg shadow-2xl rounded-2xl p-8 w-full max-w-2xl border border-white/20">
    <h2 class="text-2xl font-bold text-center mb-6 bg-gradient-to-r from-purple-700 to-blue-500 bg-clip-text text-transparent">
      <i class="fa fa-pen-to-square mr-2"></i> Edit Product
    </h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-5">
      <!-- Name -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-tag mr-1"></i> Product Name</label>
        <input type="text" name="name" value="<?= $product['name'] ?>" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
      </div>

      <!-- Price -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-dollar-sign mr-1"></i> Price</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-green-500 outline-none">
      </div>

      <!-- Description -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-align-left mr-1"></i> Description</label>
        <textarea name="description" rows="3" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"><?= $product['description'] ?></textarea>
      </div>

      <!-- Category -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-list mr-1"></i> Category</label>
        <input type="text" name="category" value="<?= $product['category'] ?>" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-purple-500 outline-none">
      </div>

      <!-- Current Image -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-image mr-1"></i> Current Image</label>
        <div class="flex items-center space-x-4">
          <img src="../uploads/<?= $product['image'] ?>" alt="Product Image" class="w-20 h-20 rounded-lg shadow-md border">
          <input type="file" name="image" 
            class="flex-1 px-4 py-2 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-pink-500 outline-none">
        </div>
      </div>

      <!-- Actions -->
      <div class="flex justify-between items-center pt-4">
        <a href="products.php" 
          class="px-6 py-3 rounded-xl bg-gradient-to-r from-gray-400 to-gray-300 text-white font-semibold shadow-md hover:scale-105 transition transform">
          <i class="fa fa-arrow-left mr-2"></i> Cancel
        </a>
        <button type="submit" name="update" 
          class="px-6 py-3 rounded-xl bg-gradient-to-r from-green-600 to-green-400 text-white font-semibold shadow-md hover:scale-105 transition transform">
          <i class="fa fa-save mr-2"></i> Update Product
        </button>
      </div>
    </form>
  </div>

</body>
</html>
    