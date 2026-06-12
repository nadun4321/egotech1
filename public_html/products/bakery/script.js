document.addEventListener('DOMContentLoaded', () => {
    // --- Element Selectors ---
    // (Previous selectors are the same)
    const productList = document.getElementById('productList'); /* ... */
    
    // NEW selectors for edit modal
    const editProductModalEl = new bootstrap.Modal(document.getElementById('editProductModal'));
    const editProductForm = document.getElementById('editProductForm');
    const editProductId = document.getElementById('edit-product-id');
    const editName = document.getElementById('edit-name');
    const editPrice = document.getElementById('edit-price');
    const editCurrentImage = document.getElementById('edit-current-image');


    // --- (State Management and other functions are mostly unchanged) ---
    let products = [], cart = [];
    const fetchProducts = async () => { /* ... */ };


    // MODIFIED: renderProducts function now includes Edit and Delete buttons
    const renderProducts = () => {
        productList.innerHTML = '';
        if (products.length > 0) {
            products.forEach(product => {
                const imageUrl = product.image_url ? product.image_url : 'https://via.placeholder.com/300x200.png?text=No+Image';
                const productCard = `
                    <div class="col">
                        <div class="card product-card h-100">
                            <div class="product-card-clickable" data-product-id="${product.id}">
                                <img src="${imageUrl}" class="card-img-top" alt="${product.name}">
                                <div class="card-body text-center">
                                    <h5 class="card-title fs-6">${product.name}</h5>
                                    <p class="card-text fw-bold text-primary">$${parseFloat(product.price).toFixed(2)}</p>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-secondary edit-btn" data-product-id="${product.id}">Edit</button>
                                <button class="btn btn-sm btn-outline-danger delete-btn" data-product-id="${product.id}">Delete</button>
                            </div>
                        </div>
                    </div>`;
                productList.insertAdjacentHTML('beforeend', productCard);
            });
        } else { /* ... */ }
    };
    
    // --- (renderCart, updateTotals, fetchOrderHistory, renderOrderHistory are unchanged) ---
    
    // --- Event Handlers ---
    
    // MODIFIED: productList listener now handles add, edit, and delete clicks
    productList.addEventListener('click', (e) => {
        // Add to cart
        if (e.target.closest('.product-card-clickable')) {
            const card = e.target.closest('.product-card-clickable');
            const productId = card.dataset.productId;
            // (Add to cart logic is unchanged)
            /* ... */
        }
        // Handle Delete
        if (e.target.classList.contains('delete-btn')) {
            const productId = e.target.dataset.productId;
            handleDelete(productId);
        }
        // Handle Edit
        if (e.target.classList.contains('edit-btn')) {
            const productId = e.target.dataset.productId;
            handleEdit(productId);
        }
    });

    // --- NEW: Edit and Delete Handler Functions ---
    const handleDelete = async (productId) => {
        if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
            return;
        }
        const formData = new FormData();
        formData.append('product_id', productId);

        try {
            const response = await fetch('api.php?action=delete_product', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.status === 'success') {
                fetchProducts(); // Refresh the list
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) { console.error('Delete error:', error); }
    };

    const handleEdit = (productId) => {
        const product = products.find(p => p.id == productId);
        if (product) {
            // Pre-fill the modal form
            editProductId.value = product.id;
            editName.value = product.name;
            editPrice.value = product.price;
            editCurrentImage.src = product.image_url ? product.image_url : '';
            editProductForm.reset(); // Reset file input
            
            // Show the modal
            editProductModalEl.show();
        }
    };

    // --- NEW: Event listener for the Edit Form submission ---
    editProductForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(editProductForm);

        try {
            const response = await fetch('api.php?action=update_product', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.status === 'success') {
                editProductModalEl.hide(); // Close the modal
                fetchProducts(); // Refresh the product list
            } else {
                alert('Update failed: ' + result.message);
            }
        } catch (error) { console.error('Update error:', error); }
    });

    // --- (Other event listeners like cart, pay now, add product form are unchanged) ---
    
    // --- Initial Load ---
    fetchProducts();
    // fetchOrderHistory(); // (call this as before)
});

// --- Handle Checkout (Pay Now) ---
document.getElementById('pay-now-btn').addEventListener('click', async () => {
    if (cart.length === 0) {
        alert('Cart is empty!');
        return;
    }

    try {
        const response = await fetch('api.php?action=process_order', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(cart) // send current cart items
        });
        const result = await response.json();

        if (result.status === 'success') {
            // Show receipt in modal
            generateReceipt(result.order_id);

            // Clear cart
            cart = [];
            renderCart();
            updateTotals();

            // Reload order history
            fetchOrderHistory();
        } else {
            alert('Payment failed: ' + result.message);
        }
    } catch (error) {
        console.error('Checkout error:', error);
    }
});

const generateReceipt = async (orderId) => {
    // Fetch order details from history
    try {
        const response = await fetch('api.php?action=get_order_history');
        const result = await response.json();

        if (result.status === 'success') {
            const order = result.history.find(o => o.id == orderId);
            if (order) {
                const receiptHTML = `
                    <h5>Receipt #${order.id}</h5>
                    <p><strong>Date:</strong> ${order.created_at}</p>
                    <p><strong>Items:</strong><br>${order.items_summary}</p>
                    <hr>
                    <p><strong>Total Paid:</strong> $${parseFloat(order.total).toFixed(2)}</p>
                `;
                document.getElementById('receipt-content').innerHTML = receiptHTML;

                // Show receipt modal
                const receiptModalEl = new bootstrap.Modal(document.getElementById('receiptModal'));
                receiptModalEl.show();
            }
        }
    } catch (error) {
        console.error('Receipt error:', error);
    }
};
