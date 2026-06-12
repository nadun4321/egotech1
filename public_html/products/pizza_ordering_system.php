<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Ordering System - Streamline Online Orders & Delivery | Egotechworld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .section-title {
            color: #343a40;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .feature-list-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .feature-list-item .bi {
            font-size: 1.5rem;
            color: #0d6efd; /* Bootstrap Primary Blue */
            margin-right: 15px;
            margin-top: 4px;
        }
        .pricing-card {
            border: 1px solid #dee2e6;
            transition: all 0.3s ease-in-out;
        }
        .pricing-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .pricing-card .card-header {
            background-color: #e9ecef;
            font-weight: 600;
        }
        .price {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .price .period {
            font-size: 1rem;
            font-weight: 400;
            color: #6c757d;
        }
        .cta-button {
            font-size: 1.2rem;
            padding: 12px 30px;
        }
        .footer {
            background-color: #343a40;
            color: #f8f9fa;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../">Ego Tech World</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../projects.html">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <header class="text-center mb-5">
            <h1 class="display-4">Pizza Ordering System</h1>
            <p class="lead text-muted">A complete online ordering system for pizzerias to manage their menu, process customer orders, and streamline delivery and pickup operations.</p>
        </header>

        <div class="row g-5">
            <div class="col-lg-8">
                <section id="overview">
                    <h2 class="section-title">Overview</h2>
                    <p>Our Pizza Ordering System is a powerful platform designed to help pizza restaurants and shops increase sales and improve customer experience. It provides a user-friendly online interface for customers to build their own pizzas and place orders. The system also includes a robust backend for managing the menu, tracking orders in real-time, and optimizing delivery routes. This solution helps you boost your online presence and run your business more efficiently.</p>
                </section>

                <hr class="my-4">

                <section id="features">
                    <h2 class="section-title">Key Features</h2>
                    <div class="feature-list">
                        <div class="feature-list-item">
                            <i class="bi bi-basket"></i>
                            <div><strong>Customizable Menu & Ordering:</strong> Allow customers to easily build their own pizzas, choose toppings, and select from your full menu.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-geo-alt"></i>
                            <div><strong>Delivery & Pickup Management:</strong> Manage delivery zones, track drivers in real-time, and provide an efficient system for in-store pickups.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-cash-stack"></i>
                            <div><strong>Online Payments & POS:</strong> A secure payment gateway for credit cards and mobile payments, integrated with a simple point-of-sale system.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-clock-history"></i>
                            <div><strong>Order Tracking:</strong> Customers can track their order status from preparation to delivery, and you can monitor all orders in a single dashboard.</div>
                        </div>
                         <div class="feature-list-item">
                            <i class="bi bi-people"></i>
                            <div><strong>Customer Management:</strong> Maintain a database of your customers and their order history to personalize marketing and promotions.</div>
                        </div>
                         <div class="feature-list-item">
                            <i class="bi bi-bar-chart-line"></i>
                            <div><strong>Reporting & Analytics:</strong> Gain insights into sales trends, popular menu items, and peak ordering times with detailed reports.</div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <section id="pricing">
                    <h2 class="section-title text-center">Pricing</h2>
                    
                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Starter Plan</div>
                        <div class="card-body text-center">
                            <h5 class="price">$59<span class="period">/month</span></h5>
                            <p class="card-text">For a single-location pizzeria.</p>
                            <ul class="list-unstyled">
                                <li>Online Ordering</li>
                                <li>Basic Menu Management</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Professional Plan</div>
                        <div class="card-body text-center">
                             <h5 class="price">$129<span class="period">/month</span></h5>
                            <p class="card-text">For growing pizza shops with multiple staff.</p>
                            <ul class="list-unstyled">
                                <li>Delivery Management</li>
                                <li>Advanced Reporting</li>
                                <li>Priority Support</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Enterprise Plan</div>
                        <div class="card-body text-center">
                            <h5 class="price">Custom</h5>
                            <p class="card-text">For multi-location pizza chains.</p>
                             <ul class="list-unstyled">
                                <li>Multi-location Dashboard</li>
                                <li>Custom Integrations</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <hr class="my-4">

                <section id="trial-cta" class="text-center">
                    <h3 class="h4">Start Your Free Trial</h3>
                    <p>Get full access for 14 days, no credit card required.</p>
                    <a href="https://www.egotechworld.com/projects/pizza-trial" class="btn btn-primary btn-lg cta-button">Start My Free Trial Now</a>
                </section>
            </div>
        </div>
    </main>

    <footer class="footer mt-auto">
        <div class="container text-center">
            <span>© 2025 Ego Tech World. All rights reserved.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
