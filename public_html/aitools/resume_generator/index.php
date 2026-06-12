<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Free Online Resume Generator & CV Builder | Egotechworld AI Tool</title>

    <meta name="description" content="Create a professional resume or CV for free in minutes! Use our AI-powered online generator to easily build, preview, and download your perfect job application document. Fast and easy." />

    <meta name="keywords" content="resume generator, online CV builder, free resume, professional resume template, create a resume, job application, Egotechworld AI Tool" />

    <link rel="canonical" href="https://www.egotechworld.com/aitools/resume_generator/index.php" />

    <meta property="og:title" content="Free Online Resume Generator & CV Builder | Egotechworld" />
    <meta property="og:description" content="Create a professional resume or CV for free in minutes! Use our AI-powered online generator to easily build, preview, and download your perfect job application document." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://www.egotechworld.com/aitools/resume_generator/index.php" />
    <meta property="og:site_name" content="Egotechworld" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@Egotechworld" /> <meta name="twitter:creator" content="@Egotechworld" />
    <meta name="twitter:title" content="Free Online Resume Generator & CV Builder" />
    <meta name="twitter:description" content="Create a professional resume or CV for free in minutes! Use our AI-powered online generator to easily build, preview, and download your perfect job application document." />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />

    <script
      async
      src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121"
      crossorigin="anonymous"
    ></script>
</head>
<body class="bg-light">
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

    <main class="container py-5">
        <div class="card p-4 p-md-5 shadow-sm">
            <h1 class="text-center mb-4">AI Resume Generator</h1>
            <form action="generate_resume.php" method="POST">
                <div class="row g-4">
                    <div class="col-12">
                        <label for="target_job" class="form-label fw-bold">What job are you applying for?</label>
                        <input type="text" class="form-control form-control-lg" id="target_job" name="target_job" placeholder="e.g., Senior Software Engineer" required />
                    </div>

                    <div class="col-md-6">
                        <label for="full_name" class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required />
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required />
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-bold">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" />
                    </div>

                    <div class="col-md-6">
                        <label for="linkedin" class="form-label fw-bold">LinkedIn Profile URL</label>
                        <input type="text" class="form-control" id="linkedin" name="linkedin" />
                    </div>

                    <div class="col-12">
                        <label for="summary" class="form-label fw-bold">Professional Summary</label>
                        <textarea class="form-control" id="summary" name="summary" rows="4" placeholder="Write a few sentences about your professional background and goals. The AI will polish this."></textarea>
                    </div>

                    <div class="col-12">
                        <label for="experience" class="form-label fw-bold">Work Experience</label>
                        <textarea class="form-control" id="experience" name="experience" rows="6" required placeholder="Paste your work experience here. Include job titles, companies, and dates. Use bullet points for responsibilities. The AI will format and improve it."></textarea>
                        <div class="form-text">Tip: The more detail you provide, the better the result!</div>
                    </div>

                    <div class="col-12">
                        <label for="education" class="form-label fw-bold">Education</label>
                        <textarea class="form-control" id="education" name="education" rows="3" placeholder="e.g., Bachelor of Science in Computer Science - University of Colombo (2018 - 2022)"></textarea>
                    </div>

                    <div class="col-12">
                        <label for="skills" class="form-label fw-bold">Skills</label>
                        <textarea class="form-control" id="skills" name="skills" rows="3" placeholder="Enter your skills, separated by commas. e.g., PHP, JavaScript, AWS, Agile, Project Management"></textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 p-3 fw-bold">Generate My Resume</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
</body>
</html>