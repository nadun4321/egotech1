<?php
// Start output buffering to prevent headers already sent warnings
ob_start();

include 'includes/head.php';
include 'includes/db.php';

// Database connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Function to fetch job posts securely using prepared statements.
 * @param mysqli $conn The database connection object.
 * @param string $searchTerm The search term from user input.
 * @return mysqli_result The result of the query.
 */
function fetchJobs($conn, $searchTerm = "") {
    $sql = "SELECT id, job_Name, skills, company, job_type, link, contact_number, email, posted_date
            FROM jobs";
    
    if (!empty($searchTerm)) {
        $sql .= " WHERE
            job_Name LIKE ? OR
            skills LIKE ? OR
            company LIKE ? OR
            job_type LIKE ? OR
            link LIKE ? OR
            contact_number LIKE ? OR
            email LIKE ? OR
            posted_date LIKE ?";
    }
    
    $sql .= " ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    
    if (!empty($searchTerm)) {
        $param = "%" . $searchTerm . "%";
        $stmt->bind_param("ssssssss", $param, $param, $param, $param, $param, $param, $param, $param);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}

// Initialize search term
$searchTerm = isset($_GET['search']) ? $_GET['search'] : "";

// Fetch jobs from the database
$result = fetchJobs($conn, $searchTerm);
?>

<main id="main-section" class="py-5">
    <div class="container">
        <h3 class="text-center my-4 fw-bold">Popular Job Posts &raquo; IT</h3>

        <form method="get" class="mb-4">
            <div class="input-group input-group-lg">
                <input type="text" name="search" class="form-control" placeholder="Search for jobs..." value="<?= htmlspecialchars($searchTerm); ?>" aria-label="Search for jobs">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </form>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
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
                                <a href="view_applicants.php?job_id=<?= htmlspecialchars($row['id']); ?>" class="btn btn-link btn-sm mt-2">View Applicants</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="lead">No job posts found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php include 'includes/movingpop.php'; ?>
<?php 
// Close database connection
$conn->close();

include 'includes/footer.php';
ob_end_flush();
?>