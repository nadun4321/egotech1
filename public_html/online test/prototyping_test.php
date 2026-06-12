<?php 
include 'navigation.php'; 

$questions = [
    "What does UI stand for?", "What does UX stand for?", "Which tool is commonly used for UI prototyping?",
    "What is the term for a rough digital representation of a UI?", "Which framework is used for rapid UI development?",
    "What does HTML stand for?", "Which technique allows testing prototypes with users?",
    "What does MVP stand for in product design?", "Which tool is used for wireframing?", "What does Figma specialize in?",
    "What does CSS stand for?", "Which UI principle focuses on user accessibility?",
    "Which technique validates UI usability?", "Which file format is commonly used for UI prototypes?",
    "What does A/B testing compare?", "Which method prioritizes user experience?",
    "What is the term for gathering user feedback on prototypes?", "Which UI principle focuses on responsiveness?",
    "What does PWA stand for?", "Which color model is used in digital design?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Prototyping</b></h3></header>
        <main>
            <section><h2>Part 7 - Prototyping Test</h2><br></section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="prototyping_results.php">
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
