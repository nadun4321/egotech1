<?php 
include 'navigation.php'; 
include 'db_connection.php';  // Database connection

// Define correct answers for UML Test
$correct_answers = [
    "Unified Modeling Language", "Class Diagram", "Sequence Diagram", "Use Case Diagram", "State Diagram",
    "Activity Diagram", "Component Diagram", "Collaboration Diagram", "Class", "Deployment Diagram",
    "Arrow", "Sequence Diagram", "BPMN", "Blueprint", "Object",
    "State Diagram", "Interaction Diagram", "Component Diagram", "ERD", "Use Case"
];

// Initialize the score
$score = 0;

// Calculate the user's score based on form submission
foreach ($correct_answers as $index => $answer) {
    if (isset($_POST["q$index"]) && strcasecmp(trim($_POST["q$index"]), $answer) == 0) {
        $score++;
    }
}

$message = "";

// Handle form submission and save score to database
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = trim($_POST["email"]);

    // Validate email format
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO scores (email, score, test_name) VALUES (?, ?, 'UML')");
        $stmt->bind_param("si", $email, $score);

        if ($stmt->execute()) {
            $message = "Your score has been saved successfully!";
        } else {
            $message = "Error saving score. Please try again.";
        }
        $stmt->close();
    } else {
        $message = "Invalid email format.";
    }
}
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - UML Test Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <?php if (!empty($message)) echo "<p class='alert alert-success'>$message</p>"; ?>
                <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t3">
                    <input type="hidden" name="marks" value="<?= $score; ?>">  

                    <div class="mb-3">
                        <label class="form-label"><b>Enter Email</b></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Contact Number</b></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Save Score</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="uml_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
