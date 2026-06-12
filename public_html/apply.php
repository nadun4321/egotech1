<?php
// apply.php — EgoTECH World
// Simple, fast-loading landing page with AdSense placements and a Jobs button.
// Replace placeholders: YOUR_PUB_ID and YOUR_SLOT_ID_* with your real AdSense values.
?><!DOCTYPE html><html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Apply — EgoTECH World</title>
  <meta name="description" content="Apply for opportunities with EgoTECH World. Discover jobs, internships, and collaborations." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">  <!-- Google AdSense (replace YOUR_PUB_ID) -->  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-YOUR_PUB_ID" crossorigin="anonymous"></script>  <style>
    :root { --bg: #0b1220; --card: #101a2e; --text: #e6eefc; --muted: #9bb1d1; --acc: #4cc9f0; }
    body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji"; background: var(--bg); color: var(--text); }
    .navbar { background: rgba(16, 26, 46, .8); backdrop-filter: blur(8px); }
    .brand { font-weight: 700; letter-spacing: .2px; }
    .hero { background: linear-gradient(135deg, rgba(76,201,240,.15), rgba(99,102,241,.08)); border: 1px solid rgba(255,255,255,.06); }
    .card { background: var(--card); border: 1px solid rgba(255,255,255,.06); }
    .btn-ego { background: var(--acc); border: none; color: #001018; font-weight: 700; }
    .btn-ego:hover { filter: brightness(0.92); }
    .ads-label { font-size: .8rem; color: var(--muted); }
    .ad-wrap { background: rgba(255,255,255,.02); border: 1px dashed rgba(255,255,255,.08); border-radius: .75rem; padding: .5rem; }
    footer { color: var(--muted); }
  </style></head>
<body>
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand text-white brand" href="/">EgoTECH</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-white-50" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white-50" href="/sinhala/">සිංහල</a></li>
          <li class="nav-item"><a class="nav-link text-white-50" href="/courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link text-white-50" href="/contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>  <header class="py-5">
    <div class="container">
      <div class="p-4 p-md-5 rounded-4 hero">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-3">Apply to Work with EgoTECH World</h1>
            <p class="lead mb-4 text-white-50">Freelance, part-time, and remote-friendly roles for developers, designers, and content creators. Start here — it takes less than a minute.</p>
            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-ego btn-lg px-4" href="/jobs.php">Check Jobs</a>
              <a class="btn btn-outline-light btn-lg px-4" href="/contact.php">Ask a Question</a>
            </div>
          </div>
          <div class="col-lg-4">
            <!-- Top responsive ad -->
            <div class="ad-wrap">
              <div class="ads-label">Advertisement</div>
              <ins class="adsbygoogle"
                   style="display:block"
                   data-ad-client="ca-pub-YOUR_PUB_ID"
                   data-ad-slot="YOUR_SLOT_ID_TOP"
                   data-ad-format="auto"
                   data-full-width-responsive="true"></ins>
            </div>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>
        </div>
      </div>
    </div>
  </header>  <main class="pb-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="card p-4 p-md-5 rounded-4">
            <h2 class="h3 fw-bold mb-3">Quick Intro</h2>
            <p class="text-white-50">We occasionally open short-term projects and ongoing roles. If you’re into PHP/Laravel, Django, Java/JavaFX, or frontend frameworks, we’d love to hear from you. Keep an eye on the Jobs page and submit interest via Contact.</p><!-- In-article ad (fluid) -->
        <div class="my-4 ad-wrap">
          <div class="ads-label">Advertisement</div>
          <ins class="adsbygoogle"
               style="display:block; text-align:center;"
               data-ad-layout="in-article"
               data-ad-format="fluid"
               data-ad-client="ca-pub-YOUR_PUB_ID"
               data-ad-slot="YOUR_SLOT_ID_INARTICLE"></ins>
        </div>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

        <h3 class="h4 fw-semibold mt-4">Why Apply?</h3>
        <ul class="text-white-50">
          <li>Remote-friendly projects (Sri Lanka time, flexible hours)</li>
          <li>Real-world apps: POS, e‑learning, content tools, and more</li>
          <li>Opportunity to publish tutorials on EgoTECH World</li>
        </ul>

        <div class="mt-4">
          <a class="btn btn-ego btn-lg" href="/jobs.php">Check Jobs</a>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card p-3 rounded-4">
        <h2 class="h6 text-uppercase text-white-50 mb-2">Sponsored</h2>
        <!-- Sidebar rectangle ad -->
        <div class="ad-wrap">
          <div class="ads-label">Advertisement</div>
          <ins class="adsbygoogle"
               style="display:block"
               data-ad-client="ca-pub-YOUR_PUB_ID"
               data-ad-slot="YOUR_SLOT_ID_SIDEBAR"
               data-ad-format="auto"
               data-full-width-responsive="true"></ins>
        </div>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
      </div>

      <div class="card p-3 rounded-4 mt-4">
        <h2 class="h6 text-uppercase text-white-50 mb-2">Tips</h2>
        <ul class="mb-0 text-white-50 small">
          <li>Keep your LinkedIn updated (Projects & Skills).</li>
          <li>Add GitHub links to recent work.</li>
          <li>Describe impact, not just tasks.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

  </main>  <footer class="py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
      <div class="small">© <?php echo date('Y'); ?> EgoTECH World. All rights reserved.</div>
      <div class="small">Ad policy: Ads are labeled and never obscure content.</div>
    </div>
  </footer>  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script></body>
</html>