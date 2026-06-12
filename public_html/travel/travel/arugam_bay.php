<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arugam Bay | Sri Lanka's Surfing Paradise</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/arugam_bay.jpg') no-repeat center center;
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
<header class="bg-success text-center py-4">
    <h1 class="fw-bold text-dark">Arugam Bay</h1>
    <p class="lead text-dark">Sri Lanka's Surfing Paradise</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title text-center mb-4">About Arugam Bay</h2>
    <p class="content text-justify">
        Located on the eastern coast of Sri Lanka, **Arugam Bay** is a globally renowned surfing destination. Famous for its **golden beaches**, laid-back vibe, and thrilling surf breaks, it attracts surfers and travelers from around the world. Beyond surfing, Arugam Bay offers a blend of natural beauty, vibrant culture, and exciting wildlife safaris.
    </p>
    <p class="content text-justify">
        Arugam Bay is also known for its rich cultural diversity. Visitors can explore ancient Buddhist temples, pristine beaches, and tranquil lagoons. The area is perfect for anyone seeking adventure, relaxation, or a cultural journey. Whether you're a surfer, a nature enthusiast, or someone seeking peace, Arugam Bay offers something for everyone.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title text-center mb-4">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Surfing</h5>
                <p>Ride the waves at world-class surf points like Main Point, Whiskey Point, and Peanut Farm. Perfect for both beginners and professionals.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Lagoon Safaris</h5>
                <p>Explore the serene lagoons nearby, home to exotic birds and wildlife. Ideal for nature lovers and photographers.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Kumana National Park</h5>
                <p>Experience an unforgettable safari at this nearby park, famous for its elephants, leopards, and abundant birdlife.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Cultural Sites</h5>
                <p>Visit ancient temples and cultural landmarks like Muhudu Maha Viharaya and Kudumbigala Monastery, showcasing Arugam Bay's rich heritage.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Yoga and Wellness</h5>
                <p>Unwind with yoga sessions by the beach, surrounded by the natural beauty of Arugam Bay. Relax and rejuvenate your mind and body.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Beaches and Relaxation</h5>
                <p>Relax on the soft sandy beaches of Arugam Bay, perfect for sunbathing, swimming, and enjoying the warm Sri Lankan climate.</p>
            </div>
        </div>
    </div>
</div>

<!-- Visitor Tips Section -->
<div class="container my-4">
    <h2 class="section-title">Visitor Tips</h2>
    <ul class="content">
        <li><strong>Best Time to Visit:</strong> The best time to visit Arugam Bay is during the **surfing season** from **April to October**, but the climate is pleasant year-round for those who want to relax and explore.</li>
        <li><strong>What to Pack:</strong> Bring **swimwear, sunscreen, surf gear** (if you're a surfer), **light clothes** for hot days, and **a camera** to capture the beautiful surroundings.</li>
        <li><strong>Safety:</strong> Always be cautious while surfing, especially for beginners. Follow local guides' instructions to avoid dangerous currents.</li>
        <li><strong>Local Food:</strong> Don't miss out on **Sri Lankan seafood** such as **fresh fish curry**, **lobster**, and **rice and curry**. Arugam Bay has great beachfront restaurants that serve authentic Sri Lankan dishes.</li>
    </ul>
</div>

<!-- Nearby Attractions Section -->
<div class="container my-4">
    <h2 class="section-title">Nearby Attractions</h2>
    <ul class="content">
        <li><strong>Yala National Park:</strong> Located **120 km** from Arugam Bay, famous for its diverse wildlife, including elephants and leopards.</li>
        <li><strong>Magul Maha Viharaya:</strong> A historical Buddhist temple, located **10 km** from Arugam Bay, dating back to the 2nd century BC.</li>
        <li><strong>Panama Beach:</strong> A tranquil, less-crowded beach near Arugam Bay, perfect for relaxing and watching the sunset.</li>
        <li><strong>Peanut Farm Beach:</strong> A hidden beach that offers perfect conditions for surfing and a peaceful atmosphere.</li>
    </ul>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title text-center mb-4">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/arugam_bay1.jpg" alt="Arugam Bay Surfing" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/arugam_bay2.jpg" alt="Lagoon Safari at Arugam Bay" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/arugam_bay3.jpg" alt="Wildlife at Kumana National Park" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title text-center mb-4">Explore Arugam Bay Beach on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63305.78925135422!2d81.82449531789955!3d6.850077056085418!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3093c4cb6c0e3%3A0xeaf8ff7c15313485!2sArugam%20Bay%20Beach!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
