<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Order | Chef's Kitchen</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="logo">👨‍🍳 Chef's Kitchen</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="order.php">Order</a>
    <a href="track.php">Track Order</a>
    <a href="billing.php">Billing</a>
    <a href="admin.php">Admin</a>
  </nav>
  <button class="signin-btn">Sign In</button>
</header>

<section class="hero" style="padding: 40px 100px 0;">
  <div class="hero-text">
    <h1>Track Your Order</h1>
    <p>Enter your Order ID to check the current status of your meal.</p>
  </div>
</section>

<form method="POST" action="track.php">
  <input type="number" name="order_id" placeholder="Enter Order ID" required>
  <button type="submit">Track</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $order_id = $_POST['order_id'];
  $sql = "SELECT * FROM orders WHERE id = $order_id";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
    echo "<div style='text-align:center; margin-top:30px;'>
      <h2>Order ID: {$order['id']}</h2>
      <p><strong>Status:</strong> {$order['status']}</p>
      <p><strong>Customer:</strong> {$order['customer_name']}</p>
      <p><strong>Table:</strong> {$order['table_number']}</p>
      <p><strong>Placed at:</strong> {$order['order_time']}</p>
    </div>";
  } else {
    echo "<p style='text-align:center; margin-top:20px; color:red;'>Order not found.</p>";
  }
}
?>

<footer>
  &copy; 2025 Chef's Kitchen. All rights reserved.
</footer>

</body>
</html>
