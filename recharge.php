<?php
include('config/db.php');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Recharge logic simulate (5s delay)
sleep(5);
mysqli_query($conn, "UPDATE users SET wallet=50 WHERE id=$user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wallet Recharge</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Spinner */
    .loader {
      border: 6px solid #e5e7eb;
      border-top: 6px solid #2563eb;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1.2s linear infinite;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* Coins animation */
    .coins {
      position: relative;
      display: flex;
      justify-content: center;
      gap: 15px;
    }
    .coins span {
      font-size: 2rem;
      position: relative;
      animation: drop 2s infinite;
    }
    .coins span:nth-child(1) { animation-delay: 0s; }
    .coins span:nth-child(2) { animation-delay: 0.3s; }
    .coins span:nth-child(3) { animation-delay: 0.6s; }
    .coins span:nth-child(4) { animation-delay: 0.9s; }

    @keyframes drop {
      0%   { transform: translateY(-50px); opacity: 0; }
      30%  { opacity: 1; }
      60%  { transform: translateY(30px); opacity: 1; }
      100% { transform: translateY(60px); opacity: 0; }
    }

    /* Progress bar animation */
    .progress {
      width: 100%;
      animation: progressAnim 3s infinite linear;
    }
    @keyframes progressAnim {
      0%   { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    /* Hide success by default */
    #successMessage { display: none; }
  </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-100 min-h-screen flex items-center justify-center">

  <!-- Loader Section -->
  <div id="pageLoader" class="flex flex-col items-center justify-center">
    <div class="loader mb-8"></div>

    <!-- Coins Animation -->
    <div class="coins mb-8">
      <span>💰</span>
      <span>💸</span>
      <span>💵</span>
      <span>💳</span>
    </div>

    <!-- Progress Bar -->
    <div class="w-64 h-3 bg-gray-200 rounded-full overflow-hidden shadow-inner">
      <div class="progress h-full bg-gradient-to-r from-blue-600 to-green-500"></div>
    </div>

    <!-- Text -->
    <p class="text-xl font-semibold text-blue-700 animate-pulse mt-6">
      ⏳ Processing your recharge...
    </p>
  </div>

  <!-- Success Section -->
  <div id="successMessage" class="text-center">
    <h2 class="text-3xl font-bold text-green-600 mb-4">✅ Wallet Recharged!</h2>
    <p class="text-lg text-gray-700 mb-6">Your wallet has been recharged to <span class="font-bold text-blue-700">$50</span></p>
    <a href="index.php" class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
      Back to Shop
    </a>
  </div>

  <script>
    // Loader -> Success transition after 5 seconds
    setTimeout(() => {
      document.getElementById("pageLoader").style.display = "none";
      document.getElementById("successMessage").style.display = "block";
    }, 5000);
  </script>
</body>
</html>
