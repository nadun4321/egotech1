<?php
require 'db_connect.php';
require 'header.php';

// Handle Delete Action
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    
    // First, delete the image file
    $stmt_select = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $id_to_delete);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['image_url']) && file_exists($row['image_url'])) {
            unlink($row['image_url']);
        }
    }
    $stmt_select->close();

    // Then, delete the database record
    $stmt_delete = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt_delete->bind_param("i", $id_to_delete);
    $stmt_delete->execute();
    $stmt_delete->close();
    
    echo '<div class="alert alert-success">Product deleted successfully.</div>';
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manage Products</h2>
    <a href="add_product.php" class="btn btn-primary">➕ Add New Product</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
                while ($row = $result->fetch_assoc()) :
                ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($row['image_url'] ?: 'https://via.placeholder.com/60') ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="width: 60px; height: 60px; object-fit: cover;"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>$<?= number_format($row['price'], 2) ?></td>
                        <td class="text-end">
                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="manage_products.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>