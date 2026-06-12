<?php
session_start();

// Protect this page: If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include the header file for consistent layout
require_once 'includes/head.php'; 

// Initialize variables for messages and status
$message = "";
$status = "danger"; // Default to error status

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Retrieve user ID from session and sanitize the submitted link
    $user_id = $_SESSION['user_id'];
    $submitted_link = isset($_POST['link']) ? trim($_POST['link']) : '';

    // 2. Validate the link pattern
    $required_pattern = 'https://egotechworld.com/';
    if (strpos($submitted_link, $required_pattern) === 0) {
        
        // --- Database Interaction ---
        $servername = "localhost";
        $username = "egotechw_user";
        $password_db = "F132Randiwela#";
        $dbname = "egotechw_jobs";

        // Create connection
        $db = new mysqli($servername, $username, $password_db, $dbname);

        // Check connection
        if ($db->connect_error) {
            $message = "Database connection failed. Please try again later.";
        } else {
            $amount_to_add = 0.005;

            // 3. Prepare a robust query to INSERT or UPDATE the user's balance
            // This query atomically handles both new and existing users in user_balance.
            // NOTE: This requires the 'user_id' column to have a UNIQUE index.
            $stmt = $db->prepare(
                "INSERT INTO user_balance (user_id, balance) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE balance = balance + ?"
            );

            if ($stmt) {
                $stmt->bind_param("idd", $user_id, $amount_to_add, $amount_to_add);

                if ($stmt->execute()) {
                    // 4. Success Case
                    $status = "success";
                    $message = "Task submitted successfully! Your balance has been updated by <strong>$" . number_format($amount_to_add, 4) . "</strong>.";
                } else {
                    $message = "Error updating your balance. Please try again.";
                }
                $stmt->close();
            } else {
                $message = "An error occurred with the database query.";
            }
            $db->close();
        }
    } else {
        // Link validation failed
        $message = "Invalid link submitted. Please ensure your link starts with <strong>'https://egotechworld.com/'</strong>.";
    }
} else {
    // Handle cases where the page is accessed directly without POST data
    $message = "No task was submitted. Please submit from the dashboard.";
}
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    
                    <div class="alert alert-<?= htmlspecialchars($status); ?>" role="alert">
                        <?= $message; ?>
                    </div>

                    <?php if ($status === 'success'): ?>
                        <h4 class="mt-4 mb-3">Share EgoTECH World!</h4>
                        <p>Help us grow by sharing our platform with your friends and network.</p>
                        
                        <?php
                            $urlToShare = 'https://egotechworld.com';
                            $encodedUrl = urlencode($urlToShare);
                            $shareText = urlencode('Check out EgoTECH World for great courses and earning opportunities!');
                            $shareTitle = urlencode('EgoTECH World');
                        ?>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                             <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl; ?>" target="_blank" class="btn btn-primary btn-lg flex-fill">
                                <i class="bi bi-facebook"></i> Share on Facebook
                            </a>
                            <a href="https://api.whatsapp.com/send?text=<?= $shareText; ?>" target="_blank" class="btn btn-success btn-lg flex-fill">
                                <i class="bi bi-whatsapp"></i> Share on WhatsApp
                            </a>
                             <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= $encodedUrl; ?>&title=<?= $shareTitle; ?>&summary=<?= $shareText; ?>" target="_blank" class="btn btn-info btn-lg flex-fill">
                                <i class="bi bi-linkedin"></i> Share on LinkedIn
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="mt-5">
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php
// Include the footer file
require_once 'includes/footer.php';
?>