<?php include '../db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Admin - Manage Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <div>
      <a href="add.php" class="btn btn-success btn-sm"> Add Product</a>
      <a href="../index.php" class="btn btn-warning btn-sm"> View Site</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-3">Manage Products</h3>
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Description</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><img src="../uploads/<?= htmlspecialchars($row['image']); ?>" width="70"></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td>$<?= number_format($row['price'],2); ?></td>
        <td><?= htmlspecialchars(substr($row['description'],0,40)); ?>...</td>
        <td>
          <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
          <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
