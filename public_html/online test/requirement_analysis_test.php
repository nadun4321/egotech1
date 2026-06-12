<?php 
ob_start(); // Start output buffering to prevent header issues
session_start(); // Start the session to store answers

include 'navigation.php'; 

// Define the questions
$questions = [
    "What does BRD stand for in requirement analysis?", "Which document defines functional and non-functional requirements?", 
    "What does SRS stand for?", "Which technique gathers user needs through discussions?", 
    "What does MoSCoW stand for in prioritization?", "Which diagram visually represents system processes?", 
    "What does FRD stand for?", "Which term describes unspoken customer needs?", 
    "Which model represents requirements as user stories?", "What does RTM stand for in requirement analysis?", 
    "Which requirement type specifies security needs?", "Which tool is used for requirement tracking?", 
    "What does UML stand for?", "What is the process of ensuring requirements are met?", 
    "Which document lists all system features and functions?", "What does GAP analysis identify?", 
    "Which document records changes in requirements?", "What is a common challenge in requirement gathering?", 
    "Which document confirms stakeholder approval?", "Which phase follows requirement analysis in SDLC?"
];

// Check if form is submitted and store answers in session
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['requirement_analysis_answers'] = $_POST; // Store answers in session
    header("Location: requirement_analysis_test_result.php"); // Redirect to result page
    exit(); // Ensure no further code is executed after redirection
}
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Requirement Analysis</b></h3></header>
        <main>
            <section><h2>Part 6 - Requirement Analysis Test</h2><br></section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"> <!-- Ensuring secure submission -->
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="mb-3">
                            <label class="form-label"><b><?= ($index + 1) . ". " . $question; ?></b></label>
                            <input type="text" name="q<?= $index; ?>" class="form-control" required>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>

<?php
ob_end_flush(); // Flush the output buffer to prevent header issues
?>
