<?php
include('config/db.php');
session_start();

$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "⚠️ Email already registered!";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, password, status, wallet, role) 
                             VALUES ('$name', '$email', '$password', 'active', 50, 'user')");
        
        // Redirect after success
        header("Location: login.php?registered=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Eflyer</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#DDF4E7] to-blue-100">

  <div class="bg-white/20 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-md">
    <h2 class="bg-gradient-to-r from-blue-900 to-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition">
      Create Account
    </h2>

    <?php if ($message): ?>
      <div class="mt-4 text-sm text-center font-medium text-red-600 bg-red-100 border border-red-300 p-3 rounded-lg">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 mt-4">
      <input type="text" name="name" placeholder="Full Name" required
             class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 placeholder-gray-600 focus:ring-2 focus:ring-blue-500">
      <input type="email" name="email" placeholder="Email" required
             class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 placeholder-gray-600 focus:ring-2 focus:ring-blue-500">
      <input type="password" name="password" placeholder="Password" required
             class="w-full px-4 py-3 rounded-lg bg-white/40 border border-white/30 text-gray-800 placeholder-gray-600 focus:ring-2 focus:ring-blue-500">

      <button type="submit" name="register"
              class="w-full bg-gradient-to-r from-blue-900 to-blue-600 text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
        Register
      </button>
    </form>

    <p class="mt-6 text-center bg-blue-800 text-white">
      Already have an account?
      <a href="login.php" class="underline">Login</a>
    </p>
  </div>

</body>
</html>
