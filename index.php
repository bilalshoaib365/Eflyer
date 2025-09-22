<?php
include('includes/header.php');
include('config/db.php');
?><section class="py-12 bg-[#DDF4E7]">
  <div class="container mx-auto px-4">
    <?php
      $search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

      if ($search) {
        echo "<h2 class='text-2xl font-bold mb-6 text-gray-800 border-b-2 border-orange-500 inline-block'>
                Search Results for: <span class='text-orange-600'>$search</span>
              </h2>";

        $sql = "SELECT * FROM products 
                WHERE name LIKE '%$search%' 
                OR category LIKE '%$search%' 
                OR description LIKE '%$search%'";
        $result = $conn->query($sql);

        echo "<div class='grid md:grid-cols-3 sm:grid-cols-2 gap-6'>";
        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
?>
      <div class="bg-black rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col text-white">
            

        <img src="uploads/<?php echo $row['image']; ?>" class="h-48 w-full object-contain mb-4">
        <h3 class="font-semibold text-lg text-gray-800"><?php echo $row['name']; ?></h3>
        <p class="text-orange-600 font-bold text-lg">$<?php echo $row['price']; ?></p>
        <div class="mt-auto flex justify-between pt-4">
          <a href="cart.php?add=<?php echo $row['id']; ?>" class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm">Buy Now</a>
          <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="bg-gray-200 px-4 py-2 rounded-lg text-sm">See More</a>
        </div>
      </div>
<?php
          }
        } else {
          echo "<p>No products found.</p>";
        }
        echo "</div>";
      } else {
        // Normal categories (Fashion, Electronics, Jewellery)
        // same as your code...
      }
    ?>
  </div>


   <!-- Fashion Section -->
<h2 class="text-2xl font-bold mb-6 text-gray-500 inline-block">
  Fashion
</h2>
<div class="grid md:grid-cols-3 sm:grid-cols-2 gap-6 mb-12">

  <?php
    $sql = "SELECT * FROM products WHERE category='fashion' LIMIT 6";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
  ?>
  <div class="bg-transparent rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col">
    <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="h-48 w-full object-contain mb-4">
    <h3 class="font-semibold text-lg text-gray-800"><?php echo $row['name']; ?></h3>
    <p class="text-blue-800 font-bold text-lg">$<?php echo $row['price']; ?></p>
    <div class="mt-auto flex justify-between space-x-2 pt-4">
       <a href="cart.php?add=<?php echo $row['id']; ?>" class="bg-blue-900 hover:bg-blue-900 text-white px-4 py-2 rounded-lg text-sm">Buy Now</a>
       <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-lg text-sm">See More</a>
    </div>
  </div>
  <?php
      }
    } else {
      echo "<p>No Fashion Products Found</p>";
    }
  ?>
</div>


    <!-- Electronics Section -->
    <h2 class="text-2xl font-bold mb-6 text-gray-500 inline-block">
  Electronics 
</h2>
<div class="grid md:grid-cols-3 sm:grid-cols-2 gap-6 mb-12">

      <?php
        $sql = "SELECT * FROM products WHERE category='electronics' LIMIT 6";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
      ?>
      <div class="bg-transparent rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col">
        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="h-48 w-full object-contain mb-4">
        <h3 class="font-semibold text-lg text-gray-800"><?php echo $row['name']; ?></h3>
        <p class="text-orange-600 font-bold text-lg">$<?php echo $row['price']; ?></p>
        <div class="mt-auto flex justify-between space-x-2 pt-4">
          <a href="cart.php?add=<?php echo $row['id']; ?>" class="bg-blue-900 hover:bg-blue -800 text-white px-4 py-2 rounded-lg text-sm">Buy Now</a>
          <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm">See More</a>
        </div>
      </div>
      <?php
          }
        } else {
          echo "<p>No Electronic Products Found</p>";
        }
      ?>
    </div>

    <!-- Jewellery Section -->
        <h2 class="text-2xl font-bold mb-6 text-gray-500 inline-block">
  Jewellery Accessories
</h2>
<div class="grid md:grid-cols-3 sm:grid-cols-2 gap-6 mb-12">
      <?php
        $sql = "SELECT * FROM products WHERE category='jewellery' LIMIT 6";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
      ?>
      <div class="bg-transparent rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col">
        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="h-48 w-full object-contain mb-4">
        <h3 class="font-semibold text-lg text-gray-800"><?php echo $row['name']; ?></h3>
        <p class="text-orange-600 font-bold text-lg">$<?php echo $row['price']; ?></p>
        <div class="mt-auto flex justify-between space-x-2 pt-4">
          <a href="cart.php?add=<?php echo $row['id']; ?>" class="bg-blue-800 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">Buy Now</a>
          <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm">See More</a>
        </div>
      </div>
      <?php
          }
        } else {
          echo "<p>No Jewellery Products Found</p>";
        }
      ?>
    </div>

</section>


<?php include('includes/footer.php'); ?>
