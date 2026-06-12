<?php
// Start output buffering to prevent headers already sent warning
ob_start();

include 'includes/head.php';

// It's good practice to include a comment about external dependencies.
// NOTE: For the icons used in this theme (like checkmarks and user icons), 
// you'll need to include a link to an icon library like Font Awesome in your 'includes/head.php' file.
// For example: <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

?>

<header>
  <div class="jumbotron jumbotron-fluid bg-dark text-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h2><b>Join With Us - We Add you to Our Developer List</b></h2>
          <h4 style="text-align: justify;">
            --- Contact +94 778543475 --- 
          </h4>
          <h4 style="text-align: justify;">
            email contact@egotechworld.com 
          </h4>
          <p class="lead mt-3">
            Unlock your potential by joining a curated network of elite tech professionals. At EgoTech World, we connect talented developers like you with innovative projects, cutting-edge companies, and a community dedicated to growth and excellence.
          </p>
          <a href="#join-form" class="btn btn-primary btn-lg mt-2">Apply Now</a>
        </div>
        <div class="col-md-6">
          <img src="images/developer.jpg" class="img-fluid rounded" alt="A developer working on a laptop">
        </div>
      </div>
    </div>
  </div>
</header>

<main>

  <section id="why-join" class="py-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-12">
          <h2 class="mb-4">Why Join the EgoTech World Network?</h2>
          <p class="lead mb-5">We're more than just a list. We're a career accelerator for passionate developers.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
              <h4 class="card-title">Access Exclusive Projects</h4>
              <p class="card-text">Gain access to a pipeline of high-quality, vetted projects from leading startups and established enterprises. We bring the opportunities to you, so you can focus on what you do best: building amazing software.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-dollar-sign fa-3x text-primary mb-3"></i>
              <h4 class="card-title">Competitive Compensation</h4>
              <p class="card-text">Your skills are valuable, and you deserve to be compensated accordingly. We work to secure top-market rates for our developers, ensuring your expertise is rewarded with excellent and timely payments.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-users fa-3x text-primary mb-3"></i>
              <h4 class="card-title">A Thriving Community</h4>
              <p class="card-text">Connect with a global community of peers. Share knowledge, collaborate on challenges, and grow your professional network. Participate in our exclusive webinars, tech talks, and virtual meetups.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
              <div class="card-body">
                <i class="fas fa-lightbulb fa-3x text-primary mb-3"></i>
                <h4 class="card-title">Continuous Learning</h4>
                <p class="card-text">Stay ahead of the curve. We provide resources, workshops, and access to learning platforms to help you master new technologies and refine your existing skill set. Your growth is our priority.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
              <div class="card-body">
                <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                <h4 class="card-title">Focus on Your Craft</h4>
                <p class="card-text">We handle the administrative overhead—contracts, invoicing, and client management—so you don't have to. This frees up your time and mental energy to concentrate on coding and problem-solving.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
              <div class="card-body">
                <i class="fas fa-globe-asia fa-3x text-primary mb-3"></i>
                <h4 class="card-title">Flexible & Remote Work</h4>
                <p class="card-text">Embrace the future of work. The majority of our projects are fully remote, giving you the flexibility to work from anywhere. Achieve a better work-life balance without compromising on career impact.</p>
              </div>
            </div>
          </div>
      </div>
    </div>
  </section>

  <section id="how-it-works" class="py-5 bg-light">
    <div class="container">
      <div class="row text-center">
        <div class="col-12">
          <h2 class="mb-5">Our Simple 4-Step Process</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="text-center">
            <div class="p-4 bg-dark text-white rounded-circle d-inline-block mb-3">
              <i class="fas fa-file-alt fa-2x"></i>
            </div>
            <h3>1. Apply & Profile</h3>
            <p>Submit your application through our online form. Detail your skills, experience, and the types of projects you're passionate about. Think of it as your professional passport.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center">
            <div class="p-4 bg-primary text-white rounded-circle d-inline-block mb-3">
              <i class="fas fa-check-double fa-2x"></i>
            </div>
            <h3>2. Vetting & Screening</h3>
            <p>Our technical experts review your profile. This may involve a coding challenge and a technical interview to verify your proficiency and understand your problem-solving approach.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center">
            <div class="p-4 bg-dark text-white rounded-circle d-inline-block mb-3">
              <i class="fas fa-project-diagram fa-2x"></i>
            </div>
            <h3>3. Project Matching</h3>
            <p>Once approved, our algorithm and talent managers match you with projects that align with your skills, interests, and availability. You'll receive proposals, not random assignments.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center">
            <div class="p-4 bg-primary text-white rounded-circle d-inline-block mb-3">
              <i class="fas fa-rocket fa-2x"></i>
            </div>
            <h3>4. Collaborate & Grow</h3>
            <p>Accept a project and start collaborating with the client. We provide support throughout the engagement to ensure a smooth process, successful delivery, and your continued growth.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="technologies" class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="mb-4">Who We're Looking For</h2>
                <p class="lead mb-5">We are seeking skilled professionals across a wide range of modern technologies.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Frontend Development</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> React & Next.js</li>
                    <li><i class="fas fa-check text-success"></i> Vue.js & Nuxt.js</li>
                    <li><i class="fas fa-check text-success"></i> Angular</li>
                    <li><i class="fas fa-check text-success"></i> TypeScript</li>
                    <li><i class="fas fa-check text-success"></i> Svelte / SvelteKit</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Backend Development</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Node.js (Express, NestJS)</li>
                    <li><i class="fas fa-check text-success"></i> Python (Django, Flask)</li>
                    <li><i class="fas fa-check text-success"></i> Java (Spring Boot)</li>
                    <li><i class="fas fa-check text-success"></i> PHP (Laravel, Symfony)</li>
                    <li><i class="fas fa-check text-success"></i> Go, Rust, Ruby on Rails</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Mobile Development</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Swift (iOS)</li>
                    <li><i class="fas fa-check text-success"></i> Kotlin (Android)</li>
                    <li><i class="fas fa-check text-success"></i> React Native</li>
                    <li><i class="fas fa-check text-success"></i> Flutter</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>DevOps & Cloud</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> AWS, Azure, GCP</li>
                    <li><i class="fas fa-check text-success"></i> Docker & Kubernetes</li>
                    <li><i class="fas fa-check text-success"></i> Terraform, Ansible</li>
                    <li><i class="fas fa-check text-success"></i> CI/CD Pipelines</li>
                </ul>
            </div>
        </div>
    </div>
  </section>

  <section id="testimonials" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Hear From Our Developers</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <p class="card-text"><em>"Joining EgoTech World was a game-changer for my freelance career. They connected me with a long-term project that was both challenging and incredibly rewarding. The team handles all the billing, so I can just focus on my code."</em></p>
                    </div>
                    <div class="card-footer bg-white">
                        <strong>Aanya Sharma</strong><br>
                        <small class="text-muted">Senior Full-Stack Engineer</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <p class="card-text"><em>"The vetting process was thorough, but it was worth it. It feels great to be part of a network where you know everyone is at a high skill level. The quality of projects and clients reflects that. Highly recommended for any serious developer."</em></p>
                    </div>
                    <div class="card-footer bg-white">
                        <strong>David Chen</strong><br>
                        <small class="text-muted">Mobile App Developer (Flutter)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>

  <section id="join-form" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2>Ready to Elevate Your Career?</h2>
                <p class="lead mb-4">Fill out the form below to start your application process. We're excited to learn more about you and potentially welcome you to our exclusive network of tech talent.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <form action="submit_application.php" method="POST">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="firstName">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="lastName">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="linkedin">LinkedIn Profile URL</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/yourprofile">
                            </div>
                             <div class="form-group">
                                <label for="specialization">Primary Specialization</label>
                                <select id="specialization" name="specialization" class="form-control" required>
                                    <option selected disabled value="">Choose...</option>
                                    <option>Frontend Development</option>
                                    <option>Backend Development</option>
                                    <option>Full-Stack Development</option>
                                    <option>Mobile Development</option>
                                    <option>DevOps / Cloud Engineering</option>
                                    <option>Data Science / ML</option>
                                    <option>UI/UX Design</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="experience">Years of Professional Experience</label>
                                <input type="number" class="form-control" id="experience" name="experience" min="1" required>
                            </div>
                           
                            <button type="submit" class="btn btn-primary btn-block btn-lg">Submit Application</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>

</main>

<?php 

include 'includes/footer.php'; 
ob_end_flush(); // Flush output buffer and send the content to the browser
?>