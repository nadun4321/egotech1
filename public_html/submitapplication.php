<?php
// Database connection
include 'includes/db.php';
include 'includes/head.php'; // Includes Bootstrap

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<div class='container mt-5 text-center alert alert-danger'>Database connection failed: " . htmlspecialchars($e->getMessage()) . "</div>";
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $country = htmlspecialchars($_POST['country']); // Country field before IT skills
    $it_skills = htmlspecialchars($_POST['it_skills']);
    $jobId = (int)$_POST['job_id'];

    $resumeDir = 'uploads/';
    $resumeFile = $resumeDir . basename($_FILES['resume']['name']);
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    // Validate resume upload
    if (!in_array($_FILES['resume']['type'], $allowedTypes)) {
        echo "<div class='container mt-5 text-center alert alert-warning'>Invalid file type. Only PDF and DOC files are allowed.</div>";
        exit();
    }

    // Ensure the uploads directory exists
    if (!is_dir($resumeDir)) {
        if (!mkdir($resumeDir, 0755, true)) {
            echo "<div class='container mt-5 text-center alert alert-danger'>Failed to create directory for uploads.</div>";
            exit();
        }
    }

    // Move uploaded file
    if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resumeFile)) {
        echo "<div class='container mt-5 text-center alert alert-danger'>Failed to upload resume.</div>";
        exit();
    }

    // Check if email already exists
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM job_applications WHERE email = :email AND job_id = :job_id");
    $checkStmt->bindParam(':email', $email);
    $checkStmt->bindParam(':job_id', $jobId);
    $checkStmt->execute();
    $emailExists = $checkStmt->fetchColumn();

    if ($emailExists > 0) {
        echo "<div class='container mt-5 text-center alert alert-warning'>You have already submitted an application for this job using this email address.</div>";
        exit();
    }

    // Insert application into the database
    $stmt = $pdo->prepare("INSERT INTO job_applications (name, email, country, it_skills, resume, job_id) VALUES (:name, :email, :country, :it_skills, :resume, :job_id)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':country', $country); // Bind country value
    $stmt->bindParam(':it_skills', $it_skills);
    $stmt->bindParam(':resume', $resumeFile);
    $stmt->bindParam(':job_id', $jobId);

    if ($stmt->execute()) {
        // Success message
        echo "<div class='container mt-5 text-center'>";
        echo "<div class='alert alert-success'>";
        echo "<p>Application submitted successfully!</p>";
        echo "</div>";
        echo "</div>";
    } else {
        // Failure message
        echo "<div class='container mt-5 text-center alert alert-danger'>Failed to submit application. Please try again later.</div>";
    }
} else {
    // Invalid request method
    echo "<div class='container mt-5 text-center alert alert-warning'>Invalid request method.</div>";
}

// Function to sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input));
}
?>
<div class='container mt-5 text-center alert'>
    <?php include "includes/ads.php"; ?>
<div class='card'>
    <h1>Tests before Interview Call</h1>
    <?php include "includes/prograss.php"; ?>
    
<?php include "includes/ads.php"; ?>
</div></div>


<!-- Footer -->
<footer class="text-center text-lg-start bg-dark text-light mt-5">
  <!-- Section: Social media -->
  <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
    <!-- Left -->
    <div class="me-5 d-none d-lg-block">
      <span>Get connected with us on social networks:</span>
    </div>
    <!-- Left -->

    <!-- Right -->
    <div>
      <a href="https://web.facebook.com/people/Egotech-Class/61553833174705/" class="me-4 text-reset">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-twitter"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-google"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-linkedin"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-github"></i>
      </a>
    </div>
    <!-- Right -->
  </section>
  <!-- Section: Social media -->

  <!-- Section: Links  -->
  <section class="">
    <div class="container text-center text-md-start mt-5">
      <!-- Grid row -->
      <div class="row mt-3">
        <!-- Grid column -->
        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
          <!-- Content -->
          <h6 class="mb-4"><b>EgoTECH</b></h6>
          <p class="text-justify">
            EgoTECH is a total IT solution provider. We do various Information Systems and related classes. Request your requirement. 
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Products
          </h6>
          <p>
            <a href="#!" class="text-reset">Angular</a>
          </p>
          <p>
            <a href="#!" class="text-reset">React</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Vue</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Laravel</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Useful links
          </h6>
          <p>
            <a href="privacy.php" class="text-reset">Privacy</a>
          </p>
          <p>
            <a href="returns.php" class="text-reset">Return Policy</a>
          </p>
          <p>
            <a href="terms.php" class="text-reset">Terms</a>
          </p>
          <p>
            <a href="cookies-policy.php" class="text-reset">cookies-policy</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
          <p><i class="fas fa-home me-3"></i> Randiwela, Mawanella, Sri Lanka</p>
          <p>
            <i class="fas fa-envelope me-3"></i>
            info@egotechworld.com
          </p>
          <p><i class="fas fa-phone me-3"></i> + 94 778543475</p>
          <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
        </div>
        <!-- Grid column -->
      </div>
      <!-- Grid row -->
    </div>
  </section>
  <!-- Section: Links  -->

  <!-- Copyright -->
  <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2024 Copyright
    <a class="text-reset fw-bold" href="https:egotechclass.com"> egotechworld.com</a>
  </div>
  <!-- Copyright -->
</footer>
<!-- Footer -->

    
    
    
    
    

    <!-- Date Script-->
    <script>
      function updateDate() {
        const dateElement = document.getElementById("dateDisplay");
        const currentDate = new Date();
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = "Today- " + currentDate.toLocaleDateString(undefined, options);
      }
    
      // Call the updateDate function to display the date when the page loads
      updateDate();
    
      // Update the date every second (1000 milliseconds)
      setInterval(updateDate, 1000);
    </script>
    
    <!-- Include Bootstrap JS (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
