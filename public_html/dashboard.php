<?php
session_start();

// Protect this page: If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Retrieve user data from session variables
$user_id = $_SESSION['user_id'];
$user_email = htmlspecialchars($_SESSION['email']);

// Database connection settings
$servername = "localhost";
$username = "egotechw_user";
$password_db = "F132Randiwela#";
$dbname = "egotechw_jobs";

// Create connection
$db = new mysqli($servername, $username, $password_db, $dbname);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Prepare statement to get balance for logged-in user
$stmt = $db->prepare("SELECT balance FROM user_balance WHERE user_id = ?");
if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($db->error));
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    die("Execute failed: " . htmlspecialchars($stmt->error));
}

$stmt->bind_result($balance);
$stmt->fetch();
$stmt->close();
$db->close();

require_once 'includes/head.php';
?>

<main class="container my-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold">
                Welcome, <span class="text-primary"><?= $user_email; ?></span>
            </h2>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="alert alert-info fs-5 p-2 m-0 text-center">
                <strong>Balance:</strong> $<?= number_format($balance ?? 0, 4); ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100 d-flex flex-column">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Copy egotechworld.com Link & Paste </h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="mb-4">
                        <h6 class="fw-bold text-center mb-3">Sponsored Content</h6>
                        <div class="card text-center p-3 mb-4 border-0">
                            <ins class="adsbygoogle"
                                 style="display:block"
                                 data-ad-client="ca-pub-3416474107962121"
                                 data-ad-slot="9600406816"
                                 data-ad-format="auto"
                                 data-full-width-responsive="true"></ins>
                            <script>
                                (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>
                    </div>
                    <div class="mt-auto">
                        <form method="post" action="submit_task.php" enctype="multipart/form-data" id="submitTaskForm">
                            <div class="mb-3">
                                <label for="link" class="form-label">EgoTECH Link</label>
                                <input type="url" class="form-control" id="link" name="link" placeholder="Enter the link you shared" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg">Submit Task</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
    <div class="card shadow-sm h-100 d-flex flex-column">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">How to Earn</h5>
        </div>
        <div class="card-body d-flex flex-column">
            <ol class="list-group list-group-numbered mb-4">
                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Share EgoTECH Link</div>
                        Use the buttons on the left to share our site on social media.
                    </div>
                    <span class="badge bg-success rounded-pill">$0.005</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Copy Your egotechworld.com URL</div>
                        After sharing, go to your social media profile, find the post, and copy its specific URL.
                    </div>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Submit for Review</div>
                        Paste the post URL into the submission box on the left and click "Submit Task".
                    </div>
                </li>
            </ol>
            
            <div class="card text-center p-3 mb-4 border-0">
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-3416474107962121"
         data-ad-slot="9600406816"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>
         (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
</div>

        </div>
        <div class="card-footer bg-light">
            <p class="mb-0 text-muted small">
                <strong>Note:</strong> Earnings are credited after your submission is reviewed and approved.
            </p>
        </div>
    </div>
</div>
    </div>
    
    <div class="alert alert-warning">
        <h5>💡 How this helps you & EgoTECH</h5>
        <p class="mb-0">
            By completing these tasks, you not only earn rewards but also help us reach a wider audience. Every link shared, student referred, or video created increases our visibility, bringing more members and opportunities for everyone. It’s a win-win—you earn, and EgoTECH grows!
        </p>
    </div>

    <div class="row g-4 mt-5">
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-journal-bookmark-fill text-primary" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title fw-bold mt-2">My Courses</h5>
                        <p class="card-text text-muted">View and manage all the courses you are enrolled in.</p>
                    </div>
                    <a href="courses.php" class="btn btn-primary mt-3">Browse Courses</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-person-fill-gear text-primary" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title fw-bold mt-2">Profile Settings</h5>
                        <p class="card-text text-muted">Update your email, password, and personal information.</p>
                    </div>
                    <a href="profile.php" class="btn btn-outline-secondary mt-3">Edit Profile</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm text-center">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-box-arrow-right text-danger" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title fw-bold mt-2">Logout</h5>
                        <p class="card-text text-muted">Securely sign out of your EgoTECH account.</p>
                    </div>
                    <a href="logout.php" class="btn btn-danger mt-3">Sign Out</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require_once 'includes/footer.php';
?>