<?php
include 'navigation.php';

$questions = [
    // PHP Questions
    "What is the full form of PHP?",
    "Which symbol is used for comments in PHP?",
    "What does SQL stand for?",
    "What function is used to output text in PHP?",
    "Which loop is used to iterate over an array in PHP?",

    // JavaScript Questions
    "Which keyword is used to declare a variable in JavaScript?",
    "Which tag is used to write JavaScript inside HTML?",
    "Which function is used to display output in JavaScript?",
    "Which operator is used to compare values in JavaScript?",
    "Which function is used to parse a string into an integer in JavaScript?",

    // Python Questions
    "Which keyword is used to define a function in Python?",
    "Which data type stores multiple values in a single variable?",
    "Which function is used to display output in Python?",
    "What is the default file extension for Python files?",
    "Which symbol is used for single-line comments in Python?",

    // General Programming
    "What does OOP stand for?",
    "Which keyword is used to define a class in most programming languages?",
    "What is the process of finding and fixing errors in code called?",
    "Which data structure uses LIFO order?",
    "What is the term for a reusable block of code?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header>
            <h3><b>EgoTECH Certification - Programming</b></h3>
        </header>
        <main>
            <section>
                <h2>Part 2 - Programming Test</h2><br>
            </section>

            <div class="card p-4 bg-warning">
                <form method="post" action="programming_results.php">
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