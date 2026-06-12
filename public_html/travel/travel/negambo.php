<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Negombo | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/negombo.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Negombo</h1>
    <p class="lead text-dark">The Gateway to Sri Lanka</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Negombo</h2>
    <p class="content text-justify">
        **Negombo**, located just north of Colombo, is a charming coastal city known for its **golden beaches**, **fishing villages**, and **Dutch-era landmarks**. Often referred to as the gateway to Sri Lanka due to its proximity to the Bandaranaike International Airport, Negombo offers a perfect blend of relaxation, culture, and history for travelers.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Negombo Beach</h5>
                <p>Relax on the sandy shores, enjoy the cool breeze, and savor fresh seafood by the beach.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Dutch Canal</h5>
                <p>Take a boat ride along the historic canal, originally built by the Dutch in the 17th century.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">St. Mary’s Church</h5>
                <p>Visit this stunning Catholic church, known for its intricate paintings and architecture.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Negombo Fish Market</h5>
                <p>Experience the vibrant daily fish auction and witness the life of local fishermen.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/negombo1.jpg" alt="Negombo Beach" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/negombo2.jpg" alt="Dutch Canal in Negombo" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/negombo3.jpg" alt="St. Mary’s Church in Negombo" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Negombo on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63338.01394927027!2d79.83549406701791!3d7.213161555588407!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2f742222ab9f7%3A0x2bdb71bc7b1af36b!2sNegombo!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
