<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Billing | Chef's Kitchen</title>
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
    <h1>Billing & Payment</h1>
    <p>Enter the Order ID to view the bill and process payment.</p>
  </div>
</section>

<form method="POST" action="billing.php">
  <input type="number" name="order_id" placeholder="Enter Order ID" required>
  <button type="submit">Get Bill</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
  $order_id = $_POST['order_id'];
  $order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();

  if ($order) {
    $items = $conn->query("
      SELECT menu.name, menu.price, order_items.quantity
      FROM order_items
      JOIN menu ON menu.id = order_items.menu_id
      WHERE order_items.order_id = $order_id
    ");

    echo "<div style='max-width:600px;margin:40px auto;text-align:center;'>
      <h2>Bill for Order #{$order['id']}</h2>
      <p><strong>Customer:</strong> {$order['customer_name']}</p>
      <p><strong>Table:</strong> {$order['table_number']}</p>
      <table style='width:100%; margin:20px 0; border-collapse: collapse;'>
        <tr style='background:#f5f5f5;'>
          <th style='padding:10px;'>Item</th>
          <th>Qty</th>
          <th>Price</th>
        </tr>";

    $total = 0;
    while ($row = $items->fetch_assoc()) {
      $subtotal = $row['price'] * $row['quantity'];
      $total += $subtotal;
      echo "<tr>
              <td>{$row['name']}</td>
              <td>{$row['quantity']}</td>
              <td>₹{$subtotal}</td>
            </tr>";
    }

    echo "</table>
      <h3>Total: ₹$total</h3>";

    // Payment form
    echo "<form method='POST' action='billing.php'>
            <input type='hidden' name='final_order_id' value='$order_id'>
            <button type='submit' name='pay_now'>Mark as Paid</button>
          </form>
    </div>";
  } else {
    echo "<p style='text-align:center; margin-top:20px; color:red;'>Order not found.</p>";
  }
}

// Handle payment
if (isset($_POST['pay_now']) && isset($_POST['final_order_id'])) {
  $id = $_POST['final_order_id'];
  $order = $conn->query("SELECT * FROM orders WHERE id = $id")->fetch_assoc();
  $amount = $order['total_price'];

  $conn->query("INSERT INTO billing (order_id, amount) VALUES ($id, $amount)");
  $conn->query("UPDATE orders SET status='Paid' WHERE id = $id");

  echo "<script>alert('Payment successful! Thank you.'); window.location='billing.php';</script>";
}
?>

<footer>
  &copy; 2025 Chef's Kitchen. All rights reserved.
</footer>

</body>
</html>
