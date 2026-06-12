<?php
require 'db_connect.php';
$success_message = ''; // Variable to hold our success message

// Handle form submission for a new order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_items'])) {
    $cart_items_ids = json_decode($_POST['cart_items']);
    $cart_quantities = json_decode($_POST['cart_quantities'], true);
    $payment_method = $_POST['payment_method'] ?? 'Cash';

    if (!empty($cart_items_ids)) {
        // Fetch product details from DB to prevent price manipulation
        $ids_placeholder = implode(',', array_fill(0, count($cart_items_ids), '?'));
        $stmt_products = $conn->prepare("SELECT id, price FROM products WHERE id IN ($ids_placeholder)");
        $stmt_products->bind_param(str_repeat('i', count($cart_items_ids)), ...$cart_items_ids);
        $stmt_products->execute();
        $products_result = $stmt_products->get_result()->fetch_all(MYSQLI_ASSOC);
        $products_map = array_column($products_result, null, 'id');

        // Server-side calculation
        $subtotal = 0;
        foreach ($cart_quantities as $id => $quantity) {
            if (isset($products_map[$id])) {
                $subtotal += $products_map[$id]['price'] * $quantity;
            }
        }
        $tax = $subtotal * 0.05;
        $total = $subtotal + $tax;
        
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (subtotal, tax, total, payment_method) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ddds", $subtotal, $tax, $total, $payment_method);
            $stmt->execute();
            $order_id = $conn->insert_id;

            $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart_quantities as $id => $quantity) {
                if (isset($products_map[$id])) {
                    $price = $products_map[$id]['price'];
                    $stmt_items->bind_param("iiid", $order_id, $id, $quantity, $price);
                    $stmt_items->execute();
                }
            }
            $conn->commit();
            // Set the success message with a link to the new bill page
            $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Order placed successfully! <a href="bill.php?id='.$order_id.'" class="alert-link" target="_blank">View & Print Bill</a><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        } catch (Exception $e) {
            $conn->rollback();
            $success_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error placing order.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
    }
}

require 'header.php';

// Display the success message here if it's set
if (!empty($success_message)) {
    echo $success_message;
}
?>

<div class="row">
    <div class="col-lg-7">
        <h4>Product Menu- Click to add</h4>
        <div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-3">
            <?php
            $result = $conn->query("SELECT * FROM products ORDER BY name ASC");
            while ($p = $result->fetch_assoc()):
            ?>
            <div class="col">
                <div class="card h-100 text-center product-card" 
                    data-id="<?= $p['id'] ?>" 
                    data-name="<?= htmlspecialchars($p['name']) ?>" 
                    data-price="<?= $p['price'] ?>"
                    style="cursor: pointer;">
                    <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://via.placeholder.com/150') ?>" class="card-img-top" style="height:120px; object-fit: cover;">
                    <div class="card-body p-2">
                        <div class="card-title small"><?= htmlspecialchars($p['name']) ?></div>
                        <p class="card-text fw-bold">$<?= number_format($p['price'], 2) ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <h4>Current Order</h4>
        <div class="card">
            <div class="card-body">
                <form id="billing-form" method="POST" action="index.php">
                    <input type="hidden" name="cart_items" id="cart-items-input">
                    <input type="hidden" name="cart_quantities" id="cart-quantities-input">
                    
                    <ul id="cart-list" class="list-group list-group-flush mb-3">
                        <li id="cart-empty-msg" class="list-group-item">Click products to add them here.</li>
                    </ul>
                    
                    <hr>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span id="cart-subtotal">$0.00</span></div>
                    <div class="d-flex justify-content-between"><span>Tax (5%)</span><span id="cart-tax">$0.00</span></div>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span id="cart-total">$0.00</span></div>
                    
                    <div class="mt-3">
                        <h6 class="mb-2">Payment Method</h6>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="payment_method" id="payCash" value="Cash" autocomplete="off" checked>
                            <label class="btn btn-outline-primary" for="payCash">Cash</label>

                            <input type="radio" class="btn-check" name="payment_method" id="payCredit" value="Credit Card" autocomplete="off">
                            <label class="btn btn-outline-primary" for="payCredit">Credit Card</label>

                            <input type="radio" class="btn-check" name="payment_method" id="payDebit" value="Debit Card" autocomplete="off">
                            <label class="btn btn-outline-primary" for="payDebit">Debit Card</label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-primary btn-lg">Pay Now</button>
                        <button type="button" id="clear-cart-btn" class="btn btn-outline-danger">Clear Cart</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cart = {}; // { productId: quantity, ... }
    
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', () => {
            const id = card.dataset.id;
            cart[id] = (cart[id] || 0) + 1;
            renderCart();
        });
    });

    const renderCart = () => {
        const cartList = document.getElementById('cart-list');
        cartList.innerHTML = '';
        let subtotal = 0;
        
        const productData = Array.from(document.querySelectorAll('.product-card')).reduce((acc, card) => {
            acc[card.dataset.id] = { name: card.dataset.name, price: parseFloat(card.dataset.price) };
            return acc;
        }, {});
        
        if (Object.keys(cart).length === 0) {
            cartList.innerHTML = '<li id="cart-empty-msg" class="list-group-item">Click products to add them here.</li>';
        } else {
            for (const id in cart) {
                const product = productData[id];
                const quantity = cart[id];
                subtotal += product.price * quantity;
                
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                    <div>${product.name}</div>
                    <div>
                        <input type="number" value="${quantity}" min="1" class="form-control-sm quantity-input" data-id="${id}" style="width: 60px;">
                        <strong class="ms-2">$${(product.price * quantity).toFixed(2)}</strong>
                    </div>`;
                cartList.appendChild(li);
            }
        }
        
        const tax = subtotal * 0.05;
        const total = subtotal + tax;
        document.getElementById('cart-subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('cart-tax').textContent = `$${tax.toFixed(2)}`;
        document.getElementById('cart-total').textContent = `$${total.toFixed(2)}`;
        
        // Update hidden inputs for form submission
        document.getElementById('cart-items-input').value = JSON.stringify(Object.keys(cart));
        document.getElementById('cart-quantities-input').value = JSON.stringify(cart);
    };

    document.getElementById('cart-list').addEventListener('change', e => {
        if(e.target.classList.contains('quantity-input')){
            const id = e.target.dataset.id;
            const newQuantity = parseInt(e.target.value, 10);
            if(newQuantity > 0){
                cart[id] = newQuantity;
            } else {
                delete cart[id];
            }
            renderCart();
        }
    });

    document.getElementById('clear-cart-btn').addEventListener('click', () => {
        for(const key in cart) { delete cart[key]; }
        renderCart();
    });

    // Initial render
    renderCart();
});
</script>

<?php require 'footer.php'; ?>