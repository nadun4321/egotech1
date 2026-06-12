<?php include 'includes/head.php'; ?>

<!-- Main Content -->
<header>
    <div class="jumbotron jumbotron-fluid bg-dark text-light">
        <div class="container d-flex align-items-center">
            <div class="row">
                <div class="col-md-7 mx-auto">
                    
                    <h2 class="display-4"><b>Job Experience Remotely</b></h2>
                    <h3 class="display-6 text-justify">Learn, Explore, and Gain Real IT Experience. We are here to help you build your career in the IT field. <b>This is a unpaid remote job</b></h3>
                    <br>
                    <a href="experience/login.php"><button class="btn btn-danger btn-lg mb-1">Get the Job & Take Experience</button></a>
                </div>

                <!-- Single Image -->
                <div class="col-md-5 d-flex justify-content-center align-items-center">
                    <img src="images/job_experience.jpg" class="img-fluid rounded" alt="IT Job Experience">
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="container">
        <h3 class="card-title text-center my-4">IT Job Experience at EgoTECH</h3>
        <div class="row">
            <div class="col-md-6">
                <h5><b>About IT Job Experience</b></h5>
                <p class="text-justify">
                    The IT field offers exciting opportunities for individuals looking to grow in areas like software development, web design, cloud computing, and more. At EgoTECH, we provide practical job experiences to help you develop industry-relevant skills.
                </p>
                <p class="text-justify">
                    Whether you're an aspiring developer, a designer, or a project manager, our IT Job Experience programs are tailored to provide hands-on exposure to real-world projects. Gain expertise and confidence to succeed in a competitive job market.
                </p>
            </div>
            <div class="col-md-6">
                <img src="images/job_experience.jpg" class="img-fluid rounded" alt="IT Job Experience Details">
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <h5><b>Why Choose EgoTECH?</b></h5>
                <ul>
                    <li>Work on real-world IT projects with expert guidance.</li>
                    <li>Access to cutting-edge tools and technologies.</li>
                    <li>Flexible programs designed to suit your career goals.</li>
                    <li>Opportunities to network with IT professionals.</li>
                </ul>
                <p>
                    Ready to gain experience? Explore our job listings or enroll in our courses to kickstart your IT career.
                </p>
                <a href="jobs.php" class="btn btn-success">Explore Jobs</a>
                <a href="courses.php" class="btn btn-primary">View Courses</a>
            </div>
        </div>
    </div>
</main>

<script>
    // Display current date
    document.getElementById('dateDisplay').innerHTML = new Date().toDateString();
</script>

<?php include 'includes/footer.php'; ?>
