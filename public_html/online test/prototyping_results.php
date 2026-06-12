<?php 
include 'navigation.php'; 
include 'db_connection.php'; 


// Define correct answers for Prototyping Test
$correct_answers = [
    "UI", "UX", "Figma", "Wireframe", "Bootstrap",
    "HTML", "Usability Testing", "MVP", "Sketch", "Design",
    "CSS", "Accessibility", "A/B Testing", "PNG", "Mockup",
    "Agile", "User Feedback", "Responsive", "PWA", "RGB"
];


$score = 0;

// Calculate the user's score
foreach ($correct_answers as $index => $answer) {
    if (isset($user_answers["q$index"]) && strcasecmp(trim($user_answers["q$index"]), $answer) == 0) {
        $score++;
    }
}

$message = "";

// Handle form submission and save score to database
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"])) {
    $email = trim($_POST["email"]);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO scores (email, score, test_name) VALUES (?, ?, 'Prototyping')");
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
        <header><h3><b>EgoTECH Certification - Prototyping Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <?php if (!empty($message)) echo "<p class='alert alert-success'>$message</p>"; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label"><b>Enter your email to save your score:</b></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Save Score</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="prototyping_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
