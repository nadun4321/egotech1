<?php
// Start output buffering to prevent headers already sent warning
ob_start();

// db.php connection
include 'includes/db.php';

// Establish connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $jobName = $_POST["jobName"];
    $skills = $_POST["skills"];
    $email = $_POST["email"];
    $company = $_POST["company"];
    $jobType = $_POST["jobType"];
    $link = $_POST["link"];
    $contactnumber = $_POST["contactnumber"];
    $postedDate = isset($_POST["posted_date"]) ? $_POST["posted_date"] : date('Y-m-d'); // Use fallback if not set

    // Sanitize input to prevent SQL injection
    $jobName = $conn->real_escape_string($jobName);
    $skills = $conn->real_escape_string($skills);
    $email = $conn->real_escape_string($email);
    $company = $conn->real_escape_string($company);
    $jobType = $conn->real_escape_string($jobType);
    $link = $conn->real_escape_string($link);
    $contactnumber = $conn->real_escape_string($contactnumber);
    $postedDate = $conn->real_escape_string($postedDate);

    // Check how many jobs have already been posted by this email
    $sql = "SELECT COUNT(*) AS job_count FROM jobs WHERE email = '$email'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if ($row['job_count'] >= 10) {
        // Limit reached
        $message = "You have already posted the maximum of 10 jobs with this email.";
    } else {
        // SQL query to insert data into jobs table
        $sql = "INSERT INTO jobs (job_name, skills, email, company, job_type, link, contact_number, posted_date) 
                VALUES ('$jobName', '$skills', '$email', '$company', '$jobType', '$link', '$contactnumber', '$postedDate')";

        if ($conn->query($sql) === TRUE) {
            $message = "Job Posted Successfully";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Close the database connection
$conn->close();
?>

<?php include 'includes/head.php'; ?>
    <div class="container">
        <h1>Job Posting Done</h1>
        <?php if (!empty($message)) { ?>
            <div class="alert alert-<?php echo ($row['job_count'] >= 10) ? 'danger' : 'success'; ?>" role="alert">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } else { ?>
            <div class="alert alert-danger" role="alert">
                Oops! Something went wrong.
            </div>
        <?php } ?>
        <p>Thank you for submitting the job posting form!</p>
        <a href="jobs.php" class="btn btn-primary">View Jobs</a>
    </div>

    <?php include 'includes/footer.php'; ?>
