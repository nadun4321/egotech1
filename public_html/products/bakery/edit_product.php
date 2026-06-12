<?php
require 'db_connect.php';
$id = $_GET['id'] ?? 0;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission for update
    $id_to_update = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    $stmt_select = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $id_to_update);
    $stmt_select->execute();
    $currentImageUrl = $stmt_select->get_result()->fetch_assoc()['image_url'];
    $newImageUrl = $currentImageUrl;

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        if ($currentImageUrl && file_exists($currentImageUrl)) { unlink($currentImageUrl); }
        $uploadDir = 'uploads/';
        $fileName = time() . '_' . basename($_FILES['product_image']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetPath)) {
            $newImageUrl = $targetPath;
        }
    }
    
    $stmt_update = $conn->prepare("UPDATE products SET name = ?, price = ?, image_url = ? WHERE id = ?");
    $stmt_update->bind_param("sdsi", $name, $price, $newImageUrl, $id_to_update);
    if($stmt_update->execute()){
        header("Location: manage_products.php"); // Redirect on success
        exit();
    } else {
        $message = '<div class="alert alert-danger">Error updating product.</div>';
    }
}

// Fetch existing product data to pre-fill form
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}
require 'header.php';
?>

<h2>Edit Product: <?= htmlspecialchars($product['name']) ?></h2>
<div class="card">
    <div class="card-body">
        <?= $message ?>
        <form method="POST" action="edit_product.php?id=<?= $id ?>" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" class="form-control" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Replace Image (Optional)</label>
                <input type="file" class="form-control" name="product_image" accept="image/*">
                <?php if ($product['image_url']): ?>
                    <div class="mt-2"><small>Current:</small><br><img src="<?= htmlspecialchars($product['image_url']) ?>" style="max-height:100px;"></div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>