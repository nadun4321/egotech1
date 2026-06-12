<?php
require 'db_connect.php';
$order_id = $_GET['id'] ?? 0;

if ($order_id == 0) {
    die("No order ID provided.");
}

// Fetch main order details
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$order = $stmt_order->get_result()->fetch_assoc();

// Fetch order items
$stmt_items = $conn->prepare("
    SELECT p.name, oi.quantity, oi.price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill for Order #<?= htmlspecialchars($order['id']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f1f1f1; }
        .bill-container { max-width: 600px; margin: 2rem auto; background: #fff; padding: 2rem; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        @media print {
            body { background-color: #fff; }
            .bill-container { box-shadow: none; margin: 0; max-width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="bill-container">
        <div class="text-center mb-4">
            <h2>🥐 Bakery Receipt</h2>
            <p class="text-muted">Thank you for your purchase!</p>
        </div>
        
        <div class="d-flex justify-content-between mb-3">
            <span><strong>Order ID:</strong> #<?= htmlspecialchars($order['id']) ?></span>
            <span><strong>Date:</strong> <?= date("M d, Y h:i A", strtotime($order['created_at'])) ?></span>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-end">Price</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($item['quantity']) ?></td>
                    <td class="text-end">$<?= number_format($item['price'], 2) ?></td>
                    <td class="text-end">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <hr>
        
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="d-flex justify-content-between">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($order['subtotal'], 2) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tax (5%):</span>
                    <span>$<?= number_format($order['tax'], 2) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total:</span>
                    <span>$<?= number_format($order['total'], 2) ?></span>
                </div>
                 <div class="d-flex justify-content-between mt-1">
                    <span>Paid via:</span>
                    <span><?= htmlspecialchars($order['payment_method']) ?></span>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Print Bill</button>
            <a href="index.php" class="btn btn-secondary">Back to POS</a>
        </div>
    </div>
</body>
</html>