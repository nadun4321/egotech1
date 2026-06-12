<?php
// student_dashboard.php
session_start();

// Check if the user is logged in as a student
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: index.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "egotechw_user";
$password = "F132Randiwela#";
$dbname = "egotechw_jobs";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$student_id = $_SESSION['student_id'];

// Handle profile update messages
$update_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $update_message = '<div class="alert alert-success">ඔබගේ තොරතුරු සාර්ථකව යාවත්කාලීන කරන ලදී. / Your profile was updated successfully.</div>';
    } elseif ($_GET['status'] === 'error') {
        $update_message = '<div class="alert alert-danger">දෝෂයක් ඇතිවිය. කරුණාකර නැවත උත්සාහ කරන්න. / An error occurred. Please try again.</div>';
    }
}


// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();
$conn->close();

$months = [
    'jan' => 'ජනවාරි / January', 'feb' => 'පෙබරවාරි / February', 'mar' => 'මාර්තු / March',
    'apr' => 'අප්‍රේල් / April', 'may' => 'මැයි / May', 'jun' => 'ජූනි / June',
    'jul' => 'ජූලි / July', 'aug' => 'අගෝස්තු / August', 'sep' => 'සැප්තැම්බර් / September',
    'oct' => 'ඔක්තෝබර් / October', 'nov' => 'නොවැම්බර් / November', 'dec' => 'දෙසැම්බර් / December'
];

function getStatusBadge($status) {
    switch ($status) {
        case 'Approved': return 'bg-success';
        case 'Pending': return 'bg-warning text-dark';
        case 'Rejected': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ශිෂ්‍ය පාලන පුවරුව / Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">ශිෂ්‍ය පාලන පුවරුව / Student Dashboard</a>
            <a href="logout.php" class="btn btn-light">ඉවත් වන්න / Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>ආයුබෝවන්, <?php echo htmlspecialchars($student['student_name']); ?>!</h3>
        <p>ඔබගේ විස්තර පහත දැක්වේ. / Here are your details.</p>
        
        <?php echo $update_message; ?>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                ශිෂ්‍ය තොරතුරු / Student Information
                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    Edit Profile
                </button>
            </div>
            <div class="card-body">
                <p><strong>නම / Name:</strong> <?php echo htmlspecialchars($student['student_name']); ?></p>
                <p><strong>දුරකථන අංකය / Phone:</strong> <?php echo htmlspecialchars($student['student_phone']); ?></p>
                <p><strong>ශ්‍රේණිය / Grade:</strong> <?php echo htmlspecialchars($student['student_grade']); ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">ගෙවීම් තත්ත්වය / Payment Status</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>මාසය / Month</th>
                                <th>තත්ත්වය / Status</th>
                                <th>ක්‍රියාව / Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($months as $key => $monthName): ?>
                                <?php
                                $status_col = 'payment_' . $key;
                                $proof_col = 'payment_proof_' . $key;
                                $status = $student[$status_col];
                                $proof = $student[$proof_col];
                                ?>
                                <tr>
                                    <td><?php echo $monthName; ?></td>
                                    <td><span class="badge <?php echo getStatusBadge($status); ?>"><?php echo $status; ?></span></td>
                                    <td>
                                        <?php if ($status === 'Pending' || $status === 'Rejected'): ?>
                                            <form action="upload.php" method="post" enctype="multipart/form-data" class="d-flex">
                                                <input type="hidden" name="month" value="<?php echo $key; ?>">
                                                <input type="file" name="payment_proof" class="form-control form-control-sm me-2" required>
                                                <button type="submit" class="btn btn-sm btn-info">Upload</button>
                                            </form>
                                        <?php elseif ($proof): ?>
                                             <a href="<?php echo htmlspecialchars($proof); ?>" target="_blank">View Proof</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editProfileModalLabel">Edit Your Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="edit_profile.php" method="post">
              <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">සම්පූර්ණ නම / Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">දුරකථන අංකය / Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($student['student_phone']); ?>" required>
                    </div>
                     <div class="mb-3">
                        <label for="grade" class="form-label">ශ්‍රේණිය / Grade</label>
                        <input type="text" class="form-control" id="grade" name="grade" value="<?php echo htmlspecialchars($student['student_grade']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">නව මුරපදය / New Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="form-text text-muted">මුරපදය වෙනස් කිරීමට අවශ්‍ය නම් පමණක් මෙය පුරවන්න. / Fill this only if you want to change the password.</small>
                    </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
              </div>
          </form>
        </div>
      </div>
    </div>

</body>
</html>


