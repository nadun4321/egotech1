<?php
// register.php - Student Registration
$message = '';
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    // Get form data
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $grade = $_POST['grade'];
    $password_plain = $_POST['password'];

    // Hash the password for security
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO students (student_name, student_phone, student_grade, student_password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $phone, $grade, $password_hashed);

    // Execute the statement
    if ($stmt->execute()) {
        $message = "ලියාපදිංචිය සාර්ථකයි! දැන් ඔබට පිවිසිය හැක. / Registration successful! You can now log in.";
        header("refresh:3;url=index.php"); // Redirect to login page after 3 seconds
    } else {
        // Check for duplicate phone number
        if ($conn->errno == 1062) {
            $message = "මෙම දුරකථන අංකය දැනටමත් ලියාපදිංචි වී ඇත. / This phone number is already registered.";
        } else {
            $message = "දෝෂයක් ඇතිවිය: / Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ශිෂ්‍ය ලියාපදිංචිය / Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 500px; margin: 5rem auto; padding: 2rem; background-color: #fff; border-radius: 0.5rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <h2 class="text-center mb-4">නව ගිණුමක් සාදන්න / Create New Account</h2>
            <?php if (!empty($message)): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>
            <form action="register.php" method="post">
                <div class="mb-3">
                    <label for="name" class="form-label">සම්පූර්ණ නම / Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">දුරකථන අංකය / Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" required>
                </div>
                 <div class="mb-3">
                    <label for="grade" class="form-label">ශ්‍රේණිය / Grade</label>
                    <input type="text" class="form-control" id="grade" name="grade" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">මුරපදය / Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">ලියාපදිංචි වන්න / Register</button>
                </div>
            </form>
             <p class="mt-3 text-center">
                දැනටමත් ගිණුමක් තිබේද? / Already have an account? <a href="index.php">පිවිසෙන්න / Login here</a>
            </p>
        </div>
    </div>
</body>
</html>

