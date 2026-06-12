<?php
require 'db_connect.php';
require 'header.php';
?>

<h2>Order History</h2>
<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Actions</th> </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, total, created_at, payment_method FROM orders ORDER BY created_at DESC";
                $result = $conn->query($sql);
                while ($order = $result->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= date("M d, Y h:i A", strtotime($order['created_at'])) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($order['payment_method']) ?></span></td>
                    <td class="text-end">$<?= number_format($order['total'], 2) ?></td>
                    <td class="text-end">
                        <a href="bill.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">View Bill</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>