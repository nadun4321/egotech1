<?php
// Include necessary files
include 'includes/head.php';
include 'includes/db.php';  // This ensures $conn is defined

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the job_id is provided
if (isset($_GET['job_id'])) {
    $jobId = $_GET['job_id'];

    // Query to get the applicants for the specific job from the correct table (job_applications)
    $sql = "SELECT * FROM job_applications WHERE job_id = ?";
    $stmt = $conn->prepare($sql);  // $conn should be defined here
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<main>
  <div class="container">
    <h3 class="my-4">Applicants for Job ID: <?php echo $jobId; ?></h3>
    <table class="table">
      <thead>
        <tr>
          <th>Applicant Name</th>
          <th>Email</th>
          <th>Skills</th>
          <th>Resume</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";  // 'name' column in job_applications table
                echo "<td>" . $row['email'] . "</td>";  // 'email' column in job_applications table
                echo "<td>" . $row['it_skills'] . "</td>";  // 'it_skills' column (optional)
                echo "<td><a href='" . $row['resume'] . "'>Download Resume</a></td>";  // 'resume' column in job_applications table
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No applicants found for this job.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</main>

<?php
include 'includes/footer.php';
?>
