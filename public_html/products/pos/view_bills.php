<?php
// view_bills.php
include 'db.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    // Delete items linked to the bill
    $conn->query("DELETE FROM sale_items WHERE sale_id = $delete_id");

    // Delete the bill itself
    $conn->query("DELETE FROM sales WHERE id = $delete_id");

    // Redirect to avoid resubmission
    header("Location: view_bills.php");
    exit();
}

// Fetch all bills
$sales_sql = "SELECT * FROM sales ORDER BY sale_time DESC";
$sales_result = $conn->query($sales_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Bills</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">POS Billing</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="add_product.php">Add Product</a></li>
        <li class="nav-item"><a class="nav-link" href="product_list.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Help</a></li>
        <li class="nav-item"><a class="nav-link" href="view_bills.php">Bills</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-5">
  <h2 class="mb-4">Sales Bills</h2>

  <?php while ($sale = $sales_result->fetch_assoc()): ?>
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
          <strong>Bill ID:</strong> <?= $sale['id']; ?> |
          <strong>Date:</strong> <?= $sale['sale_time']; ?> |
          <strong>Total:</strong> Rs. <?= number_format($sale['total'], 2); ?>
        </div>
        <a href="view_bills.php?delete_id=<?= $sale['id']; ?>" 
           class="btn btn-sm btn-danger" 
           onclick="return confirm('Are you sure you want to delete this bill?');">
          Delete
        </a>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-sm">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Price (each)</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sale_id = $sale['id'];
            $items_sql = "SELECT * FROM sale_items WHERE sale_id = $sale_id";
            $items_result = $conn->query($items_sql);
            while ($item = $items_result->fetch_assoc()):
              $subtotal = $item['quantity'] * $item['price'];
            ?>
              <tr>
                <td><?= htmlspecialchars($item['product']); ?></td>
                <td><?= $item['quantity']; ?></td>
                <td>Rs. <?= number_format($item['price'], 2); ?></td>
                <td>Rs. <?= number_format($subtotal, 2); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
