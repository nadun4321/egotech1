<?php 
session_start(); // Start session
include 'navigation.php';
include 'db_connection.php'; 

if (!isset($_SESSION['business_analysis_answers'])) {
    header("Location: business_analysis_test.php");
    exit();
}

// Define correct answers
$correct_answers = [
    "Stakeholder", "Use Case", "SWOT", "Business Model", "BPMN",
    "Requirements", "Process", "BPMN", "Feasibility", "Agile",
    "Scope", "Deliverable", "Scrum", "Brainstorming", "RACI",
    "Waterfall", "Risk", "Change Control", "Benchmarking", "KPI"
];

$user_answers = $_SESSION['business_analysis_answers'];
$score = 0;

// Calculate score
foreach ($correct_answers as $index => $answer) {
    if (isset($user_answers["q$index"]) && strcasecmp(trim($user_answers["q$index"]), trim($answer)) == 0) {
        $score++;
    }
}

$message = "";
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Business Analysis Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <?php if (!empty($message)) echo "<p class='alert alert-success'>$message</p>"; ?>
                
                <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t9">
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
                    <a href="business_analysis_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
