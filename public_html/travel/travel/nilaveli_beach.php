<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilaveli Beach | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/nilaveli.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Nilaveli Beach</h1>
    <p class="lead text-dark">A Tranquil Beach on Sri Lanka's East Coast</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Nilaveli Beach</h2>
    <p class="content text-justify">
        Located near the historic city of Trincomalee, **Nilaveli Beach** is one of Sri Lanka's most serene and pristine beaches. Known for its **calm turquoise waters**, powdery white sands, and peaceful atmosphere, it is an ideal destination for relaxation and exploration. The nearby **Pigeon Island National Park** adds to the allure of Nilaveli, making it a favorite among nature lovers and adventure seekers.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Pigeon Island National Park</h5>
                <p>Explore the stunning coral reefs and vibrant marine life of this protected national park.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Snorkeling</h5>
                <p>Dive into the crystal-clear waters to discover the underwater world of Nilaveli.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Relaxation</h5>
                <p>Unwind on the soft sands of Nilaveli Beach, surrounded by natural beauty and tranquility.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Boat Rides</h5>
                <p>Enjoy scenic boat rides to nearby islands and picturesque spots along the coastline.</p>
            </div>
        </div>
    </div>
</div>

<!-- Visitor Tips Section -->
<div class="container my-4">
    <h2 class="section-title">Visitor Tips</h2>
    <ul class="content">
        <li><strong>Best Time to Visit:</strong> The best time to visit Nilaveli Beach is between **December and March**, when the weather is dry and pleasant.</li>
        <li><strong>What to Pack:</strong> Bring **swimwear, sunscreen**, a **hat**, and **snorkeling gear** for exploring the reefs. Don’t forget your **camera** to capture the stunning beach views!</li>
        <li><strong>Safety:</strong> The waters of Nilaveli Beach are generally calm, but it's always a good idea to follow the instructions of local guides and lifeguards, especially if you're going snorkeling or swimming in deeper areas.</li>
    </ul>
</div>

<!-- Nearby Attractions Section -->
<div class="container my-4">
    <h2 class="section-title">Nearby Attractions</h2>
    <ul class="content">
        <li><strong>Trincomalee:</strong> Visit the historic town of Trincomalee for its natural harbor, ancient temples, and rich colonial history.</li>
        <li><strong>Koneswaram Temple:</strong> A Hindu temple perched on a cliff offering panoramic views of Trincomalee and the Bay of Bengal.</li>
        <li><strong>Nilaveli Beach’s Coral Reefs:</strong> Discover vibrant coral reefs and diverse marine life around Nilaveli, ideal for underwater exploration.</li>
    </ul>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/nilaveli1.jpg" alt="Nilaveli Beach View" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/nilaveli2.jpg" alt="Snorkeling at Nilaveli" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/nilaveli3.jpg" alt="Pigeon Island National Park" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Nilaveli Beach on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63290.61770002435!2d81.16346346772487!3d8.736609555701566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae6a2cdbd488d37%3A0xab6225cf6e41b66e!2sNilaveli%20Beach!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
