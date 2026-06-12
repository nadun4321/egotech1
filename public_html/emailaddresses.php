<?php
// Database connection
include 'includes/db.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize variables
$searchITSkills = '';
$searchCountry = '';
$query = "SELECT * FROM job_applications WHERE 1=1";

// Check for search inputs
if (!empty($_GET['it_skills'])) {
    $searchITSkills = filter_input(INPUT_GET, 'it_skills', FILTER_SANITIZE_STRING);
    $query .= " AND it_skills LIKE :it_skills";
}

if (!empty($_GET['country'])) {
    $searchCountry = filter_input(INPUT_GET, 'country', FILTER_SANITIZE_STRING);
    $query .= " AND country LIKE :country";
}
$query .= " ORDER BY created_at DESC";

// Prepare query and bind parameters
$stmt = $pdo->prepare($query);

if (!empty($searchITSkills)) {
    $stmt->bindValue(':it_skills', '%' . $searchITSkills . '%');
}

if (!empty($searchCountry)) {
    $stmt->bindValue(':country', '%' . $searchCountry . '%');
}

$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/head.php'; ?>
    <div class="container my-5">
        <h3 class="text-center">Submitted Applications</h3>



        <!-- Comma-separated Emails -->
        <?php if (!empty($applications)): ?>
            <div class="mt-4 p-3 bg-light rounded">
                <h4 class="mb-3">Emails:</h4>
                <?php
                $emails = array_column($applications, 'email');
                $safeEmails = array_map(function($email) {
                    return htmlspecialchars($email);
                }, $emails);
                echo implode(', ', $safeEmails);
                ?>
            </div>
        <?php else: ?>
            <p class="text-center mt-4">No applications found.</p>
        <?php endif; ?>
    </div>
<?php include 'includes/footer.php'; ?>