<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hikkaduwa Beach | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/hikkaduwabeach.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Hikkaduwa Beach</h1>
    <p class="lead text-dark">A Vibrant Coastal Paradise in Sri Lanka</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Hikkaduwa Beach</h2>
    <p class="content text-justify">
        Hikkaduwa Beach is one of Sri Lanka's most lively and popular beach destinations. Located on the southwestern coast, it is famous for its **pristine coral reefs**, golden sands, and vibrant nightlife. Visitors can enjoy a mix of relaxation, adventure, and cultural experiences, making it a perfect getaway for all types of travelers.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Coral Sanctuary</h5>
                <p>Explore the vibrant coral reefs teeming with marine life, ideal for snorkeling and diving.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Surfing</h5>
                <p>Catch the waves at Hikkaduwa's surfing spots, perfect for beginners and professionals alike.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Sea Turtles</h5>
                <p>Visit the turtle hatcheries and witness sea turtles in their natural habitat along the beach.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Nightlife</h5>
                <p>Enjoy Hikkaduwa's lively nightlife with beachside bars, music, and delicious local cuisine.</p>
            </div>
        </div>
    </div>
</div>

<!-- Visitor Tips Section -->
<div class="container my-4">
    <h2 class="section-title">Visitor Tips</h2>
    <ul class="content">
        <li><strong>Best Time to Visit:</strong> The best time to visit Hikkaduwa is from **November to April**, during the dry season when the weather is perfect for beach activities.</li>
        <li><strong>What to Bring:</strong> Pack swimwear, sunscreen, sunglasses, a hat, and a camera for capturing the beautiful beach moments.</li>
        <li><strong>Safety Tips:</strong> Be cautious when swimming in deep waters. Always follow the lifeguard’s instructions for safety while snorkeling or surfing.</li>
        <li><strong>Local Cuisine:</strong> Hikkaduwa is known for its fresh seafood. Don’t miss out on the local Sri Lankan dishes like **fish curry**, **seafood fried rice**, and **hoppers** (Sri Lankan pancakes).</li>
    </ul>
</div>

<!-- Nearby Attractions Section -->
<div class="container my-4">
    <h2 class="section-title">Nearby Attractions</h2>
    <ul class="content">
        <li><strong>Galle Fort:</strong> A UNESCO World Heritage Site, located **17 km** from Hikkaduwa, showcasing colonial architecture and vibrant streets.</li>
        <li><strong>Koggala Beach:</strong> Just **10 km** from Hikkaduwa, a quieter and less crowded beach perfect for relaxing.</li>
        <li><strong>Sea Turtle Hatchery:</strong> Located **5 km** away, this hatchery is dedicated to the conservation of sea turtles.</li>
        <li><strong>Yatagala Raja Maha Viharaya:</strong> A serene Buddhist temple located **9 km** away, offering a tranquil atmosphere and stunning views.</li>
    </ul>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/hikkaduwabeach1.jpg" alt="Hikkaduwa Coral Reefs" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/hikkaduwabeach2.jpg" alt="Surfing at Hikkaduwa" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/hikkaduwabeach3.jpg" alt="Sea Turtles in Hikkaduwa" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Hikkaduwa Beach on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63322.764534822275!2d80.09992176793827!3d6.140728455796597!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae1734c1b9b9c5d%3A0xf89e45b7dba9db9d!2sHikkaduwa%20Beach!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
<?php include 'footer.php'; ?>
