<?php include '../db.php'; ?>
<?php
$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $conn->query("UPDATE products SET name='$name', price='$price', description='$desc', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price', description='$desc' WHERE id=$id");
    }

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4">Edit Product</h3>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= $product['name']; ?>" required>
      </div>
      <div class="mb-3">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price']; ?>" required>
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"><?= $product['description']; ?></textarea>
      </div>
      <div class="mb-3">
        <label>Current Image</label><br>
        <img src="../uploads/<?= $product['image']; ?>" width="120" class="mb-2"><br>
        <input type="file" name="image" class="form-control">
      </div>
      <button class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
