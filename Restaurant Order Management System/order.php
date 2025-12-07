<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Place Order | Chef's Kitchen</title>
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
    <h1>Place Your Order</h1>
    <p>Fill out the form below and enjoy our delicious food!</p>
  </div>
</section>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $table_number = $_POST['table_number'];
    $items = $_POST['item'];
    $quantities = $_POST['quantity'];
    $total_price = 0;

    $conn->query("INSERT INTO orders (customer_name, table_number, total_price) VALUES ('$customer_name', $table_number, 0)");
    $order_id = $conn->insert_id;

    foreach ($items as $index => $menu_id) {
        $qty = (int)$quantities[$index];
        $menu_result = $conn->query("SELECT price FROM menu WHERE id = $menu_id");
        $menu_data = $menu_result->fetch_assoc();
        $price = $menu_data['price'];
        $subtotal = $price * $qty;
        $total_price += $subtotal;

        $conn->query("INSERT INTO order_items (order_id, menu_id, quantity) VALUES ($order_id, $menu_id, $qty)");
    }

    $conn->query("UPDATE orders SET total_price = $total_price WHERE id = $order_id");

    echo "<script>alert('Order placed successfully! Order ID: $order_id');</script>";
}
?>

<form method="POST" action="order.php">
  <input type="text" name="customer_name" placeholder="Your Name" required>
  <input type="number" name="table_number" placeholder="Table Number" required>

  <label><strong>Select Dishes:</strong></label>
  <div id="dish-container">
    <div class="dish-row">
      <select name="item[]" required>
        <option value="">-- Choose Dish --</option>
        <?php
        $menu = $conn->query("SELECT * FROM menu");
        while ($row = $menu->fetch_assoc()) {
          echo '<option value="'.$row['id'].'">'.$row['name'].' (₹'.$row['price'].')</option>';
        }
        ?>
      </select>
      <input type="number" name="quantity[]" placeholder="Qty" min="1" value="1" required>
    </div>
  </div>

  <button type="button" onclick="addDish()">+ Add More</button>
  <br><br>
  <button type="submit">Place Order</button>
</form>

<script>
function addDish() {
  const container = document.getElementById('dish-container');
  const row = container.querySelector('.dish-row');
  const newRow = row.cloneNode(true);
  container.appendChild(newRow);
}
</script>

<footer>
  &copy; 2025 Chef's Kitchen. All rights reserved.
</footer>

</body>
</html>
