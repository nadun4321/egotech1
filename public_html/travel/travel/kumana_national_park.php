<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumana National Park | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/kumana.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Kumana National Park</h1>
    <p class="lead text-dark">A Haven for Birdwatchers</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Kumana National Park</h2>
    <p class="content text-justify">
        **Kumana National Park**, located on the southeastern coast of Sri Lanka, is a paradise for bird enthusiasts. Spanning over **35,664 hectares**, the park is renowned for its diverse wetland ecosystems, which attract a wide variety of resident and migratory birds. Kumana is also home to elephants, leopards, and crocodiles, offering a unique wildlife experience.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Bird Watching</h5>
                <p>Spot flamingos, herons, and painted storks at the Kumana Villu, a famous bird nesting site.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Wildlife Safaris</h5>
                <p>Explore the park on a safari to see elephants, leopards, and a variety of reptiles.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Kumana Villu</h5>
                <p>Visit this large swampy lagoon, which serves as a key nesting and breeding ground for birds.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Diverse Ecosystems</h5>
                <p>Discover a mix of mangroves, lagoons, and grasslands that support the park's rich biodiversity.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/kumana1.jpg" alt="Birds in Kumana National Park" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/kumana2.jpg" alt="Kumana Villu Wetlands" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/kumana3.jpg" alt="Wildlife Safari in Kumana" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Kumana National Park on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63307.18334491399!2d81.60058391748957!3d6.571333556184396!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae4326faaa663b3%3A0xe5f3f80c85c8d217!2sKumana%20National%20Park!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
