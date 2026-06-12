<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resume Builder for Developers | EgoTECH</title>
  <meta name="description" content="Use our free resume builder to create a professional IT resume. Enter your details and see a live preview instantly." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script
      async
      src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121"
      crossorigin="anonymous"
    ></script>
  <style>
    #resumePreview {
      white-space: pre-wrap;
      background: #f9f9f9;
      padding: 1rem;
      border: 1px solid #ddd;
      border-radius: 8px;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
      <div class="container">
        <a class="navbar-brand fw-bold" href="https://www.egotechworld.com/index.php" title="Go to EgoTECH homepage">EgoTECH</a>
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
<div class="container mt-4 mb-5">
  <h1 class="text-center fw-bold mb-4">📝 Free Resume Builder for Developers</h1>

  <!-- Form -->
  <form id="resumeForm" class="row g-3">
    <div class="col-md-6">
      <label for="fullName" class="form-label">Full Name</label>
      <input type="text" id="fullName" class="form-control" required />
    </div>
    <div class="col-md-6">
      <label for="email" class="form-label">Email</label>
      <input type="email" id="email" class="form-control" required />
    </div>
    <div class="col-12">
      <label for="summary" class="form-label">Professional Summary</label>
      <textarea id="summary" class="form-control" rows="3"></textarea>
    </div>
    <div class="col-12">
      <label for="skills" class="form-label">Skills (comma separated)</label>
      <input type="text" id="skills" class="form-control" />
    </div>
    <div class="col-12">
      <label for="experience" class="form-label">Experience</label>
      <textarea id="experience" class="form-control" rows="3"></textarea>
    </div>
    <div class="col-12">
      <label for="education" class="form-label">Education</label>
      <textarea id="education" class="form-control" rows="2"></textarea>
    </div>
    <div class="col-12">
      <button type="button" class="btn btn-primary" onclick="generateResume()">Generate Resume</button>
    </div>
  </form>

  <!-- Ad Block -->
  <div class="text-center my-4">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121"
      crossorigin="anonymous"></script>
    <ins class="adsbygoogle"
      style="display:block"
      data-ad-client="ca-pub-3416474107962121"
      data-ad-slot="7984072813"
      data-ad-format="auto"
      data-full-width-responsive="true"></ins>
    <script>
      (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
  </div>

  <!-- Resume Preview -->
  <div class="mt-4">
    <h2 class="fw-bold">🧾 Resume Preview</h2>
    <div id="resumePreview" class="mt-3"></div>
    <button onclick="copyResume()" class="btn btn-outline-secondary mt-3 me-2">📋 Copy to Clipboard</button>
    <button onclick="print()" class="btn btn-success mt-3">⬇️ Save as PDF</button>
  </div>
</div>

<!-- Footer -->
<footer class="text-center mt-5 mb-3 text-muted small">
  <p>© 2024 EgoTECH — Free resume tools for developers.</p>
</footer>

<script>
function generateResume() {
  const name = document.getElementById('fullName').value;
  const email = document.getElementById('email').value;
  const summary = document.getElementById('summary').value;
  const skills = document.getElementById('skills').value;
  const experience = document.getElementById('experience').value;
  const education = document.getElementById('education').value;

  const resumeText = `Name: ${name}
Email: ${email}

Professional Summary:
${summary}

Skills:
${skills}

Experience:
${experience}

Education:
${education}`;

  document.getElementById('resumePreview').innerText = resumeText;
}

function copyResume() {
  const text = document.getElementById('resumePreview').innerText;
  navigator.clipboard.writeText(text).then(() => {
    alert("Resume copied to clipboard!");
  });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
