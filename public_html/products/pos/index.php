<?php
session_start(); // Start session to track cart and user data

include 'db.php'; // Include database connection

// ✅ Initialize the cart session if it doesn't exist
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = []; // Create an empty cart array in the session
}

// ✅ Handle removing a product from the cart
if (isset($_GET['remove'])) {
  $index = (int)$_GET['remove']; // Get the item index from the URL
  if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]); // Remove item from cart
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array after removal
  }
}

// ✅ Handle adding a product to the cart
if (isset($_POST['add'])) {
  $product = $_POST['product']; // Get product name from form
  $quantity = !empty($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // Default quantity = 1
  $price = (float)$_POST['price']; // Get price
  $_SESSION['cart'][] = ['product' => $product, 'quantity' => $quantity, 'price' => $price]; // Add to cart
}

// ✅ Handle saving the bill
if (isset($_POST['save'])) {
  $total = 0;

  // Calculate total bill
  foreach ($_SESSION['cart'] as $item) {
    $total += $item['quantity'] * $item['price'];
  }

  // Save total to sales table
  $conn->query("INSERT INTO sales (total) VALUES ($total)");
  $sale_id = $conn->insert_id; // Get the auto-incremented sale ID

  // Save each product in sale_items table
  foreach ($_SESSION['cart'] as $item) {
    $p = $conn->real_escape_string($item['product']);
    $q = (int)$item['quantity'];
    $pr = (float)$item['price'];
    $conn->query("INSERT INTO sale_items (sale_id, product, quantity, price) VALUES ($sale_id, '$p', $q, $pr)");
  }

  // Clear the cart after saving
  $_SESSION['cart'] = [];
  $message = "Bill saved successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>POS System</title>
  <!-- Bootstrap CSS for styling -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- jQuery for AJAX price fetch -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<!-- ✅ Navigation Bar -->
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



<h2 class="mb-4">POS Billing System (egotech)</h2>

<!-- ✅ Display success message -->
<?php if (isset($message)): ?>
  <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<!-- ✅ Add Product Form -->
<form method="post" class="mb-3">
  <div class="row">
    <div class="col">
      <input type="text" name="product" class="form-control" placeholder="Product name" required>
    </div>
    <div class="col">
      <input type="number" name="quantity" class="form-control" placeholder="Quantity" value="1" min="1">
    </div>
    <div class="col">
      <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
    </div>
    <div class="col">
      <button name="add" class="btn btn-primary">Add</button>
    </div>
  </div>
</form>

<!-- ✅ Cart and Save Bill Section -->
<form method="post">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
        <th>Action</th> <!-- Remove button -->
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0;
      foreach ($_SESSION['cart'] as $index => $item):
        $subtotal = $item['quantity'] * $item['price'];
        $total += $subtotal;
      ?>
      <tr>
        <td><?= htmlspecialchars($item['product']) ?></td>
        <td><?= $item['quantity'] ?></td>
        <td><?= number_format($item['price'], 2) ?></td>
        <td><?= number_format($subtotal, 2) ?></td>
        <td><a href="?remove=<?= $index ?>" class="btn btn-sm btn-danger">Remove</a></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="4" class="text-end">Total</th>
        <th><?= number_format($total, 2) ?></th>
      </tr>
    </tbody>
  </table>

  <!-- ✅ Buttons to save bill and print -->
  <button name="save" class="btn btn-success">Save Bill</button>
  <button type="button" class="btn btn-secondary" onclick="window.print()">Print</button>
</form>

</div>

<!-- ✅ AJAX: Auto-fill price based on product name -->
<script>
$(document).ready(function(){
  $('input[name="product"]').on('input', function() {
    var productName = $(this).val();
    if (productName.length >= 1) {
      $.getJSON('get_price.php', { term: productName }, function(data) {
        if (data && data.price) {
          $('input[name="price"]').val(data.price); // Auto-fill price field
        }
      });
    }
  });
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

