<?php
ob_start(); // Start output buffering to prevent header issues
session_start();
include 'navigation.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['business_analysis_answers'] = $_POST;
    header("Location: business_analysis_results.php");
    exit();
}

$questions = [
    "What does BA stand for in business analysis?",
    "Which document defines business goals and needs?",
    "What does SWOT stand for?",
    "Which model represents business processes?",
    "What does BPMN stand for?",
    "Which document captures business rules?",
    "What is the primary role of a business analyst?",
    "Which tool is used for business data visualization?",
    "What does ROI stand for?",
    "Which methodology uses iterative development?",
    "What is the term for comparing competitors' performance?",
    "Which document records stakeholder feedback?",
    "What does KPI stand for?",
    "Which analysis identifies business strengths and weaknesses?",
    "Which tool is used to define stakeholder influence?",
    "What does PESTLE stand for?",
    "Which diagram is used to map workflows?",
    "What is a key deliverable of business analysis?",
    "Which framework is used for business process optimization?",
    "What does MVP stand for in business strategy?"
];

ob_end_flush(); // Flush output buffer
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header>
            <h3><b>EgoTECH Certification - Business Analysis Test</b></h3>
        </header>
        <main>
            <section>
                <h2>Business Analysis Knowledge Test</h2>
                <br>
            </section>
            
            <div class="card p-4 bg-warning">
                <form method="post">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="mb-3">
                            <label class="form-label"><b><?php echo ($index + 1) . ". " . $question; ?></b></label>
                            <input type="text" name="q<?php echo $index; ?>" class="form-control" required>
                        </div>
                    <?php endforeach; ?>
                    <br>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Submit Answers</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
