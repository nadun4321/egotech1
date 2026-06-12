<?php 
include 'db_connection.php'; 


// Define correct answers for Solution Design Test
$correct_answers = [
    "SDLC", "Architecture", "API", "Component Diagram", "ERD",
    "Blueprint", "MVC", "Modularity", "Singleton", "SOA",
    "Open Closed", "REST", "Client Server", "Constraints", "DFD",
    "Microservices", "Separation of Concerns", "CQRS", "Decoupling", "UML"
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
        $stmt = $conn->prepare("INSERT INTO scores (email, score, test_name) VALUES (?, ?, 'Solution Design')");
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
        <header><h3><b>EgoTECH Certification - Solution Design Results</b></h3></header>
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
                    <a href="solution_design_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
