<?php
// =================================================================
// RESTAURANT MANAGEMENT SYSTEM - ALL-IN-ONE DEMO
// Location: Colombo, Western Province, Sri Lanka
// =================================================================
session_start();

// --- DATABASE CONNECTION & CONFIGURATION ---
$db_host = 'localhost';
$db_name = 'restaurant_db';
$db_user = 'root';
$db_pass = ''; // Your DB password

// Initialize variables
$pdo = null;
$connection_error = '';
date_default_timezone_set('Asia/Colombo'); // Set timezone for Sri Lanka

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $connection_error = "Database connection failed: " . $e->getMessage();
}

// --- PAGE ROUTING & DATA FETCHING ---
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$page_title = ucfirst($page);
$page_error = '';

if ($pdo) {
    try {
        switch ($page) {
            case 'menu':
                $stmt_items = $pdo->query("SELECT mi.*, mc.name as category_name FROM menu_items mi LEFT JOIN menu_categories mc ON mi.category_id = mc.id ORDER BY mc.id, mi.name");
                $menu_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
                $stmt_categories = $pdo->query("SELECT * FROM menu_categories ORDER BY id");
                $menu_categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'orders':
                $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_time DESC");
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'reservations':
                $stmt = $pdo->query("SELECT * FROM reservations WHERE reservation_time >= CURDATE() ORDER BY reservation_time ASC");
                $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'dashboard':
            default:
                $pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Pending', 'Preparing')")->fetchColumn();
                $today_reservations = $pdo->query("SELECT COUNT(*) FROM reservations WHERE DATE(reservation_time) = CURDATE()")->fetchColumn();
                $todays_sales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE DATE(order_time) = CURDATE() AND status = 'Paid'")->fetchColumn() ?: 0;
                break;
        }
    } catch (PDOException $e) {
        $page_error = "Error fetching data: " . $e->getMessage();
    }
} else {
    // Sample data if DB fails
    $pending_orders = 2; $today_reservations = 2; $todays_sales = 4300;
    $menu_items = []; $menu_categories = []; $orders = []; $reservations = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | The Lankan Plate</title>
    <meta name="description" content="Restaurant Management System for The Lankan Plate, Colombo. Manage menu with images, orders, and reservations.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; display: flex; }
        .sidebar { width: 260px; background: #2c3e50; color: white; position: fixed; height: 100%; z-index: 100; }
        .sidebar .logo { font-family: 'Playfair Display', serif; font-size: 26px; padding: 20px; text-align: center; }
        .sidebar .logo i { color: #e67e22; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 16px; color: #bdc3c7; display: block; transition: all 0.2s; border-left: 4px solid transparent; }
        .sidebar a i { width: 25px; text-align: center; margin-right: 10px; }
        .sidebar a:hover, .sidebar a.active { background-color: #34495e; color: #fff; border-left: 4px solid #e67e22; }
        .main-content { margin-left: 260px; padding: 30px; width: calc(100% - 260px); }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .stat-card { color: white; transition: transform 0.2s; }
        .stat-card:hover { transform: scale(1.05); }
        .stat-card .icon { font-size: 3rem; opacity: 0.3; }
        .menu-item-card { margin-bottom: 20px; }
        .menu-item-card .card-img-top { width: 100%; height: 200px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px; }
        .menu-item-card .card-body { padding: 1rem; }
        .menu-item-card .item-price { font-size: 1.3rem; font-weight: 600; color: #e67e22; }
        .badge-status { font-size: .8em; padding: .5em .8em; font-weight: 600; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo"><i class="fas fa-utensils"></i> The Lankan Plate</div>
        <a href="?page=dashboard" class="<?php if($page == 'dashboard') echo 'active'; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="?page=menu" class="<?php if($page == 'menu') echo 'active'; ?>"><i class="fas fa-book-open"></i> Menu</a>
        <a href="?page=orders" class="<?php if($page == 'orders') echo 'active'; ?>"><i class="fas fa-receipt"></i> Orders</a>
        <a href="?page=reservations" class="<?php if($page == 'reservations') echo 'active'; ?>"><i class="fas fa-calendar-check"></i> Reservations</a>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            
            <?php if ($connection_error): ?><div class="alert alert-danger"><?php echo $connection_error; ?></div><?php endif; ?>
            <?php if ($page_error): ?><div class="alert alert-danger"><?php echo $page_error; ?></div><?php endif; ?>

            <?php switch ($page):
                case 'menu': ?>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>Menu Management</h1>
                        <button class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Item</button>
                    </div>
                    <?php if (empty($menu_items)): ?>
                        <div class="alert alert-info">No menu items found. Please add some.</div>
                    <?php else: ?>
                        <?php foreach ($menu_categories as $category): ?>
                            <h2 class="mt-4 mb-3"><?php echo htmlspecialchars($category['name']); ?></h2>
                            <div class="row">
                                <?php $items_in_category = false; ?>
                                <?php foreach ($menu_items as $item): if ($item['category_id'] == $category['id']): ?>
                                <?php $items_in_category = true; ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card menu-item-card">
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
                                                <span class="item-price">LKR <?php echo number_format($item['price']); ?></span>
                                            </div>
                                            <p class="card-text text-muted small"><?php echo htmlspecialchars($item['description']); ?></p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge <?php echo $item['is_available'] ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                                </span>
                                                <div>
                                                    <button class="btn btn-sm btn-outline-secondary me-1"><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; endforeach; ?>
                                <?php if (!$items_in_category): ?>
                                    <p class="text-muted">No items in this category.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php break;

                case 'orders': ?>
                    <div class="d-flex justify-content-between align-items-center mb-4"><h1>Order Queue</h1></div>
                    <div class="card"><div class="card-body table-responsive">
                        <table class="table table-hover">
                            <thead><tr><th>Order ID</th><th>Table</th><th>Total</th><th>Status</th><th>Time</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td><td><?php echo htmlspecialchars($order['table_number']); ?></td>
                                    <td>LKR <?php echo number_format($order['total_amount']); ?></td>
                                    <td><span class="badge rounded-pill bg-<?php echo strtolower($order['status']) == 'pending' ? 'warning text-dark' : (strtolower($order['status']) == 'preparing' ? 'info text-dark' : 'success'); ?> badge-status"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                    <td><?php echo date('g:i A', strtotime($order['order_time'])); ?></td>
                                    <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View</button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div></div>
                <?php break;

                case 'reservations': ?>
                    <div class="d-flex justify-content-between align-items-center mb-4"><h1>Upcoming Reservations</h1></div>
                    <div class="card"><div class="card-body table-responsive">
                        <table class="table table-hover">
                             <thead><tr><th>Name</th><th>Phone</th><th>Guests</th><th>Date & Time</th><th>Status</th><th>Actions</th></tr></thead>
                             <tbody>
                                <?php foreach($reservations as $res): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($res['customer_name']); ?></td><td><?php echo htmlspecialchars($res['customer_phone']); ?></td>
                                    <td><?php echo $res['num_guests']; ?></td><td><?php echo date('M d, Y @ g:i A', strtotime($res['reservation_time'])); ?></td>
                                    <td><span class="badge rounded-pill bg-<?php echo $res['status'] == 'Confirmed' ? 'success' : 'warning text-dark'; ?> badge-status"><?php echo htmlspecialchars($res['status']); ?></span></td>
                                    <td><button class="btn btn-sm btn-outline-secondary"><i class="fas fa-check"></i> Confirm</button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div></div>
                <?php break;

                case 'dashboard':
                default:
            ?>
                    <div class="mb-4">
                        <h1>Dashboard</h1>
                        <p class="text-muted">Welcome to The Lankan Plate, Colombo. Today is <?php echo date('l, F jS, Y'); ?>.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-success">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div><h5>TODAY'S SALES</h5><h2 class="fw-bold">LKR <?php echo number_format($todays_sales); ?></h2></div>
                                    <i class="fas fa-coins icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div><h5>PENDING ORDERS</h5><h2 class="fw-bold"><?php echo $pending_orders; ?></h2></div>
                                    <i class="fas fa-receipt icon"></i>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="card stat-card bg-info text-dark">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div><h5>TODAY'S RESERVATIONS</h5><h2 class="fw-bold"><?php echo $today_reservations; ?></h2></div>
                                    <i class="fas fa-calendar-check icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endswitch; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>