<?php
include 'db.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $_SESSION['cart'][] = $id;
    header("Location: cart.php");
    exit;
}

if (isset($_GET['remove'])) {
    $key = array_search($_GET['remove'], $_SESSION['cart']);
    unset($_SESSION['cart'][$key]);
}

$cartItems = $_SESSION['cart'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3 class="text-center mb-4">🛒 My Cart</h3>

  <?php if (empty($cartItems)): ?>
    <div class="alert alert-info text-center">Your cart is empty.</div>
  <?php else: ?>
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Image</th><th>Name</th><th>Price</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $total = 0;
        foreach ($cartItems as $pid):
            $product = $conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
            $total += $product['price'];
        ?>
        <tr>
          <td><img src="uploads/<?= $product['image']; ?>" width="80"></td>
          <td><?= htmlspecialchars($product['name']); ?></td>
          <td>$<?= $product['price']; ?></td>
          <td><a href="?remove=<?= $pid; ?>" class="btn btn-danger btn-sm">Remove</a></td>
        </tr>
        <?php endforeach; ?>
        <tr class="table-secondary">
          <td colspan="2" class="text-end"><strong>Total:</strong></td>
          <td colspan="2"><strong>$<?= number_format($total,2); ?></strong></td>
        </tr>
      </tbody>
    </table>
  <?php endif; ?>

  <div class="text-center">
    <a href="view.php" class="btn btn-secondary">Continue Shopping</a>
  </div>
</div>
</body>
</html>
