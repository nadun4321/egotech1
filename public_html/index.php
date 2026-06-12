<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EgoTECH</title>

  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121" crossorigin="anonymous"></script>
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-T5KM1XGTZM"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-T5KM1XGTZM');
  </script>

  <!-- Meta SEO -->
  <meta name="description" content="Unlock the power of Python and Django to build a robust and user-friendly BMI Tracker application. Learn to track, visualize, and manage Body Mass Index records efficiently. Download free, open-source code from EgoTECH, perfect for students, developers, and those seeking IT jobs." />
  <meta name="keywords" content="BMI tracker, Django project, Python web app, free code, EgoTECH, IT jobs, tech tools, web development, backend development, health application, open-source project, learn Django, Python for health, data visualization, user authentication" />
  <meta name="author" content="EgoTECH" />
  <meta property="og:title" content="EgoTECH Software Development" />
  <meta property="og:description" content="A free Django BMI Tracker project. Learn Python, backend skills, and practical web app development with EgoTECH resources." />
  <meta property="og:image" content="https://www.egotechworld.com/images/card1.jpg" />
  <meta property="og:url" content="https://www.egotechworld.com" />
  <meta name="twitter:card" content="summary_large_image" />

  <!-- Bootstrap CSS -->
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
    .card {
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .btn:hover {
      transform: scale(1.05);
      transition: 0.2s ease;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" title="Go to EgoTECH homepage">EgoTECH</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav me-3">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="jobs.php">Jobs</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
      </ul>
      <a href="login.php" class="btn btn-outline-dark">Login</a>
    </div>
  </div>
</nav>

<main>
  <!-- Hero Section -->
  <section class="container mt-5">
    <div class="row align-items-center mb-5">
      <div class="col-md-6 mb-3">
        <div class="ratio ratio-16x9">
          <iframe width="560" height="315" src="https://www.youtube.com/embed/jVqA7evM7BM?si=_UPca7rltpm_kmMT" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
      </div>
      <div class="col-md-6">
        <h1 class="fw-bold">Welcome to EgoTECH</h1>
        <p class="text-justify">Build and explore software and web applications using modern technologies. Perfect for students, developers, and job seekers to sharpen backend development skills. Drive to Win.</p>
        <a href="services.php" class="btn btn-primary me-2">Explore More Tools</a>
        <a href="earn.php" class="btn btn-success">Earn Form</a>
      </div>
    </div>
  </section>

  <!-- Cards Section -->
  <section class="container">
    <div class="row row-cols-1 row-cols-md-3 g-4">

      <div class="col d-flex">
        <article class="card shadow-sm w-100 d-flex flex-column">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title fw-bold">This Week's Article</h2>
            <img src="images/python-basics.png" alt="Python basics article cover" class="img-fluid rounded mb-3" />
            <p class="card-text flex-grow-1">Master Python basics with our hands-on article. Learn loops, variables, conditionals, and more with simple explanations.</p>
            <a href="articles.php" class="btn btn-warning mt-auto">Read Now</a>
          </div>
        </article>
      </div>

      <div class="col d-flex">
        <article class="card shadow-sm w-100 d-flex flex-column">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title fw-bold">Egotech Certification</h2>
            <img src="images/ceticifation.png" alt="Egotech Certification Program" class="img-fluid rounded mb-3" />

            <p class="card-text flex-grow-1">Earn verified certificates in web and app development, or data analytics. Boost your career with recognized proof of skill.</p>
            <a href="courses.php" class="btn btn-success mt-auto">Get Certified</a>
          </div>
        </article>
      </div>

      <div class="col d-flex">
        <article class="card shadow-sm w-100 d-flex flex-column">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title fw-bold">Free Egotech AI Tools</h2>
            <img src="images/ai.png" alt="Egotech AI Tools" class="img-fluid rounded mb-3" />
            <p class="card-text flex-grow-1">Use AI tools developed with Google Gemini API. These will help you in coding, resumes, and finding jobs.</p>
            <a href="aitools/" class="btn btn-danger mt-auto">Use AI Tools</a>
          </div>
        </article>
      </div>

    </div>
  </section>

  <!-- Why Choose Section -->
  <section class="container mt-5 mb-5 px-3">
    <div class="row">
      <div class="col-12">
        <h2 class="fw-bold text-center mb-4">Why Choose EgoTECH for Your Developer Journey?</h2>
        <p>At <strong>EgoTECH</strong>, we provide a robust platform for aspiring developers to build secure, scalable, and impressive web applications. We focus on practical skills that are in high demand in the tech industry. Here's what you can gain from our resources:</p>
        <ul>
          <li><strong>Hands-On Project Experience:</strong> Build your portfolio with diverse projects, from simple scripts to complex web applications.</li>
          <li><strong>Master Modern Technologies:</strong> Learn frameworks like Python, Django, and more through tutorials and guides.</li>
          <li><strong>Career-Focused Learning:</strong> Get skills needed for technical interviews and job readiness.</li>
          <li><strong>Innovative AI Tools:</strong> Use our free AI-powered tools to assist with coding, resume building, and job search.</li>
        </ul>
        <p>Our projects teach the <strong>full development lifecycle</strong>, from concept to deployment. Gain hands-on experience that will make you stand out in your <strong>IT career</strong>.</p>
      </div>
    </div>
  </section>

  <!-- Career Section -->
  <section class="container mt-5 mb-5 px-3">
    <div class="row">
      <div class="col-12">
        <h2 class="fw-bold text-center mb-4">Advance Your Career with Practical Skills</h2>
        <p>In today's competitive tech market, a strong portfolio and practical skills are essential. EgoTECH bridges the gap between academic knowledge and real-world application.</p>
        <ul>
          <li><strong>Build a Job-Ready Portfolio:</strong> Showcase completed projects to employers.</li>
          <li><strong>Prepare for Technical Interviews:</strong> Practice with challenges and architectures used in real jobs.</li>
          <li><strong>Connect with a Community:</strong> Join a network of learners to share insights and stay motivated.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Free Resources Section -->
  <section class="container mt-5 mb-5 px-3">
    <div class="row">
      <div class="col-12">
        <h2 class="fw-bold text-center mb-4">Explore Our Free Resources & Start Building Today!</h2>
        <p>Kickstart your web development journey with <strong>free source code</strong> and tutorials from EgoTECH. Our resources are perfect for:</p>
        <ul>
          <li>Learning <strong>development fundamentals</strong> with hands-on examples.</li>
          <li>Understanding <strong>software architecture</strong> and best practices.</li>
          <li>Implementing efficient <strong>database interactions</strong> and backend logic.</li>
          <li>Building strong <strong>portfolio pieces</strong> to impress employers.</li>
        </ul>
        <p>Whether you're preparing for <strong>interviews</strong>, creating a <strong>personal project</strong>, or learning new skills, EgoTECH gives you a solid foundation.</p>
        <div class="text-center mt-4">
          <a href="projects.php" class="btn btn-lg btn-info text-white">Explore Free Projects Now!</a>
        </div>
      </div>
    </div>
  </section>
  <?php include "includes/extradetails.php"; ?>
</main>

<!-- Footer -->
<footer class="text-center mt-5 mb-3 small text-muted">
  <p class="mb-1">© 2024 EgoTECH. All rights reserved.</p>
  <a href="privacy.php" class="text-decoration-none me-3">Privacy Policy</a>
  <a href="terms.php" class="text-decoration-none me-3">Terms of Service</a>
  <a href="contact.php" class="text-decoration-none">Contact Us</a>
</footer>
<?php include "includes/gamepop.php"; ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
