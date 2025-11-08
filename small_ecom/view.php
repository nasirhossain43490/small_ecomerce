<?php
include 'db.php';
session_start();

header("Location: view.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop - Small Ecom</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">MyShop</a>
    <a href="cart.php" class="btn btn-warning btn-sm">🛒 Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="text-center mb-4">Available Products</h3>
  <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM products");
    while ($row = $result->fetch_assoc()):
    ?>
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <img src="uploads/<?= $row['image']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">
        <div class="card-body text-center">
          <h5><?= htmlspecialchars($row['name']); ?></h5>
          <p>$<?= $row['price']; ?></p>
          <a href="cart.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Add to Cart</a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-4">
  &copy; <?= date('Y'); ?> Small Ecom. All rights reserved.
</footer>
</body>
</html>
