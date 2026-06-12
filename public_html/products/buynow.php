<?php
// --- Generic Product Details Catcher ---
// This script now catches product details from the URL parameters.
// It does NOT contain a hardcoded list of products, making it reusable.

// Example URL structure:
// buynow.php?product_name=Hospital%20Plan&price=49&period=/month&desc=For%20medium%20hospitals.

// --- Logic to Identify the System from URL ---
// Sanitize and get the product details from the URL's GET parameters.
$product_name = isset($_GET['product_name']) ? htmlspecialchars(trim($_GET['product_name'])) : null;
$price = isset($_GET['price']) ? htmlspecialchars(trim($_GET['price'])) : null;
$period = isset($_GET['period']) ? htmlspecialchars(trim($_GET['period'])) : '';
$description = isset($_GET['desc']) ? htmlspecialchars(trim($_GET['desc'])) : 'No description provided.';

// --- Page & Form Logic ---
// Check if we have the minimum required info (product name and price).
$is_valid_product = $product_name && $price;

// Determine if this is a custom quote request vs. a standard purchase.
$is_custom_quote = ($is_valid_product && strtolower($price) === 'custom');

// Set the page title and button text based on the product info.
$page_title = $is_valid_product ? 'Checkout: ' . $product_name : 'Invalid Product';
$submit_button_text = $is_custom_quote ? 'Submit Quote Request' : 'Complete Purchase';

// Format the price for display.
if ($is_custom_quote) {
    $price_display = 'Custom Quote';
} elseif ($is_valid_product) {
    $price_display = '$' . number_format((float)$price, 2) . '<span class="period">' . $period . '</span>';
} else {
    $price_display = 'N/A';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | Egotechworld</title>
     <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .price { font-size: 2.5rem; font-weight: 700; }
        .price .period { font-size: 1rem; font-weight: 400; color: #6c757d; }
        .container { max-width: 800px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand" href="#">Ego Tech World Checkout</a>
        </div>
    </nav>

    <main class="container">
        <?php if ($is_valid_product): ?>
            <!-- Checkout form is displayed if product details are found in the URL -->
            <h1 class="mb-4">Secure Checkout</h1>
            
            <!-- Order Summary Card -->
            <div class="card mb-4">
                <div class="card-header bg-light"><h5 class="mb-0">Order Summary</h5></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><?php echo $product_name; ?></h4>
                            <p class="text-muted mb-0"><?php echo $description; ?></p>
                        </div>
                        <div class="text-end">
                            <h4 class="price mb-0"><?php echo $price_display; // Raw HTML is used here for styling ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer and Payment Form -->
            <form action="process_payment.php" method="POST">
                <!-- Hidden fields to pass product data on submit -->
                <input type="hidden" name="product_name" value="<?php echo $product_name; ?>">
                <input type="hidden" name="product_price" value="<?php echo $price; ?>">

                <!-- Customer Information -->
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Your Information</h5></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullName" name="full_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="companyName" class="form-label">Company/Organization Name</label>
                                <input type="text" class="form-control" id="companyName" name="company_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Section (hidden for custom quote) -->
                <?php if (!$is_custom_quote): ?>
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Payment Method</h5></div>
                    <div class="card-body">
                        <!-- Credit Card Fields -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" value="credit_card" checked>
                                <label class="form-check-label" for="creditCard"><i class="bi bi-credit-card-fill"></i> Credit / Debit Card</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3"><label for="cardNumber" class="form-label">Card Number</label><input type="text" class="form-control" id="cardNumber" placeholder="•••• •••• •••• ••••"></div>
                            <div class="col-md-6 mb-3"><label for="expiryDate" class="form-label">Expiry Date</label><input type="text" class="form-control" id="expiryDate" placeholder="MM / YY"></div>
                            <div class="col-md-6 mb-3"><label for="cvc" class="form-label">CVC</label><input type="text" class="form-control" id="cvc" placeholder="•••"></div>
                        </div>
                        <!-- PayPal Option -->
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="paypal" value="paypal">
                            <label class="form-check-label" for="paypal"><i class="bi bi-paypal"></i> PayPal</label>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Submit Button -->
                <div class="d-grid">
                   <button type="submit" class="btn btn-primary btn-lg"><?php echo $submit_button_text; ?></button>
                </div>
            </form>
        <?php else: ?>
            <!-- Error message if the product details are missing from URL -->
            <div class="alert alert-danger text-center">
                <h4 class="alert-heading">Product Information Missing!</h4>
                <p>Could not determine which product you are trying to buy. Please return to the products page and try again.</p>
            </div>
        <?php endif; ?>
    </main>

    <footer class="text-center text-muted py-4">
        <p>&copy; <?php echo date("Y"); ?> Ego Tech World. All rights reserved.</p>
    </footer>

</body>
</html>
