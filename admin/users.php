<?php
include('../config/db.php');
session_start();

// Sirf admin ko allow karo
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Update wallet
if (isset($_POST['update_wallet'])) {
    $uid = (int)$_POST['user_id'];
    $new_wallet = (float)$_POST['wallet'];
    mysqli_query($conn, "UPDATE users SET wallet=$new_wallet WHERE id=$uid");
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Manage Users</h2>
    <table class="table table-bordered">
      <tr><th>Name</th><th>Email</th><th>Wallet</th><th>Action</th></tr>
      <?php while($u = mysqli_fetch_assoc($users)): ?>
        <tr>
          <td><?php echo $u['name']; ?></td>
          <td><?php echo $u['email']; ?></td>
          <td>
            <form method="POST" class="form-inline">
              <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
              <input type="number" step="0.01" name="wallet" value="<?php echo $u['wallet']; ?>" class="form-control mr-2">
              <button type="submit" name="update_wallet" class="btn btn-sm btn-primary">Update</button>
            </form>
          </td>
          <td></td>
        </tr>
      <?php endwhile; ?>
    </table>
</div>
</body>
</html>
