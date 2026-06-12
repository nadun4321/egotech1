<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EgoTECH</title>

  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121" crossorigin="anonymous"></script>

  <meta name="description" content="Unlock the power of Python and Django to build a robust and user-friendly BMI Tracker application. Learn to track, visualize, and manage Body Mass Index records efficiently. Download free, open-source code from EgoTECH, perfect for students, developers, and those seeking IT jobs." />
  <meta name="keywords" content="BMI tracker, Django project, Python web app, free code, EgoTECH, IT jobs, tech tools, web development, backend development, health application, open-source project, learn Django, Python for health, data visualization, user authentication" />
  <meta name="author" content="EgoTECH" />
  <meta property="og:title" content="software development" />
  <meta property="og:description" content="software development, A comprehensive, free project designed to teach you how to build a powerful BMI tracker using Django and Python. Ideal for aspiring developers, students, and anyone looking to enhance their web development skills with a practical, real-world application." />
  <meta property="og:image" content="https://www.egotechworld.com/images/card1.jpg" />
  <meta property="og:url" content="https://www.egotechworld.com" />
  <meta name="twitter:card" content="summary_large_image" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" title="Go to EgoTECH homepage">EgoTECH</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav me-3">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="../jobs.php">Jobs</a></li>
        <li class="nav-item"><a class="nav-link" href="../services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="../projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="../courses.php">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="../about.php">About</a></li>
      </ul>
      <a href="login.php" class="btn btn-outline-dark">Login</a>
    </div>
  </div>
</nav>

<?php

// Database connection
$servername = "localhost";
$username = "egotechw_user";
$password = "F132Randiwela#";
$dbname = "egotechw_jobs";

