<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mirissa | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/mirissa.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Mirissa</h1>
    <p class="lead text-dark">A Beach Paradise in Southern Sri Lanka</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Mirissa</h2>
    <p class="content text-justify">
        Mirissa is a charming coastal town located in the southern province of Sri Lanka. Known for its stunning **golden beaches**, crystal-clear waters, and vibrant marine life, it is a favorite destination for beach lovers and adventure seekers alike. From **whale watching** to relaxing on the beach, Mirissa offers a perfect getaway for anyone seeking tranquility and natural beauty.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Whale Watching</h5>
                <p>Embark on a thrilling boat ride to witness blue whales, sperm whales, and dolphins in their natural habitat.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Mirissa Beach</h5>
                <p>Relax on the golden sands, swim in the turquoise waters, and enjoy the scenic beauty of this serene beach.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Coconut Tree Hill</h5>
                <p>Visit this iconic hill adorned with coconut trees, offering panoramic views of the Indian Ocean.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Water Sports</h5>
                <p>Try out water activities like snorkeling, surfing, and paddleboarding for an adventurous experience.</p>
            </div>
        </div>
    </div>
</div>

<!-- Visitor Tips Section -->
<div class="container my-4">
    <h2 class="section-title">Visitor Tips</h2>
    <ul class="content">
        <li><strong>Best Time to Visit:</strong> The best time to visit Mirissa is from **November to April**, as the weather is sunny and perfect for beach activities and whale watching. Avoid the monsoon season (May to October) when rain can be frequent.</li>
        <li><strong>What to Bring:</strong> Don’t forget to bring sunscreen, a hat, swimwear, and comfortable clothing for water activities. If you plan to go whale watching, be sure to bring a camera to capture the stunning views.</li>
        <li><strong>Local Cuisine:</strong> Try fresh seafood dishes and local Sri Lankan cuisine at the beachside cafes. Popular dishes include **seafood curry** and **hoppers** (a traditional Sri Lankan pancake).</li>
        <li><strong>Clothing:</strong> When visiting the beach, light clothing is ideal. If visiting nearby temples, be sure to dress modestly and carry a scarf to cover your shoulders.</li>
    </ul>
</div>

<!-- Nearby Attractions Section -->
<div class="container my-4">
    <h2 class="section-title">Nearby Attractions</h2>
    <ul class="content">
        <li><strong>Galle Fort:</strong> Just **30 km** away, this UNESCO World Heritage Site features Dutch colonial architecture, cobblestone streets, and scenic ocean views. Explore its museums, cafes, and historic landmarks.</li>
        <li><strong>Unawatuna Beach:</strong> Located **20 km** from Mirissa, this beach is known for its golden sands, crystal-clear waters, and vibrant nightlife.</li>
        <li><strong>Weligama Bay:</strong> A **15-minute drive** from Mirissa, Weligama is famous for its calm waters and is a great spot for beginner surfers.</li>
        <li><strong>Kushtarajagala Temple:</strong> Situated **7 km** from Mirissa, this ancient Buddhist temple is home to an impressive statue of the reclining Buddha.</li>
    </ul>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/mirissa1.jpg" alt="Mirissa Beach" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/mirissa2.jpg" alt="Whale Watching in Mirissa" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/mirissa3.jpg" alt="Coconut Tree Hill" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Mirissa on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63324.68178602466!2d80.44167991792285!3d5.948367455817158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae147dd57f474c7%3A0x81c5f6fadb6fa53b!2sMirissa!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
