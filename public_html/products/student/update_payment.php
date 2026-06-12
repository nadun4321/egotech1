<?php
// update_payment.php
session_start();

// Check if the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['month']) && isset($_GET['status'])) {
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

    $student_id = $_GET['id'];
    $month = $_GET['month'];
    $status = $_GET['status']; // 'Approved' or 'Rejected'

    // Validate status
    if ($status !== 'Approved' && $status !== 'Rejected') {
        header("Location: admin_dashboard.php");
        exit();
    }

    $status_col = 'payment_' . $month;

    // If payment is rejected, we should also clear the proof path so the student can re-upload.
    if ($status === 'Rejected') {
        $proof_col = 'payment_proof_' . $month;
        $stmt = $conn->prepare("UPDATE students SET $status_col = ?, $proof_col = NULL WHERE id = ?");
        $stmt->bind_param("si", $status, $student_id);
    } else {
        $stmt = $conn->prepare("UPDATE students SET $status_col = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $student_id);
    }
    
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: admin_dashboard.php");
exit();
?>

