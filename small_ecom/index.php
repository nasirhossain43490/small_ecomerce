<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Small E-Commerce Website</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
    }
    .navbar-brand {
        font-weight: bold;
        font-size: 1.5rem;
    }
    .product-card {
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .product-img {
        height: 220px;
        object-fit: cover;
    }
    footer {
        background-color: #212529;
        color: #fff;
        padding: 15px 0;
        margin-top: 40px;
    }
</style>
</head>
<body>

<!-- 🔹 HEADER / NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">MyShop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">🛒 Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin Panel</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔹 HERO / BANNER -->
<div class="bg-light text-center p-5 mb-4 border-bottom">
  <h1 class="fw-bold text-dark">Welcome to MyShop 🛍️</h1>
  <p class="text-secondary">Find the best products at unbeatable prices!</p>
  <a href="#products" class="btn btn-primary btn-lg">Shop Now</a>
</div>

<!-- 🔹 PRODUCT LIST -->
<div class="container mt-4" id="products">
  <h3 class="text-center mb-4">Our Products</h3>
  <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
    <div class="col-md-3 mb-4">
      <div class="card product-card shadow-sm">
        <img src="uploads/<?= htmlspecialchars($row['image']); ?>" class="card-img-top product-img" alt="Product">
        <div class="card-body text-center">
          <h5 class="card-title"><?= htmlspecialchars($row['name']); ?></h5>
          <p class="card-text text-muted mb-2"><?= htmlspecialchars(substr($row['description'], 0, 50)); ?>...</p>
          <h6 class="text-success mb-3">$<?= number_format($row['price'],2); ?></h6>
          <a href="cart.php?id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm">Add to Cart</a>
        </div>
      </div>
    </div>
    <?php endwhile; else: ?>
      <p class="text-center text-danger">No products available yet.</p>
    <?php endif; ?>
  </div>
</div>

<!-- 🔹 FOOTER -->
<footer class="text-center">
  <div class="container">
    <p class="mb-0">&copy; <?= date('Y'); ?> MyShop. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
