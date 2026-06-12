<?php
// admin_dashboard.php
session_start();

// Check if the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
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

// Handle delete messages
$delete_message = '';
if (isset($_GET['delete_status'])) {
    if ($_GET['delete_status'] === 'success') {
        $delete_message = '<div class="alert alert-success">Student record deleted successfully.</div>';
    } elseif ($_GET['delete_status'] === 'error') {
        $delete_message = '<div class="alert alert-danger">Error deleting record.</div>';
    }
}

// --- Filter Logic ---
$filter_name = isset($_GET['filter_name']) ? $_GET['filter_name'] : '';
$filter_phone = isset($_GET['filter_phone']) ? $_GET['filter_phone'] : '';
$filter_grade = isset($_GET['filter_grade']) ? $_GET['filter_grade'] : '';

$sql = "SELECT * FROM students";
$where_clauses = [];
$params = [];
$types = "";

if (!empty($filter_name)) {
    $where_clauses[] = "student_name LIKE ?";
    $params[] = "%" . $filter_name . "%";
    $types .= "s";
}
if (!empty($filter_phone)) {
    $where_clauses[] = "student_phone LIKE ?";
    $params[] = "%" . $filter_phone . "%";
    $types .= "s";
}
if (!empty($filter_grade)) {
    $where_clauses[] = "student_grade LIKE ?";
    $params[] = "%" . $filter_grade . "%";
    $types .= "s";
}

if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$stmt = $conn->prepare($sql);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$students = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
$stmt->close();
$conn->close();

$months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">පරිපාලක පැනලය / Admin Panel</a>
            <a href="logout.php" class="btn btn-light">ඉවත් වන්න / Logout</a>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <h3 class="mb-3">සියලුම ශිෂ්‍ය දත්ත / All Student Data</h3>
        <?php echo $delete_message; ?>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header">Filter Students</div>
            <div class="card-body">
                <form action="admin_dashboard.php" method="get" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="filter_name" class="form-control" placeholder="Filter by Name" value="<?php echo htmlspecialchars($filter_name); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="filter_phone" class="form-control" placeholder="Filter by Phone" value="<?php echo htmlspecialchars($filter_phone); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="filter_grade" class="form-control" placeholder="Filter by Grade" value="<?php echo htmlspecialchars($filter_grade); ?>">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="admin_dashboard.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>


        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Grade</th>
                        <?php foreach ($months as $month): ?>
                            <th class="text-capitalize"><?php echo $month; ?></th>
                        <?php endforeach; ?>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo $student['id']; ?></td>
                                <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['student_phone']); ?></td>
                                <td><?php echo htmlspecialchars($student['student_grade']); ?></td>
                                <?php foreach ($months as $month): ?>
                                    <?php
                                    $status_col = 'payment_' . $month;
                                    $proof_col = 'payment_proof_' . $month;
                                    $status = $student[$status_col];
                                    $proof = $student[$proof_col];
                                    ?>
                                    <td>
                                        <span class="badge <?php echo getStatusBadge($status); ?> d-block mb-1"><?php echo $status; ?></span>
                                        <?php if ($proof): ?>
                                            <a href="<?php echo htmlspecialchars($proof); ?>" target="_blank" class="btn btn-sm btn-info d-block mb-1">View Proof</a>
                                            <a href="update_payment.php?id=<?php echo $student['id']; ?>&month=<?php echo $month; ?>&status=Approved" class="btn btn-sm btn-success d-block mb-1">Approve</a>
                                            <a href="update_payment.php?id=<?php echo $student['id']; ?>&month=<?php echo $month; ?>&status=Rejected" class="btn btn-sm btn-danger d-block">Reject</a>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td>
                                    <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?php echo 5 + count($months); ?>" class="text-center">ශිෂ්‍යයන් සොයාගත නොහැක. / No students found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
