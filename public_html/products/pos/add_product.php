<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $conn->query("INSERT INTO products (name, price) VALUES ('$name', $price)");
    $message = "Product added!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">POS Billing</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="add_product.php">Add Product</a></li>
        <li class="nav-item"><a class="nav-link" href="product_list.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Help</a></li>
        <li class="nav-item"><a class="nav-link" href="view_bills.php">Bills</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container p-4">

  <h2 class="mb-4">Add Product</h2>
  <?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <input type="text" name="name" class="form-control" placeholder="Product Name" required>
    </div>
    <div class="mb-3">
      <input type="number" name="price" class="form-control" placeholder="Unit Price" required>
    </div>
    <button class="btn btn-primary">Add Product</button>
  </form>
</div>
</body>
</html>