// Check if a Job ID is provided in the URL
if (isset($_GET['id'])) {
    $jobId = intval($_GET['id']);

    // Database connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch selected job details
    $sql = "SELECT * FROM jobs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $result = $stmt->get_result();
    $jobDetails = $result->fetch_assoc();
    $stmt->close();

    // Fetch 3 other jobs (exclude current job)
    $sqlRelated = "SELECT id, job_Name, company, skills, job_type, link
                   FROM jobs
                   WHERE id != ?
                   ORDER BY id DESC
                   LIMIT 3";
    $stmtRelated = $conn->prepare($sqlRelated);
    $stmtRelated->bind_param("i", $jobId);
    $stmtRelated->execute();
    $relatedJobs = $stmtRelated->get_result();
    $stmtRelated->close();

    $conn->close();

    if (!$jobDetails) {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<main id="main-section" class="py-5">
    <div class="container">

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3 text-muted" style="font-size: 0.8rem;">Advertisement</h5>
                        <ins class="adsbygoogle"
                             style="display:block"
                             data-ad-client="ca-pub-3416474107962121"
                             data-ad-slot="9600406816"
                             data-ad-format="auto"
                             data-full-width-responsive="true"></ins>
                        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3 text-muted" style="font-size: 0.8rem;">Sponsored</h5>
                        <ins class="adsbygoogle"
                             style="display:block"
                             data-ad-client="ca-pub-3416474107962121"
                             data-ad-slot="9600406816"
                             data-ad-format="auto"
                             data-full-width-responsive="true"></ins>
                        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
                    </div>
                </div>
            </div>
        </div>
<?php include 'includes/waiting_timer.php'; ?>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Job Details</h5>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title fw-bold"><?= htmlspecialchars($jobDetails['job_Name']); ?></h4>
                        <p><strong>Company:</strong> <?= htmlspecialchars($jobDetails['company']); ?></p>
                        <p><strong>Skills:</strong> <?= htmlspecialchars($jobDetails['skills']); ?></p>
                        <p><strong>Job Type:</strong> <?= htmlspecialchars($jobDetails['job_type']); ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($jobDetails['link']); ?></p>
                        <p><strong>Contact:</strong> <?= htmlspecialchars($jobDetails['contact_number']); ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($jobDetails['email']); ?></p>
                        <p><strong>Posted Date:</strong> <?= htmlspecialchars($jobDetails['posted_date']); ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h3 class="card-title text-center mb-4"> Apply for: <?= htmlspecialchars($jobDetails['job_Name']); ?> </h3>
                    <h5> Anyone in the world can see your profile after submit <a href="readmore.php"> Read More</a></h5>
                   <form id="applicationForm" method="post" action="submitapplication.php" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="name" class="form-label">
            Your Name 
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobsguide/">Job Guide </a>
                <a href="https://egotechworld.com/articles/">Resume Tips </a>
                <a href="https://egotechworld.com/courses/aicourse/">AI Help</a>
            </span>
        </label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">
            Email Address 
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobsguide/article5.html">Interview Prep</a> | 
                <a href="https://egotechworld.com/">Email Etiquette</a>
                <a href="https://egotechworld.com/courses/money/">Money Tricks</a>
            </span>
        </label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label class="form-label">
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobsguide/article6.html">Remote Jobs</a> | 
                <a href="https://egotechworld.com/about.php">Global Jobs</a>
            </span>
        </label>
        <?php include 'select_country.php'; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobsguide/article7.html">Top-up Tips</a> | 
                <a href="https://egotechworld.com/courses.php">IT Courses</a>
            </span>
        </label>
        <?php include 'joboptions.php'; ?>
    </div>

    <div class="mb-3">
        <label for="resume" class="form-label">
            Upload Resume (PDF, DOC) 
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobsguide/article8.html">Software Career</a> | 
                <a href="https://egotechworld.com/aitools/cv.html">CV Builder</a>
            </span>
        </label>
        <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
    </div>

    <div class="mb-3">
        <label class="form-label">
            Helpful Links 
            <span class="ms-2 small">
                <a href="https://egotechworld.com/jobs.php">Jobs</a> | 
                <a href="https://egotechworld.com/aitools/job_finder/">AI Finder</a> | 
                <a href="https://egotechworld.com/">Career Growth</a> | 
                <a href="https://egotechworld.com/projects.php">Resources</a>
            </span>
        </label>
    </div>

    <input type="hidden" name="job_id" value="<?= htmlspecialchars($jobId); ?>">
    <button id="submitBtn" type="submit" class="btn btn-primary w-100" disabled>Submit Application</button>
</form>
<script>
  setTimeout(function(){
    let btn = document.getElementById("submitBtn");
    btn.disabled = false;
    btn.textContent = "Submit Application";
  }, 60000); // 20 seconds
</script>

                </div>
            </div>
        </div>
<?php include 'includes/ads.php'; include 'includes/egotech.php'; include 'includes/findingjob.php'; ?>
        <div class="mt-5">
            <h4 class="fw-bold mb-4">Other Jobs You May Like</h4>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php while ($row = $relatedJobs->fetch_assoc()): ?>
                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-primary"><?= htmlspecialchars($row['job_Name']); ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($row['company']); ?></h6>
                                <p class="card-text">
                                    <strong>Skills:</strong> <?= htmlspecialchars($row['skills']); ?><br>
                                    <strong>Job Type:</strong> <?= htmlspecialchars($row['job_type']); ?><br>
                                    <strong>Location:</strong> <?= htmlspecialchars($row['link']); ?>
                                </p>
                                <a href="jobapplied.php?id=<?= urlencode($row['id']); ?>&job_name=<?= urlencode($row['job_Name']); ?>" class="btn btn-primary mt-auto">Apply Now</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php include 'includes/ads.php'; ?>
    </div>
</main>

<div class="modal fade" id="adPopupModal" tabindex="-1" aria-labelledby="adPopupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="adPopupModalLabel">Confirm Submission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <p class="text-muted mb-2">Please read Egotech Rules & Re</p>
        <div class="d-flex justify-content-center">
             <ins class="adsbygoogle"
                 style="display:block; width:300px; height:250px;"
                 data-ad-client="ca-pub-3416474107962121"
                 data-ad-slot="9600406816"></ins>
             <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="proceedToSubmit">Proceed & Submit</button>
      </div>
    </div>
  </div>
</div>
<?php 
include "includes/extradetails.php";
include "includes/gamepop.php";
include 'includes/footer.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const applicationForm = document.getElementById('applicationForm');
    const proceedButton = document.getElementById('proceedToSubmit');
    const adModalEl = document.getElementById('adPopupModal');
    const adModal = new bootstrap.Modal(adModalEl);

    // 1. Listen for the form submission attempt
    applicationForm.addEventListener('submit', function (e) {
        // Prevent the form from submitting immediately
        e.preventDefault();
        
        // Show the confirmation/ad modal instead
        adModal.show();
    });

    // 2. Listen for the "Proceed" button click inside the modal
    proceedButton.addEventListener('click', function () {
        // Hide the modal
        adModal.hide();
        
        // Now, submit the form programmatically
        applicationForm.submit();
    });
});
</script>
</body>
</html>
