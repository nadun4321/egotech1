<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinharaja Rain Forest | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/sinharaja.jpg') no-repeat center center;
            background-size: cover;
            height: 400px;
            border-radius: 8px;
        }
        .section-title {
            margin: 2rem 0 1rem;
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
            text-align: center;
        }
        .content {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        .gallery img {
            object-fit: cover;
            height: 200px;
            border-radius: 8px;
            transition: transform 0.3s;
        }
        .gallery img:hover {
            transform: scale(1.05);
        }
        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
<?php include 'nbar.php' ?>
<!-- Header -->
<header class="bg-warning text-center py-4">
    <h1 class="fw-bold text-dark">Sinharaja Rain Forest</h1>
    <p class="lead text-dark">A UNESCO World Heritage Rainforest</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Sinharaja Rain Forest</h2>
    <p class="content text-justify">
        The **Sinharaja Rain Forest**, a UNESCO World Heritage Site, is Sri Lanka's last viable area of tropical rainforest. Located in the southwestern region, this biodiverse wonderland spans approximately **11,187 hectares** and is home to a rich array of endemic flora and fauna. Sinharaja translates to **"Lion King"**, reflecting its majestic and untamed beauty.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Biodiversity</h5>
                <p>Explore the forest's incredible variety of endemic trees, birds, and mammals.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Guided Trails</h5>
                <p>Follow expert guides on trails through the dense rainforest and learn about its unique ecosystem.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Bird Watching</h5>
                <p>Spot rare and endemic bird species, including the Sri Lanka Blue Magpie and the Green-Billed Coucal.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Waterfalls</h5>
                <p>Discover hidden waterfalls within the forest, perfect for relaxing and enjoying nature.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/sinharaja1.jpg" alt="Sinharaja Rainforest Trail" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/sinharaja2.jpg" alt="Biodiversity in Sinharaja" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/sinharaja3.jpg" alt="Waterfalls in Sinharaja" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Sinharaja Forest on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63310.90646474263!2d80.49083071745644!3d6.420799856334135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3d4ca82f35e03%3A0x799676f1d0ba817e!2sSinharaja%20Forest%20Reserve!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
            width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2024 Top Tourist Places in Sri Lanka | Designed by Terry Cabs</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
