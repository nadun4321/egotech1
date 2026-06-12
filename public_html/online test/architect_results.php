<?php  
include 'navigation.php'; 
include 'db_connection.php'; 

// Define correct answers
$correct_answers = [
    "CPU", "RAM", "Bit", "Arithmetic Logic Unit", "Central Processing Unit", 
    "Cache", "Control Unit", "10", "Arithmetic Logic Unit", "Read-Only Memory", 
    "Random Access Memory", "2", "Reduced Instruction Set Computer", "Complex Instruction Set Computer", 
    "GHz", "Data Bus", "Direct Memory Access", "Basic Input Output System", 
    "Graphics Processing Unit", "1010"
];

// Get user responses
$user_answers = $_POST ?? [];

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
        <header><h3><b>EgoTECH Certification - Computer Architecture Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <?php if (!empty($message)) echo "<p class='alert alert-success'>$message</p>"; ?>
                
                <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t1">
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
                    <a href="architect_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>

