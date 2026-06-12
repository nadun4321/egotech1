<?php
// =================================================================
// SUPERMARKET MANAGEMENT SYSTEM - ALL-IN-ONE DEMO
// =================================================================
session_start();

// --- DATABASE CONNECTION & CONFIGURATION ---
$db_host = 'localhost';
$db_name = 'supermarket_db';
$db_user = 'root';
$db_pass = ''; // Your DB password

// Initialize variables
$pdo = null;
$connection_error = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $connection_error = "Database connection failed: " . $e->getMessage();
}

// --- PAGE ROUTING & DATA FETCHING LOGIC ---
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$page_title = ucfirst($page);
$page_error = '';

// Data arrays
$products = [];
$categories = [];
$suppliers = [];

if ($pdo) {
    try {
        switch ($page) {
            case 'products':
                $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.name");
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'categories':
                $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            // Add cases for 'sales', 'suppliers' etc. as needed
            
            case 'dashboard':
            default:
                $total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
                // Today's sales (assuming sale_date is a TIMESTAMP or DATETIME)
                $todays_sales = $pdo->query("SELECT SUM(total_amount) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn() ?: 0;
                $low_stock_count = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= low_stock_threshold")->fetchColumn();
                break;
        }
    } catch (PDOException $e) {
        $page_error = "Error fetching data: " . $e->getMessage();
    }
} else {
    // Use sample data if DB connection fails
    $total_products = 5;
    $todays_sales = 158.25;
    $low_stock_count = 1;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($page_title); ?> | SupermarketMS</title>
    <meta name="description" content="A modern supermarket management system dashboard to manage products, sales, inventory, and more. Built with PHP, MySQL, and Bootstrap.">
    <meta name="keywords" content="supermarket management, pos system, php, mysql, bootstrap, admin dashboard">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            display: flex;
        }
        .sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            z-index: 100;
        }
        .sidebar .logo {
            padding: 0 20px;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 700;
        }
        .sidebar .logo i {
            margin-right: 10px;
            color: #27ae60;
        }
        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #bdc3c7;
            display: block;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        .sidebar a i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #34495e;
            color: #ffffff;
            border-left: 4px solid #27ae60;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            width: calc(100% - 260px);
        }
        .main-content .header { margin-bottom: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .stat-card { color: white; }
        .stat-card .icon { font-size: 3rem; opacity: 0.3; }
        .table thead { background-color: #e9ecef; }
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; }
        .low-stock { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo"><i class="fas fa-shopping-cart"></i> SupermarketMS</div>
        <a href="?page=dashboard" class="<?php if($page == 'dashboard') echo 'active'; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="?page=pos" class="<?php if($page == 'pos') echo 'active'; ?>"><i class="fas fa-cash-register"></i> POS</a>
        <a href="?page=products" class="<?php if($page == 'products') echo 'active'; ?>"><i class="fas fa-box-open"></i> Products</a>
        <a href="?page=categories" class="<?php if($page == 'categories') echo 'active'; ?>"><i class="fas fa-tags"></i> Categories</a>
        <a href="?page=sales" class="<?php if($page == 'sales') echo 'active'; ?>"><i class="fas fa-chart-line"></i> Sales</a>
        <a href="?page=suppliers" class="<?php if($page == 'suppliers') echo 'active'; ?>"><i class="fas fa-truck"></i> Suppliers</a>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            
            <?php if ($connection_error): ?>
                <div class="alert alert-danger"><?php echo $connection_error; ?></div>
            <?php endif; ?>
            <?php if ($page_error): ?>
                <div class="alert alert-danger"><?php echo $page_error; ?></div>
            <?php endif; ?>

            <?php switch ($page):
                
                // ==================
                // PRODUCTS PAGE
                // ==================
                case 'products': ?>
                    <div class="header d-flex justify-content-between align-items-center">
                        <h1>Manage Products</h1>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#productModal"><i class="fas fa-plus me-2"></i> Add Product</button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>SKU</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                        <tr class="<?php echo ($product['stock_quantity'] <= $product['low_stock_threshold']) ? 'table-danger' : ''; ?>">
                                            <td><?php echo htmlspecialchars($product['sku']); ?></td>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></span></td>
                                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($product['stock_quantity']); ?>
                                                <?php if ($product['stock_quantity'] <= $product['low_stock_threshold']): ?>
                                                    <i class="fas fa-exclamation-triangle ms-1 text-danger" title="Low Stock"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning btn-action me-1"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($products)): ?>
                                            <tr><td colspan="6" class="text-center">No products found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php break;

                // ==================
                // CATEGORIES PAGE
                // ==================
                case 'categories': ?>
                    <div class="header d-flex justify-content-between align-items-center">
                        <h1>Manage Categories</h1>
                        <button class="btn btn-success"><i class="fas fa-plus me-2"></i> Add Category</button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                           <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning btn-action me-1"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($categories)): ?>
                                        <tr><td colspan="3" class="text-center">No categories found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                           </table>
                        </div>
                    </div>
                <?php break;
                
                // ==================
                // POS UI DEMO
                // ==================
                case 'pos': ?>
                    <div class="header"><h1>Point of Sale (POS)</h1></div>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-body">
                                    <input type="text" class="form-control" placeholder="Search for products by name or SKU...">
                                    <hr>
                                    <p class="text-center text-muted">Product list would appear here.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Current Sale</h5>
                                    <hr>
                                    <p class="text-center text-muted">Scanned items will appear here.</p>
                                    <hr>
                                    <h4>Total: $0.00</h4>
                                    <button class="btn btn-primary w-100 mt-3">Process Payment</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php break;

                // ==================
                // DASHBOARD PAGE
                // ==================
                case 'dashboard':
                default:
            ?>
                    <div class="header"><h1>Dashboard</h1></div>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-primary">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">TOTAL PRODUCTS</h5>
                                        <h2 class="fw-bold"><?php echo $total_products; ?></h2>
                                    </div>
                                    <i class="fas fa-box-open icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-success">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">TODAY'S SALES</h5>
                                        <h2 class="fw-bold">$<?php echo number_format($todays_sales, 2); ?></h2>
                                    </div>
                                    <i class="fas fa-dollar-sign icon"></i>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-danger">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">LOW STOCK ITEMS</h5>
                                        <h2 class="fw-bold"><?php echo $low_stock_count; ?></h2>
                                    </div>
                                    <i class="fas fa-exclamation-triangle icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php endswitch; ?>
        </div>
    </div>
    
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header"><h5 class="modal-title" id="productModalLabel">Add New Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <form id="productForm">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Product Name</label><input type="text" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">SKU (Stock Keeping Unit)</label><input type="text" class="form-control" required></div>
                </div>
                 <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Category</label><select class="form-select"><option>Select...</option></select></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Price</label><input type="number" class="form-control" step="0.01" required></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Stock Quantity</label><input type="number" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Low Stock Threshold</label><input type="number" class="form-control" required></div>
                </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" form="productForm" class="btn btn-success">Save Product</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>