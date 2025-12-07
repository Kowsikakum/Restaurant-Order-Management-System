<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chef's Kitchen - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="logo">🍴 Chef's Kitchen</div>
    <nav>
      <a href="index.php">Home</a>
      <a href="menu.php">Menu</a>
      <a href="order.php">Order</a>
      <a href="track.php">Track</a>
      <a href="admin.php">Admin</a>
    </nav>
    <button class="signin-btn">Sign In</button>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Cook anything<br>with the experts</h1>
      <p>Place orders, track meals, manage inventory & billing — all in one kitchen platform.</p>
      <a href="order.php" class="btn-primary">Let's Cook</a>
      <a href="menu.php" class="btn-secondary">Explore Now</a>
    </div>
    <div class="hero-img">
      <img src="chef.png" alt="Chef">
    </div>
  </section>

</body>
</html>
