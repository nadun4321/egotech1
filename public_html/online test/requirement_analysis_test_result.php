<?php 
session_start(); // Start session to retrieve answers
include 'navigation.php';
include 'db_connection.php'; 

// Ensure session contains answers before proceeding
if (!isset($_SESSION['requirement_analysis_answers']) || empty($_SESSION['requirement_analysis_answers'])) {
    die("Error: No test answers found. Please <a href='requirement_analysis_test.php'>take the test again</a>.");
}

// Define correct answers for Requirement Analysis Test
$correct_answers = [
    "BRD", "SRS", "Interview", "MoSCoW", "DFD",
    "FRD", "Implicit", "User Stories", "RTM", "Security",
    "Traceability", "UML", "Validation", "Feature List", "GAP Analysis",
    "Change Log", "Communication", "Stakeholder", "Approval", "Design"
];

$user_answers = $_SESSION['requirement_analysis_answers'];
$score = 0;

// Calculate the user's score
foreach ($correct_answers as $index => $answer) {
    if (isset($user_answers["q$index"]) && strcasecmp(trim($user_answers["q$index"]), $answer) == 0) {
        $score++;
    }
}

$message = "";

// Include form with hidden test ID
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Requirement Analysis Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <?php if (!empty($message)) echo "<p class='alert alert-success'>$message</p>"; ?>
                
                <!-- Updated form with email, phone, and hidden test_id -->
                <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t6">
                    <input type="hidden" name="marks" value="<?= $score; ?>">  

                    <div class="mb-3">
                        <label class="form-label"><b>Enter Email</b></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Contact Number</b></label>
                        <input type="text" name="phone" class="form-control" required pattern="[0-9]{10,15}" title="Enter a valid phone number (10-15 digits)">
                    </div>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Save Score</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="requirement_analysis_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>


