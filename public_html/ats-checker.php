<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ATS Resume Score Checker | EgoTECH</title>
  <meta name="description" content="Check your resume for ATS compatibility. Get a score based on keyword match and improve your chances of getting hired." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    #scoreResult {
      font-size: 1.25rem;
      font-weight: bold;
    }
    .highlight {
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
<div class="container mt-5 mb-5">
  <h1 class="text-center fw-bold mb-4">📊 ATS Resume Score Checker</h1>
  <p class="text-center">Paste your resume and job description to check keyword match and compatibility with Applicant Tracking Systems (ATS).</p>

  <!-- Form -->
  <form onsubmit="checkATS(event)">
    <div class="mb-3">
      <label for="jobDesc" class="form-label">Job Title & Description</label>
      <textarea id="jobDesc" class="form-control" rows="5" placeholder="Paste job description here..." required></textarea>
    </div>
    <div class="mb-3">
      <label for="resumeText" class="form-label">Your Resume Text</label>
      <textarea id="resumeText" class="form-control" rows="8" placeholder="Paste your resume text here..." required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Check Score</button>
  </form>

  <!-- Result -->
  <div class="mt-4" id="atsResult" style="display: none;">
    <h2>🧾 ATS Score Result</h2>
    <p id="scoreResult"></p>
    <p><strong>Missing Keywords:</strong> <span id="missingKeywords" class="highlight"></span></p>
  </div>

  <!-- AdSense -->
  <div class="text-center my-4">
    <h3>🔗 Sponsored</h3>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121" crossorigin="anonymous"></script>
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
</div>

<footer class="text-center mt-5 mb-3 text-muted small">
  <p>© 2024 EgoTECH — Resume Tools for Developers</p>
</footer>

<script>
function checkATS(e) {
  e.preventDefault();

  const jobText = document.getElementById('jobDesc').value.toLowerCase();
  const resumeText = document.getElementById('resumeText').value.toLowerCase();

  const jobWords = jobText.match(/\b\w+\b/g) || [];
  const resumeWords = resumeText.match(/\b\w+\b/g) || [];
  const jobKeywords = [...new Set(jobWords.filter(word => word.length > 3))]; // remove short/common words

  let matched = 0;
  let missing = [];

  jobKeywords.forEach(word => {
    if (resumeWords.includes(word)) {
      matched++;
    } else {
      missing.push(word);
    }
  });

  const score = Math.round((matched / jobKeywords.length) * 100);

  document.getElementById('atsResult').style.display = 'block';
  document.getElementById('scoreResult').innerText = `✅ Match Score: ${score}%`;
  document.getElementById('missingKeywords').innerText = missing.slice(0, 10).join(', ');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
