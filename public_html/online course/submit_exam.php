<?php
// Define correct answers (key: question number, value: correct answer)
$correctAnswers = [
    "q1" => "CPU",
    "q2" => "RAM",
    "q3" => "Bit",
    "q4" => "Arithmetic Logic Unit",
    "q5" => "Central Processing Unit",
    "q6" => "Cache",
    "q7" => "Control Unit",
    "q8" => "10",
    "q9" => "ALU",
    "q10" => "Read-Only Memory",
    "q11" => "Random Access Memory",
    "q12" => "2",
    "q13" => "Reduced Instruction Set Computer",
    "q14" => "Complex Instruction Set Computer",
    "q15" => "Hertz",
    "q16" => "Data Bus",
    "q17" => "Direct Memory Access",
    "q18" => "Basic Input Output System",
    "q19" => "Graphics Processing Unit",
    "q20" => "1010",
    // Continue for all 40 questions
    "q40" => "Cooling"
];

// Initialize score
$score = 0;

// Loop through submitted answers and compare with correct answers
foreach ($_POST as $question => $answer) {
    if (isset($correctAnswers[$question]) && strtolower(trim($answer)) === strtolower($correctAnswers[$question])) {
        $score++;
    }
}

// Total number of questions
$totalQuestions = count($correctAnswers);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Exam Results</h1>
        <div class="alert alert-primary" role="alert">
            You scored <strong><?php echo $score; ?></strong> out of <strong><?php echo $totalQuestions; ?></strong>.
        </div>
        <a href="index.html" class="btn btn-primary">Back to Exam</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
