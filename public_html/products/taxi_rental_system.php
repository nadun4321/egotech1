<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxi Rental System - Manage Bookings & Fleet | Egotechworld</title>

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
            <h1 class="display-4">Taxi Rental System</h1>
            <p class="lead text-muted">A comprehensive and easy-to-use platform for taxi companies to manage their fleet, handle customer bookings, and optimize their dispatch operations.</p>
        </header>

        <div class="row g-5">
            <div class="col-lg-8">
                <section id="overview">
                    <h2 class="section-title">Overview</h2>
                    <p>Our Taxi Rental System is a modern solution designed to help taxi companies of all sizes streamline their operations. It provides a centralized dashboard to manage everything from incoming booking requests and driver assignments to vehicle maintenance and customer billing. This system helps you improve operational efficiency, reduce dispatch errors, and provide a seamless booking experience for your customers. It's a scalable and secure platform for managing your taxi business.</p>
                </section>

                <hr class="my-4">

                <section id="features">
                    <h2 class="section-title">Key Features</h2>
                    <div class="feature-list">
                        <div class="feature-list-item">
                            <i class="bi bi-calendar-check"></i>
                            <div><strong>Booking & Reservation Management:</strong> A user-friendly interface to manage all customer bookings, including real-time and advance reservations.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-truck-front"></i>
                            <div><strong>Fleet & Driver Management:</strong> Maintain a detailed database of all your vehicles and drivers, track their availability, and manage their schedules.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-geo-alt"></i>
                            <div><strong>Real-time GPS Tracking:</strong> Monitor the real-time location of your fleet and drivers on an interactive map for better dispatching and customer communication.</div>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-person-rolodex"></i>
                            <div><strong>Customer Management:</strong> Keep a record of all your customers, their trip history, and preferences to offer personalized services.</div>
                        </div>
                         <div class="feature-list-item">
                            <i class="bi bi-credit-card"></i>
                            <div><strong>Billing & Payments:</strong> Generate invoices, process payments, and manage a secure system for cashless transactions.</div>
                        </div>
                         <div class="feature-list-item">
                            <i class="bi bi-bar-chart-line"></i>
                            <div><strong>Reporting & Analytics:</strong> Get insights into business performance, trip metrics, and revenue with powerful and customizable reports.</div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <section id="pricing">
                    <h2 class="section-title text-center">Pricing</h2>
                    
                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Standard Plan</div>
                        <div class="card-body text-center">
                            <h5 class="price">Custom</h5>
                            <p class="card-text">Priced based on number of vehicles & drivers.</p>
                            <ul class="list-unstyled">
                                <li>Booking Management</li>
                                <li>Basic Fleet Tracking</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Professional Plan</div>
                        <div class="card-body text-center">
                             <h5 class="price">Custom</h5>
                            <p class="card-text">For growing taxi companies.</p>
                            <ul class="list-unstyled">
                                <li>Real-time GPS</li>
                                <li>Advanced Reporting</li>
                                <li>Priority Support</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card pricing-card mb-4">
                        <div class="card-header text-center">Enterprise Plan</div>
                        <div class="card-body text-center">
                            <h5 class="price">Custom</h5>
                            <p class="card-text">For large-scale rental and taxi businesses.</p>
                             <ul class="list-unstyled">
                                <li>Custom Integrations</li>
                                <li>Dedicated Account Manager</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <hr class="my-4">

                <section id="trial-cta" class="text-center">
                    <h3 class="h4">Start Your Free Trial</h3>
                    <p>Get full access for 14 days, no credit card required.</p>
                    <a href="https://www.egotechworld.com/projects/taxi-trial" class="btn btn-primary btn-lg cta-button">Start My Free Trial Now</a>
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
