<?php
require 'db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $imageUrl = null;

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }
        $fileName = time() . '_' . basename($_FILES['product_image']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetPath)) {
            $imageUrl = $targetPath;
        }
    }

    if (!empty($name) && !empty($price)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $name, $price, $imageUrl);
        if ($stmt->execute()) {
            header("Location: manage_products.php"); // Redirect on success
            exit();
        } else {
            $message = '<div class="alert alert-danger">Error adding product.</div>';
        }
    }
}
require 'header.php';
?>

<h2>Add New Product</h2>
<div class="card">
    <div class="card-body">
        <?= $message ?>
        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" class="form-control" name="price" step="0.01" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" class="form-control" name="product_image" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>