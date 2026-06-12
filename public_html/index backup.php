<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EgoTECH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    .video-placeholder {
      background-color: #0d1b2a;
      width: 100%;
      height: 250px;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 10px;
    }
    .video-placeholder i {
      font-size: 3rem;
      color: white;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">EgoTECH</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav me-3">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="jobs.php">Jobs</a></li>
          <li class="nav-item"><a class="nav-link" href="projects.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        </ul>
        <a href="#" class="btn btn-outline-dark">Login</a>
      </div>
    </div>
  </nav>

  <!-- Welcome Section -->
  <div class="container mt-5">
    <div class="row align-items-center mb-5">
      <div class="col-md-6 mb-3">
        <div class="video-placeholder">
          <i class="bi bi-play-fill"></i>
        </div>
      </div>
      <div class="col-md-6">
        <h2 class="fw-bold">Welcome to EgoTECH</h2>
        <p class="mb-4">We are a global IT solutions provider helping businesses, students, and job seekers succeed in a digital world. From basic tools to advanced systems, EgoTECH is your tech partner.</p>
        <a href="#" class="btn btn-primary">Discover More</a>
      </div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
  <!-- This Week Article -->
  <div class="col d-flex">
    <div class="card shadow-sm w-100 d-flex flex-column">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold">This Week's Article</h5>
        <img src="images/python-basics.png" alt="Python Basics" class="img-fluid rounded mb-3" width="100%">
        <p class="card-text flex-grow-1">Master the basics of Python programming with our hands-on beginner-friendly article covering loops, variables, and logic.</p>
        <div class="d-flex gap-2 mt-auto">
          <a href="#" class="btn btn-warning">Read Now</a>
          <a href="#" class="btn btn-danger">Archives</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Egotech Certification -->
  <div class="col d-flex">
    <div class="card shadow-sm w-100 d-flex flex-column">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold">Egotech Certification</h5>
        <img src="images/cetification.png" alt="Basics" class="img-fluid rounded mb-3" width="100%">
        <p class="card-text flex-grow-1">Stand out in the tech world. Earn verified certificates from EgoTECH in web development, app development, and data analysis.</p>
        <a href="#" class="btn btn-success mt-auto align-self-start">Start Certification</a>
      </div>
    </div>
  </div>

  <!-- Sponsored / AdSense -->
  <div class="col d-flex">
    <div class="card shadow-sm w-100 d-flex flex-column justify-content-center text-center">
      <div class="card-body">
        <h5 class="card-title fw-bold mb-3">Sponsored</h5>
        <!-- AdSense Placeholder -->
        <ins class="adsbygoogle"
             style="display:inline-block;width:300px;height:250px"
             data-ad-client="ca-pub-xxxxxxxxxxxxxxxx"
             data-ad-slot="1234567890"></ins>
        <script>
          (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        <small class="text-muted mt-2 d-block">Advertisement supports our platform.</small>
      </div>
    </div>
  </div>
</div>

<footer class="text-center mt-5 mb-3 small text-muted">
  <p class="mb-1">© 2024 EgoTECH. All rights reserved.</p>
  <a href="#" class="text-decoration-none me-3">Privacy Policy</a>
  <a href="#" class="text-decoration-none me-3">Terms</a>
  <a href="#" class="text-decoration-none">Contact</a>
</footer>


  <!-- Scripts -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
