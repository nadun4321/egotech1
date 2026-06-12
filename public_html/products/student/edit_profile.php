<?php
// edit_profile.php
session_start();

// Check if the user is logged in as a student
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: index.php");
    exit();
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $servername = "localhost";
    $username = "egotechw_user";
    $password_db = "F132Randiwela#";
    $dbname = "egotechw_jobs";
    $conn = new mysqli($servername, $username, $password_db, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");

    $student_id = $_SESSION['student_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $grade = $_POST['grade'];
    $new_password = $_POST['password'];

    // Base query
    $sql = "UPDATE students SET student_name = ?, student_phone = ?, student_grade = ?";
    $params = [$name, $phone, $grade];
    $types = "sss";

    // If a new password is provided, add it to the query
    if (!empty($new_password)) {
        $password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $sql .= ", student_password = ?";
        $params[] = $password_hashed;
        $types .= "s";
    }

    $sql .= " WHERE id = ?";
    $params[] = $student_id;
    $types .= "i";

    // Prepare and execute the statement
    $stmt = $conn->prepare($sql);
    // The "..." is the splat operator, which unpacks the array into individual arguments
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        // Update session name if it was changed
        $_SESSION['student_name'] = $name;
        header("Location: student_dashboard.php?status=success");
    } else {
        header("Location: student_dashboard.php?status=error");
    }

    $stmt->close();
    $conn->close();
    exit();

} else {
    // Redirect if not a POST request
    header("Location: student_dashboard.php");
    exit();
}
?>
