<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Terry Cabs & Rent a Car - Your Travel Partner for reliable Nano Taxi and car rental services in Kegalle.">
    <meta name="keywords" content="Car rental, Nano Taxi, Kegalle, Travel, Rent a car, Self-drive cars">
    <meta name="author" content="Terry Cabs & Rent a Car">
    <title>Egotech Travel developer</title>
         <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121" crossorigin="anonymous"></script>
    <!-- Favicon -->
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXX-Y"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'UA-XXXXX-Y');
    </script>

    <!-- Initial CSS for Basic Styling -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        header {
            padding-top:100px;
            padding-bottom:100px;
            background-color: #007bff;
            color: white;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        header a:hover {
            text-decoration: underline;
        }

        .container-fluid {
            margin: 0 auto;
            padding: 0 1rem;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn {
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            transform: scale(1.02);
            background-color: #0056b3;
        }

        .rounded {
            border-radius: 0.5rem !important;
        }

        @media (max-width: 768px) {
            header {
                text-align: center;
            }
            .card {
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>

<?php
// Get the current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
      <div class="container">
         <a class="navbar-brand fw-bold" href="https://www.egotechworld.com/travel" title="Go to EgoTECH travel page">EgoTECH Travel</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav me-3">
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/jobs.php">Jobs</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/services.php">Services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/projects.php">Projects</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/courses.php">Courses</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://www.egotechworld.com/about.php">About</a>
            </li>
          </ul>
          <a href="https://www.egotechworld.com/login.php" class="btn btn-outline-dark">Login</a>
        </div>
      </div>
    </nav>

<header class="hero-header text-center">
    <h1 class="fw-bold">Top Tourist Places in Sri Lanka</h1>
    <p class="lead">Explore the beauty, culture, and adventures Sri Lanka has to offer.</p>
</header>

<div class="container py-4">
    <h2 class="section-title">Travel Destination Cities</h2>
    <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/colombo.jpg" class="card-img-top" alt="Colombo City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Colombo City</h6>
                    <a href="travel/colombo.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/galle.jpg" class="card-img-top" alt="Galle City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Galle City</h6>
                    <a href="travel/galle.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/jaffna.jpg" class="card-img-top" alt="Jaffna City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Jaffna City</h6>
                    <a href="travel/j.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/kandy.jpg" class="card-img-top" alt="Kandy City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Kandy City</h6>
                    <a href="travel/kandy.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="section-title">Cultural and Historical Sites</h2>
    <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/sigiriya.jpg" class="card-img-top" alt="Sigiriya Rock Fortress">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Sigiriya Rock Fortress</h6>
                    <a href="travel/sigiriya.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/tooth_temple.jpg" class="card-img-top" alt="Temple of the Sacred Tooth Relic">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Temple of the Sacred Tooth Relic</h6>
                    <a href="travel/tooth-temple.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/anuradhapura.jpg" class="card-img-top" alt="Anuradhapura Sacred City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Anuradhapura Sacred City</h6>
                    <a href="travel/anuradhapura.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/polonnaruwa.jpg" class="card-img-top" alt="Polonnaruwa Ancient City">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Polonnaruwa Ancient City</h6>
                    <a href="travel/polonnaruwa.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/dambulla.jpg" class="card-img-top" alt="Dambulla Cave Temple">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Dambulla Cave Temple</h6>
                    <a href="travel/dambulla.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/galle.jpg" class="card-img-top" alt="Galle Fort">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Galle Fort</h6>
                    <a href="travel/galle-fort.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/mihintale.jpg" class="card-img-top" alt="Mihintale">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Mihintale</h6>
                    <a href="travel/mihintale.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="section-title">Scenic and Natural Wonders</h2>
    <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/ella.jpg" class="card-img-top" alt="Ella (Nine Arches Bridge)">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Ella (Nine Arches Bridge)</h6>
                    <a href="travel/ella.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/horton.jpg" class="card-img-top" alt="Horton Plains National Park">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Horton Plains National Park</h6>
                    <a href="travel/horton-plains.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/nuwara_eliya.jpg" class="card-img-top" alt="Nuwara Eliya">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Nuwara Eliya</h6>
                    <a href="travel/nuwara-eliya.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/adamspeak.jpg" class="card-img-top" alt="Adam's Peak">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Adam's Peak</h6>
                    <a href="travel/adamspeak.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="section-title">Beaches and Coastal Areas</h2>
    <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/mirissa.jpg" class="card-img-top" alt="Mirissa">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Mirissa</h6>
                    <a href="travel/mirissa.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/unawatuna.jpg" class="card-img-top" alt="Unawatuna Beach">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Unawatuna Beach</h6>
                    <a href="travel/unawatuna_beach.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/hikkaduwabeach.jpg" class="card-img-top" alt="Hikkaduwa Beach">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Hikkaduwa Beach</h6>
                    <a href="travel/hikkaduwa_beach.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/arugam_bay.jpg" class="card-img-top" alt="Arugam Bay">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Arugam Bay</h6>
                    <a href="travel/arugam_bay.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/nilaveli.jpg" class="card-img-top" alt="Nilaveli Beach">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Nilaveli Beach</h6>
                    <a href="travel/nilaveli_beach.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/bentota.jpg" class="card-img-top" alt="Bentota Beach">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Bentota Beach</h6>
                    <a href="travel/bentota_beach.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/tangalle.jpg" class="card-img-top" alt="Tangalle Beach">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Tangalle Beach</h6>
                    <a href="travel/tangalle_beach.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
    </div>
    
    <h2 class="section-title">Waterfall Views</h2>
    <div class="row g-3">
    <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/bambarakanda.jpg" class="card-img-top" alt="Bambarakanda Falls">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Bambarakanda Falls</h6>
                    <a href="travel/bambarakanda_falls.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/diyaluma_falls.jpg" class="card-img-top" alt="Diyaluma Falls">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Diyaluma Falls</h6>
                    <a href="travel/diyaluma_falls.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card">
                <img src="travel/images/ramboda_falls.jpg" class="card-img-top" alt="Ramboda Falls">
                <div class="card-body text-center">
                    <h6 class="fw-bold">Ramboda Falls</h6>
                    <a href="travel/ramboda_falls.php" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>