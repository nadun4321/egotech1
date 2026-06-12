<?php
// =================================================================
// SCHOOL MANAGEMENT SYSTEM - ALL-IN-ONE DEMO
// =================================================================
// This single file demonstrates a complete, modern school management system dashboard.
// It uses a URL parameter (?page=...) to navigate between sections.

// --- SESSION START ---
// Useful for handling user login and notifications in a full application.
session_start();

// --- DATABASE CONNECTION & CONFIGURATION ---
$db_host = 'localhost';
$db_name = 'school_system';
$db_user = 'root';
$db_pass = ''; // Your DB password

// Initialize variables
$pdo = null;
$connection_error = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $connection_error = "Database connection failed: " . $e->getMessage();
}

// --- PAGE ROUTING & DATA FETCHING LOGIC ---
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$page_title = ucfirst($page);

// Data fetching for each page
$students = [];
$teachers = [];
$classes = [];

if ($pdo) {
    try {
        switch ($page) {
            case 'students':
                // Fetch students with their class name
                $stmt = $pdo->query("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id ORDER BY s.full_name");
                $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'teachers':
                $stmt = $pdo->query("SELECT * FROM teachers ORDER BY full_name");
                $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'classes':
                // Fetch classes with their assigned teacher's name
                $stmt = $pdo->query("SELECT cl.*, t.full_name as teacher_name FROM classes cl LEFT JOIN teachers t ON cl.teacher_id = t.id ORDER BY cl.class_name");
                $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
            case 'dashboard':
            default:
                $total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
                $total_teachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
                $total_classes = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
                break;
        }
    } catch (PDOException $e) {
        $page_error = "Error fetching data: " . $e->getMessage();
    }
} else {
    // Use sample data if DB connection fails
    $total_students = 245;
    $total_teachers = 28;
    $total_classes = 16;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($page_title); ?> | SchoolMS</title>
    <meta name="description" content="A modern, responsive school management system dashboard created with PHP, MySQL, and Bootstrap. Manage students, teachers, classes, and more.">
    <meta name="keywords" content="school management system, php, mysql, bootstrap, admin dashboard">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
        }
        .sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            transition: all 0.3s;
            z-index: 100;
        }
        .sidebar .logo {
            padding: 0 20px;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 700;
        }
        .sidebar .logo i {
            margin-right: 10px;
        }
        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #bdc3c7;
            display: block;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        .sidebar a i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #34495e;
            color: #ffffff;
            border-left: 4px solid #3498db;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            width: calc(100% - 260px);
        }
        .main-content .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .table-responsive {
            margin-top: 20px;
        }
        .table thead {
            background-color: #e9ecef;
        }
        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-university"></i> SchoolMS
        </div>
        <a href="?page=dashboard" class="<?php if($page == 'dashboard') echo 'active'; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="?page=students" class="<?php if($page == 'students') echo 'active'; ?>"><i class="fas fa-user-graduate"></i> Students</a>
        <a href="?page=teachers" class="<?php if($page == 'teachers') echo 'active'; ?>"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
        <a href="?page=classes" class="<?php if($page == 'classes') echo 'active'; ?>"><i class="fas fa-school"></i> Classes</a>
        <a href="?page=grades" class="<?php if($page == 'grades') echo 'active'; ?>"><i class="fas fa-book-open"></i> Grades</a>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            
            <?php if ($connection_error): ?>
                <div class="alert alert-danger"><?php echo $connection_error; ?></div>
            <?php endif; ?>

            <?php if (isset($page_error)): ?>
                <div class="alert alert-danger"><?php echo $page_error; ?></div>
            <?php endif; ?>

            <?php switch ($page):
                
                // ==================
                // STUDENTS PAGE
                // ==================
                case 'students': ?>
                    <div class="header">
                        <h1>Manage Students</h1>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal"><i class="fas fa-plus me-2"></i> Add Student</button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Reg. No</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Class</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['registration_no']); ?></td>
                                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info btn-action me-1"><i class="fas fa-eye"></i></button>
                                                <button class="btn btn-sm btn-warning btn-action me-1"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($students)): ?>
                                            <tr><td colspan="5" class="text-center">No students found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php break;

                // ==================
                // TEACHERS PAGE
                // ==================
                case 'teachers': ?>
                    <div class="header">
                        <h1>Manage Teachers</h1>
                        <button class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add Teacher</button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                     <thead>
                                        <tr>
                                            <th>Employee ID</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Specialty</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($teachers as $teacher): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($teacher['employee_id']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['subject_specialty']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning btn-action me-1"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($teachers)): ?>
                                            <tr><td colspan="5" class="text-center">No teachers found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php break;

                // ==================
                // CLASSES PAGE
                // ==================
                case 'classes': ?>
                    <div class="header">
                        <h1>Manage Classes</h1>
                        <button class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add Class</button>
                    </div>
                     <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                     <thead>
                                        <tr>
                                            <th>Class Name</th>
                                            <th>Class Teacher</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($classes as $class): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                            <td><?php echo htmlspecialchars($class['teacher_name'] ?? 'Not Assigned'); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning btn-action me-1"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                         <?php if (empty($classes)): ?>
                                            <tr><td colspan="3" class="text-center">No classes found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php break;

                // ==================
                // GRADES PAGE (DEMO UI)
                // ==================
                 case 'grades': ?>
                    <div class="header">
                        <h1>Manage Grades</h1>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted">Select a class and subject to view or enter student grades.</p>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="gradeClass" class="form-label">Select Class</label>
                                    <select id="gradeClass" class="form-select">
                                        <option selected disabled>Choose...</option>
                                        <option>Grade 10-A</option>
                                        <option>Grade 11-B</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                     <label for="gradeSubject" class="form-label">Select Subject</label>
                                    <select id="gradeSubject" class="form-select">
                                        <option selected disabled>Choose...</option>
                                        <option>Mathematics</option>
                                        <option>Science</option>
                                        <option>History</option>
                                    </select>
                                </div>
                                <div class="col-md-4 align-self-end">
                                    <button class="btn btn-primary w-100">Load Students</button>
                                </div>
                            </div>
                            <hr>
                            <p class="text-center text-muted fst-italic mt-4">Student list will appear here after selection.</p>
                        </div>
                    </div>
                <?php break;

                // ==================
                // DASHBOARD PAGE
                // ==================
                case 'dashboard':
                default:
            ?>
                    <div class="header">
                        <div>
                            <h1 class="mb-0">Dashboard</h1>
                            <p class="text-muted">Overview of the system's activity.</p>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white" style="background: linear-gradient(45deg, #007bff, #0056b3);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title text-uppercase">Total Students</h5>
                                            <h2 class="fw-bold"><?php echo $total_students; ?></h2>
                                        </div>
                                        <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white" style="background: linear-gradient(45deg, #28a745, #1e7e34);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title text-uppercase">Total Teachers</h5>
                                            <h2 class="fw-bold"><?php echo $total_teachers; ?></h2>
                                        </div>
                                        <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="card text-white" style="background: linear-gradient(45deg, #ffc107, #d39e00);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title text-uppercase">Total Classes</h5>
                                            <h2 class="fw-bold"><?php echo $total_classes; ?></h2>
                                        </div>
                                        <i class="fas fa-school fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php endswitch; ?>
        </div>
    </div>
    
    <div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="studentModalLabel">Add New Student</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="studentForm">
                <input type="hidden" name="student_id" id="student_id">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="regNo" class="form-label">Registration Number</label>
                        <input type="text" class="form-control" id="regNo" required>
                    </div>
                </div>
                 <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="classId" class="form-label">Class</label>
                        <select class="form-select" id="classId" required>
                            <option value="">Select a class...</option>
                            <option value="1">Grade 10-A</option>
                            <option value="2">Grade 11-B</option>
                        </select>
                    </div>
                </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" form="studentForm" class="btn btn-primary">Save Student</button>
          </div>
        </div>
      </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>