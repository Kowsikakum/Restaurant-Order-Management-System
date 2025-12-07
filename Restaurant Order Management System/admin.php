<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Chef's Kitchen</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background-color: #f8f8f8; }
  </style>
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
    <h1>Admin Dashboard</h1>
    <p>Manage orders, update statuses, and edit the menu.</p>
  </div>
</section>

<!-- Orders -->
<h2 style="text-align:center; margin-top:40px;">Manage Orders</h2>
<table>
  <tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Table</th>
    <th>Status</th>
    <th>Change Status</th>
  </tr>
  <?php
  $orders = $conn->query("SELECT * FROM orders ORDER BY order_time DESC");
  while ($row = $orders->fetch_assoc()) {
    echo "<tr>
      <td>{$row['id']}</td>
      <td>{$row['customer_name']}</td>
      <td>{$row['table_number']}</td>
      <td>{$row['status']}</td>
      <td>
        <form method='POST' style='display:inline-block;'>
          <input type='hidden' name='order_id' value='{$row['id']}'>
          <select name='new_status'>
            <option>Pending</option>
            <option>Preparing</option>
            <option>Ready</option>
            <option>Served</option>
            <option>Paid</option>
          </select>
          <button type='submit' name='update_status'>Update</button>
        </form>
      </td>
    </tr>";
  }
  ?>
</table>

<?php
if (isset($_POST['update_status'])) {
  $order_id = $_POST['order_id'];
  $new_status = $_POST['new_status'];
  $conn->query("UPDATE orders SET status='$new_status' WHERE id=$order_id");
  echo "<script>window.location='admin.php';</script>";
}
?>

<!-- Add Menu Item -->
<h2 style="text-align:center; margin-top:50px;">Add New Menu Item</h2>
<form method="POST" action="admin.php" style="text-align:center; max-width:500px; margin:auto;">
  <input type="text" name="dish_name" placeholder="Dish Name" required><br><br>
  <textarea name="description" placeholder="Description" required></textarea><br><br>
  <input type="number" name="price" placeholder="Price (₹)" required><br><br>
  <input type="text" name="image" placeholder="Image filename (e.g., dish1.jpg)" required><br><br>
  <button type="submit" name="add_dish">Add Dish</button>
</form>

<?php
if (isset($_POST['add_dish'])) {
  $name = $_POST['dish_name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $img = $_POST['image'];
  $conn->query("INSERT INTO menu (name, description, price, image) VALUES ('$name', '$desc', $price, '$img')");
  echo "<script>alert('Dish added successfully!'); window.location='admin.php';</script>";
}
?>

<footer>
  &copy; 2025 Chef's Kitchen. All rights reserved.
</footer>

</body>
</html>
