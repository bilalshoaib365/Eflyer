<?php
include('../config/db.php');

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    mysqli_query($conn, "INSERT INTO products (name, description, price, category, image) 
        VALUES ('$name', '$desc', '$price', '$category', '$image')");
    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-200">

  <div class="bg-white/30 backdrop-blur-lg shadow-2xl rounded-2xl p-8 w-full max-w-2xl border border-white/20">
    <h2 class="text-2xl font-bold text-center mb-6 bg-gradient-to-r from-blue-700 to-blue-500 bg-clip-text text-transparent">
      <i class="fa fa-plus-circle mr-2"></i> Add New Product
    </h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-5">
      <!-- Name -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-tag mr-1"></i> Product Name</label>
        <input type="text" name="name" placeholder="Enter product name" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
      </div>

      <!-- Description -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-align-left mr-1"></i> Description</label>
        <textarea name="description" rows="3" placeholder="Enter product description" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
      </div>

      <!-- Price -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-dollar-sign mr-1"></i> Price</label>
        <input type="number" step="0.01" name="price" placeholder="Enter price" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-green-500 outline-none">
      </div>

      <!-- Category -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-list mr-1"></i> Category</label>
        <select name="category" 
          class="w-full px-4 py-3 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-purple-500 outline-none">
          <option value="Fashion">Fashion</option>
          <option value="Jewellery">Jewellery</option>
          <option value="Electronics">Electronics</option>
        </select>
      </div>

      <!-- Image -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1"><i class="fa fa-image mr-1"></i> Product Image</label>
        <input type="file" name="image" 
          class="w-full px-4 py-2 rounded-lg bg-white/60 border border-gray-300 focus:ring-2 focus:ring-pink-500 outline-none">
      </div>

      <!-- Submit -->
      <div class="text-center">
        <button type="submit" name="add" 
          class="px-6 py-3 rounded-xl bg-gradient-to-r from-green-600 to-green-400 text-white font-semibold shadow-md hover:scale-105 transition transform">
          <i class="fa fa-check-circle mr-2"></i> Add Product
        </button>
      </div>
    </form>
  </div>

</body>
</html>
