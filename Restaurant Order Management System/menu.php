<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Menu | Chef's Kitchen</title>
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
    <h1>Our Delicious Menu</h1>
    <p>Explore our chef-crafted dishes made with fresh ingredients and love.</p>
  </div>
</section>

<section class="menu-container">
  <?php
    $sql = "SELECT * FROM menu";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo '
        <div class="menu-card">
          <img src="'.$row["image"].'" alt="Dish">
          <div class="content">
            <h3>'.$row["name"].'</h3>
            <p>'.$row["description"].'</p>
            <div class="price">₹'.$row["price"].'</div>
          </div>
        </div>';
      }
    } else {
      echo '<p>No menu items found.</p>';
    }

    $conn->close();
  ?>
</section>

<footer>
  &copy; 2025 Chef's Kitchen. All rights reserved.
</footer>

</body>
</html>
