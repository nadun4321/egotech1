<!-- Loading Progress Bar -->
<div id="loadingContainer" class="container mt-4">
  <div class="card p-3 text-center">
    <h5 class="mb-3">⏳ Creating your test...</h5>
    <div class="progress" style="height: 35px;">
      <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success"
           role="progressbar" style="width: 0%">0%</div>
    </div>
    <p class="mt-3 text-muted">Please wait while we prepare your test environment.</p>
  </div>
</div>

<!-- Hidden Test Section -->
<div id="testContainer" class="container mt-5" style="display:none;">
  <div class="card p-4 text-center shadow">
    <h3 class="mb-3 text-success">✅ Your Test is Ready!</h3>
    <hr>
    <p>Submit a Software System which can sell. We will evaluate and put in our projects with your credits.</p>
    <div class="container">
  <div class="row text-center">
    <div class="col-md-4">
      <a href="https://egotechworld.com/courses.php" class="btn btn-primary w-100 my-2">Free Courses</a>
    </div>
    <div class="col-md-4">
      <a href="https://egotechworld.com/online%20course/index.php" class="btn btn-success w-100 my-2">Software Engineering</a>
    </div>
    <div class="col-md-4">
      <a href="https://egotechworld.com/courses.php" class="btn btn-warning w-100 my-2">Internet Money Course</a>
    </div>
  </div>
</div>


  </div>
</div>

<script>
  // Progress bar animation over 60 seconds
  let progress = 0;
  const bar = document.getElementById("progressBar");
  const loadingContainer = document.getElementById("loadingContainer");
  const testContainer = document.getElementById("testContainer");

  const duration = 10000; // 1 minute (change to 5000 for quick test)
  const interval = 1000; // update every second
  const step = 100 / (duration / interval);

  const timer = setInterval(() => {
    progress += step;
    if (progress >= 100) {
      progress = 100;
      clearInterval(timer);

      // Hide loading, show test
      loadingContainer.style.display = "none";
      testContainer.style.display = "block";
      testContainer.scrollIntoView({ behavior: "smooth" });
    }
    bar.style.width = progress + "%";
    bar.textContent = Math.floor(progress) + "%";
  }, interval);
</script>
