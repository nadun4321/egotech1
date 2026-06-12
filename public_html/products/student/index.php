<?php
// index.php - Login Page
session_start();
// Database connection
$servername = "localhost";
$username = "egotechw_user";
$password = "F132Randiwela#"; // Corrected variable name
$dbname = "egotechw_jobs";

// Create a new MySQLi connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$error_message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone'];
    $password_input = $_POST['password'];

    // Check for admin login
    if ($phone === 'admin' && $password_input === 'mawanellapassword') {
        $_SESSION['user_type'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    }

    // Check for student login
    $stmt = $conn->prepare("SELECT id, student_name, student_password FROM students WHERE student_phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $student = $result->fetch_assoc();
        // Verify password
        if (password_verify($password_input, $student['student_password'])) {
            $_SESSION['user_type'] = 'student';
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['student_name'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $error_message = "මුරපදය වැරදියි. / Invalid password.";
        }
    } else {
        $error_message = "මෙම දුරකථන අංකය ලියාපදිංචි වී නොමැත. / Phone number not registered.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>පිවිසුම / Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .main-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
        }
        .intro-section {
            padding-right: 3rem;
        }
        .intro-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1877f2;
        }
        .intro-section p {
            font-size: 1.25rem;
        }
        .form-section {
            max-width: 450px;
            width: 100%;
            background-color: #fff;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .intro-section {
                padding-right: 0;
                text-align: center;
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container main-container">
        <div class="row w-100 align-items-center">
            <!-- Introduction Section -->
            <section class="col-md-6 intro-section">
                <h1>Student Portal</h1>
                <p>Welcome to the student management portal. Please log in to access your dashboard and manage your payment information.</p>
                <p>ශිෂ්‍ය කළමනාකරණ පද්ධතියට ඔබව සාදරයෙන් පිළිගනිමු. ඔබගේ ගිණුමට පිවිස ගෙවීම් තොරතුරු කළමනාකරණය කරන්න.</p>
            </section>

            <!-- Login Form Section -->
            <section class="col-md-6 d-flex justify-content-center">
                <div class="form-section">
                    <h2 class="text-center mb-4">පරිශීලක පිවිසුම / User Login</h2>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="phone" class="form-label">දුරකථන අංකය / Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" required placeholder="Enter your phone number">
                            <small class="form-text text-muted">Admin Login: admin</small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">මුරපදය / Password</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">පිවිසෙන්න / Login</button>
                        </div>
                    </form>
                    <hr>
                    <p class="mt-3 text-center">
                        ගිණුමක් නැද්ද? / Don't have an account? <br>
                        <a href="register.php" class="btn btn-success mt-2">නව ගිණුමක් සාදන්න / Create New Account</a>
                    </p>
                </div>
            </section>
        </div>
    </div>
</body>
</html>

