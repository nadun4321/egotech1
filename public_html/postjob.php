<?php
// Start output buffering to prevent headers already sent warning
ob_start();

include 'includes/head.php';
include 'includes/db.php';

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>



<?php
// Assuming includes/head.php contains the navbar
// and includes/footer.php contains the footer
?>

<main class="bg-light text-dark py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4 text-primary">Post IT Jobs</h1>
                <p class="lead">Reach top-tier IT professionals by posting your job openings with us. Our platform is designed to connect you with the right talent quickly and efficiently.</p>

                <form action="jobpostingdone.php" method="post" class="card p-4 shadow-sm">
                    <h2 class="h4 card-title mb-4">Job Submission Form</h2>
                    <div class="mb-3">
                        <label for="jobName" class="form-label">Job Name</label>
                        <input type="text" class="form-control" id="jobName" name="jobName" required>
                    </div>

                    <div class="mb-3">
                        <label for="skills" class="form-label">Job Description</label>
                        <textarea class="form-control" id="skills" name="skills" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter contact email" required>
                    </div>

                    <div class="mb-3">
                        <label for="company" class="form-label">Company</label>
                        <input type="text" class="form-control" id="company" name="company" required>
                    </div>

                    <div class="mb-3">
                        <label for="jobType" class="form-label">Job Type</label>
                        <select class="form-control" id="jobType" name="jobType" required>
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Remote">Remote</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location/Remote</label>
                        <input type="text" class="form-control" id="location" name="link" required>
                    </div>

                    <div class="mb-3">
                        <label for="contactNumber" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contactNumber" name="contactnumber" required>
                    </div>

                    <input type="hidden" name="posted_date" value="<?php echo date('Y-m-d'); ?>">

                    <button type="submit" class="btn btn-lg btn-primary w-100">Submit Job Post</button>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary">Why Post Your IT Jobs on EgoTECH?</h2>
                    <p>
                        In today's fast-paced digital world, finding qualified IT professionals can be a challenge. At **EgoTECH**, we’ve built a dedicated platform that connects companies directly with a vibrant community of skilled tech talent. Whether you're a startup looking for your first full-stack developer or a large corporation seeking a team of cybersecurity experts, our site is designed to streamline your recruitment process. We understand the specific needs of the IT industry, from the nuances of different programming languages to the critical importance of a remote-friendly culture. By posting your job here, you ensure your opportunities are seen by candidates actively looking for their next career move. Our platform’s intuitive interface makes it easy to submit your job listing in just a few minutes, so you can focus on what matters most: growing your team.
                    </p>
                    <p>
                        Our specialized focus on **IT jobs** means we attract the right kind of attention. Unlike general job boards, every visitor to EgoTECH is a potential tech candidate. This hyper-focused audience dramatically increases your chances of receiving high-quality, relevant applications. From junior developers to senior architects, our user base spans a wide range of experience levels and specializations, including **web development, data science, mobile app development, artificial intelligence, cloud computing**, and more. We believe in providing a service that is both effective and user-friendly, which is why our job posting form is straightforward and requires only the essential information to get your listing live.
                    </p>
                </div>
                
                <div class="text-center mt-5 mb-5 p-4 rounded bg-white shadow-sm">
                    <h3 class="fw-bold text-primary">Sponsored Content</h3>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-client="ca-pub-3416474107962121"
                         data-ad-slot="9600406816"
                         data-ad-format="auto"
                         data-full-width-responsive="true"></ins>
                    <script>
                        (adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>

                <div class="mb-4">
                    <h3 class="h4 fw-bold text-primary">The EgoTECH Advantage for Recruiters</h3>
                    <p>
                        When you choose to **post IT jobs** with EgoTECH, you're not just creating a listing; you're gaining a partner in your recruitment efforts. Our robust search and filtering tools allow job seekers to find your position based on specific skills, job type (e.g., **remote IT jobs**, full-time, contract), and location. This ensures that the applications you receive are from candidates who are genuinely interested and qualified. Our platform is built on modern web standards, meaning it's fast, secure, and accessible on any device, from a desktop computer to a smartphone.
                    </p>
                    <p>
                        We also offer insights and analytics to help you understand the performance of your job postings. You can track views, clicks, and applications, giving you a clear picture of your reach. This data-driven approach helps you refine your recruitment strategy and make informed decisions. We are committed to fostering a strong community of IT professionals and companies, creating a space where innovation and opportunity thrive.
                    </p>
                    <h3 class="h4 fw-bold text-primary">A Guide to Creating the Perfect Job Listing</h3>
                    <p>
                        A great **IT job description** is your best tool for attracting the right talent. Start with a clear and concise job title that accurately reflects the role. In the description, be specific about the required skills. For a **software developer** role, mention the programming languages, frameworks, and tools. For a **data analyst**, list the specific software and database systems they will be using. Be sure to include details about the company culture and any perks or benefits, as these can be major deciding factors for top talent.
                    </p>
                    <p>
                        If you're offering **remote IT jobs**, make sure to highlight this prominently. The demand for flexible work arrangements is at an all-time high, and specifying this can significantly boost your applicant pool. Finally, double-check all contact information, including the contact number and email, to ensure a smooth communication process with potential candidates. By following these best practices, you can maximize your chances of finding the perfect match for your team.
                    </p>
                </div>

                <div class="mb-4">
                    <h3 class="h4 fw-bold text-primary">Join the EgoTECH Community</h3>
                    <p>
                        EgoTECH is more than just a job board; it's a hub for career growth and professional networking in the technology sector. Our mission is to empower both companies and individuals by providing the tools and resources they need to succeed. We are constantly expanding our features to serve the community better, from providing career advice and skill-building resources to offering a seamless job application experience.
                    </p>
                    <p>
                        Whether you are a seasoned recruiter or a hiring manager for the first time, our platform is designed to make your job easier. We are confident that by leveraging the power of EgoTECH, you can build a formidable team that drives your company's success. Thank you for choosing to partner with us in your recruitment journey. We look forward to seeing your **IT job postings** thrive on our platform.
                    </p>
                    <p>
                        This page is dedicated to simplifying the entire **job posting process**. We believe in transparency, efficiency, and connecting people with opportunities that can change their lives. Our commitment to the **IT careers** industry is unwavering, and we strive to be the go-to resource for anyone looking to hire or be hired in the tech space.
                    </p>
                    <p>
                        **In conclusion**, your search for the best place to post **IT jobs** ends here. With a user-friendly interface, a focused audience of tech professionals, and a commitment to your success, EgoTECH stands out as the premier destination for all your tech recruitment needs. Post your job today and discover the difference.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();

include 'includes/footer.php';
ob_end_flush(); // Flush output buffer and send the content to the browser
?>
</body>
</html>