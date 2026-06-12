<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ramboda Falls | Top Tourist Places in Sri Lanka</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-image {
            background: url('images/ramboda.jpg') no-repeat center center;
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
    <h1 class="fw-bold text-dark">Ramboda Falls</h1>
    <p class="lead text-dark">A Hidden Gem in the Hill Country</p>
</header>

<!-- Hero Image -->
<div class="container my-4">
    <div class="hero-image w-100"></div>
</div>

<!-- Introduction Section -->
<div class="container">
    <h2 class="section-title">About Ramboda Falls</h2>
    <p class="content text-justify">
        **Ramboda Falls**, located in the picturesque hill country of Sri Lanka, is a stunning 109-meter-high waterfall that attracts nature lovers and travelers alike. Nestled amidst lush greenery and surrounded by tea plantations, Ramboda Falls offers breathtaking views and a serene environment, making it an ideal stop for those exploring Nuwara Eliya.
    </p>
</div>

<!-- Key Attractions -->
<div class="container my-4">
    <h2 class="section-title">Key Attractions</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Scenic Beauty</h5>
                <p>Marvel at the cascading waters and lush surroundings of this majestic waterfall.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Hiking Trails</h5>
                <p>Enjoy scenic hikes through tea plantations and forests to reach the falls.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Photography</h5>
                <p>Capture stunning shots of the waterfall and the serene hill country landscape.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 text-center shadow-sm">
                <h5 class="fw-bold">Tea Plantations</h5>
                <p>Explore the nearby tea estates and enjoy a cup of fresh Ceylon tea.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image Gallery -->
<div class="container my-4">
    <h2 class="section-title">Gallery</h2>
    <div class="row g-3 gallery">
        <div class="col-6 col-md-4">
            <img src="images/ramboda1.jpg" alt="Ramboda Falls View" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/ramboda2.jpg" alt="Hiking to Ramboda Falls" class="img-fluid w-100">
        </div>
        <div class="col-6 col-md-4">
            <img src="images/ramboda3.jpg" alt="Tea Plantations near Ramboda" class="img-fluid w-100">
        </div>
    </div>
</div>

<!-- Google Map Section -->
<div class="container my-4">
    <h2 class="section-title">Explore Ramboda Falls on the Map</h2>
    <div class="embed-responsive embed-responsive-16by9">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63304.56450584286!2d80.70576296758335!3d7.045968555971682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae4730da3d83479%3A0xff7c265be57f78cd!2sRamboda%20Falls!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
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
