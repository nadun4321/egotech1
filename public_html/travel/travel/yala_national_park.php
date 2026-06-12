<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yala National Park | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/yala.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Yala National Park</h1>
    <p class="lead text-dark">A Wildlife Paradise in Sri Lanka</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Yala National Park</h2>
    <p class="content text-justify">
        Located in southeastern Sri Lanka, **Yala National Park** is the country’s second-largest national park and one of its most popular wildlife destinations. Covering an area of over **978 square kilometers**, Yala is renowned for its rich biodiversity, including leopards, elephants, sloth bears, and a variety of bird species. It's a must-visit destination for nature enthusiasts and photographers.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Leopard Safaris</h5>
                <p>Experience thrilling safaris to spot the elusive Sri Lankan leopard, one of Yala's top attractions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Bird Watching</h5>
                <p>Discover over 200 species of birds, including flamingos, peacocks, and migratory species.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Elephant Herds</h5>
                <p>Observe majestic elephants in their natural habitat during your safari adventures.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Scenic Landscapes</h5>
                <p>Marvel at Yala's diverse landscapes, from dense forests to open grasslands and lagoons.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/yala1.jpg" alt="Leopard in Yala National Park" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/yala2.jpg" alt="Elephants in Yala" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/yala3.jpg" alt="Bird Watching in Yala" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Yala National Park on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63307.76147422056!2d81.526513417477!3d6.361155056349113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae43563d8f4934d%3A0x704028b90dfbc663!2sYala%20National%20Park!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
