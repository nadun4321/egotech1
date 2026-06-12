<?php
session_start();

// Database connection details.
// It's generally better to have these in a separate, non-web-accessible file (like 'db.php')
// but for this fix, we'll keep them here as in your provided code.
$servername = "localhost";
$username = "egotechw_user";
$password_db = "F132Randiwela#"; // Using a distinct variable name for the db password.
$dbname = "egotechw_jobs";

// Check if the form was submitted using the POST method.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Retrieve and sanitize user inputs from the form.
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $whatsapp = trim($_POST['whatsapp']);
    $password_form = trim($_POST['password']); // Renamed to avoid conflict with db password variable
    $confirm_password = trim($_POST['confirm_password']);

    // 2. Validate the inputs.
    if (empty($email) || empty($whatsapp) || empty($password_form) || empty($confirm_password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: register.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: register.php");
        exit();
    }

    if ($password_form !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: register.php");
        exit();
    }
    
    // It's a good practice to enforce a minimum password length.
    if (strlen($password_form) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters long.";
        header("Location: register.php");
        exit();
    }

    // 3. Establish database connection.
    $conn = new mysqli($servername, $username, $password_db, $dbname);

    // Check connection
    if ($conn->connect_error) {
        // Don't show detailed error to user. Log it instead for debugging.
        error_log("Connection failed: " . $conn->connect_error);
        $_SESSION['error'] = "An internal error occurred. Please try again later.";
        header("Location: register.php");
        exit();
    }

    // 4. Check if the user (email) already exists in the database.
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "An account with this email already exists.";
        $stmt->close();
        $conn->close();
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // 5. Hash the password for security.
    $hashed_password = password_hash($password_form, PASSWORD_DEFAULT);

    // 6. Insert the new user into the database.
    $sql_insert = "INSERT INTO users (email, whatsapp, password) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("sss", $email, $whatsapp, $hashed_password);

    if ($stmt_insert->execute()) {
        // Registration successful.
        $_SESSION['success'] = "Registration successful! You can now log in.";
        $stmt_insert->close();
        $conn->close();
        header("Location: login.php");
        exit();
    } else {
        // Handle insertion error.
        error_log("Error inserting user: " . $stmt_insert->error);
        $_SESSION['error'] = "An error occurred during registration. Please try again.";
        $stmt_insert->close();
        $conn->close();
        header("Location: register.php");
        exit();
    }

} else {
    // If the page is accessed directly without a POST request, redirect to the registration page.
    header("Location: register.php");
    exit();
}
?>

