<?php 
session_start(); // Start session
include 'navigation.php';
include 'db_connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Define correct answers for Programming Test
    $correct_answers = [
        "PHP", "//", "SQL", "echo", "foreach",
        ".php", "mysqli_connect", "POST", "function", ".",
        "var", "script", "def", "list", "print",
        "for", ".py", "#", "len", "try"
    ];

    $score = 0;

    // Loop through answers and check if user answers match
    foreach ($correct_answers as $index => $answer) {
        if (isset($_POST["q$index"]) && strcasecmp(trim($_POST["q$index"]), $answer) == 0) {
            $score++;
        }
    }

    // Save score in session for potential future use or redirection
    $_SESSION['score'] = $score;
    $_SESSION['total'] = count($correct_answers);  // Optional: Total questions for display

    // Handle form submission and save score to database
    $message = "";
    if (isset($_POST["email"])) {
        $email = trim($_POST["email"]);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $conn->prepare("INSERT INTO scores (email, score, test_name) VALUES (?, ?, 'Programming')");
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
}
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Programming Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/<?= $_SESSION['total']; ?></h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                
                <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t2">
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
                    <a href="programming_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
