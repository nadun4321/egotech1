<?php

// --- Answer Key ---
// This array holds all the correct answers for the 60 questions.
$correct_answers = [
    'q1' => 'c', 'q2' => 'b', 'q3' => 'b', 'q4' => 'b', 'q5' => 'b',
    'q6' => 'c', 'q7' => 'c', 'q8' => 'b', 'q9' => 'c', 'q10' => 'a',
    'q11' => 'b', 'q12' => 'b', 'q13' => 'b', 'q14' => 'b', 'q15' => 'c',
    'q16' => 'd', 'q17' => 'c', 'q18' => 'b', 'q19' => 'a', 'q20' => 'c',
    'q21' => 'b', 'q22' => 'c', 'q23' => 'c', 'q24' => 'b', 'q25' => 'c',
    'q26' => 'b', 'q27' => 'c', 'q28' => 'b', 'q29' => 'd', 'q30' => 'a',
    'q31' => 'c', 'q32' => 'a', 'q33' => 'b', 'q34' => 'c', 'q35' => 'b',
    'q36' => 'b', 'q37' => 'b', 'q38' => 'c', 'q39' => 'c', 'q40' => 'b',
    'q41' => 'c', 'q42' => 'a', 'q43' => 'd', 'q44' => 'c', 'q45' => 'a',
    'q46' => 'c', 'q47' => 'b', 'q48' => 'c', 'q49' => 'c', 'q50' => 'c',
    'q51' => 'a', 'q52' => 'c', 'q53' => 'd', 'q54' => 'c', 'q55' => 'c',
    'q56' => 'c', 'q57' => 'b', 'q58' => 'a', 'q59' => 'c', 'q60' => 'b'
];

$score = 0;
$total_questions = 60;
$user_email = "Not provided";

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Safely get the user's email
    if (isset($_POST['email'])) {
        $user_email = htmlspecialchars($_POST['email']);
    }

    // Loop through each question to check the answer
    foreach ($correct_answers as $question => $correct_answer) {
        // Check if the user answered this question
        if (isset($_POST[$question])) {
            // If the user's answer matches the correct answer, increment the score
            if ($_POST[$question] == $correct_answer) {
                $score++;
            }
        }
    }
} else {
    // If the page is accessed directly without submitting the form, redirect to the quiz
    header("Location: quiz.html");
    exit();
}

// Calculate the percentage
$percentage = ($score / $total_questions) * 100;

// Determine a feedback message based on the score
$feedback_message = "";
if ($percentage >= 90) {
    $feedback_message = "🎉 Excellent! You have an amazing knowledge of EgoTECH World.";
} elseif ($percentage >= 75) {
    $feedback_message = "👍 Great job! You know the site very well.";
} elseif ($percentage >= 50) {
    $feedback_message = "🙂 Good effort! There's a little more to explore on the site.";
} else {
    $feedback_message = "🤔 Keep exploring! Visit egotechworld.com again to learn more.";
}

// Prepare the subject and body for the mailto link
$mail_subject = "EgoTECH Quiz Score: " . urlencode($user_email);
$mail_body = "Hello EgoTECH World,\n\nI have completed the quiz.\n\nEmail: " . $user_email . "\nScore: " . $score . " out of " . $total_questions . "\nPercentage: " . round($percentage, 2) . "%\n\nThank you!";
$mail_body_encoded = urlencode($mail_body);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Quiz Results - EgoTECH World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <script
      async
      src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121"
      crossorigin="anonymous"
    ></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .results-container {
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container results-container py-5">
    <div class="card shadow-lg text-center">
        <div class="card-header bg-dark text-white">
            <h1 class="h3 mb-0">Your Quiz Results</h1>
        </div>
        <div class="card-body p-4">
            <h2 class="h5 card-title text-muted">Results for: <strong><?php echo $user_email; ?></strong></h2>
            <hr>
            <p class="display-4 fw-bold"><?php echo $score; ?> / <?php echo $total_questions; ?></p>
            <p class="lead">You answered <strong><?php echo round($percentage, 2); ?>%</strong> of the questions correctly.</p>
            <div class="alert alert-info mt-4">
                <?php echo $feedback_message; ?>
            </div>

            <div class="d-grid gap-2 mt-4">
                 <a href="mailto:contact@egotechworld.com?subject=<?php echo $mail_subject; ?>&body=<?php echo $mail_body_encoded; ?>" class="btn btn-success btn-lg">
                    <i class="bi bi-envelope-fill me-2"></i> Send My Marks to EgoTECH
                </a>
                
                <a href="quiz.html" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-arrow-repeat me-2"></i> Try Again
                </a>
            </div>
        </div>
        <div class="card-footer text-muted">
            Thank you for participating!
        </div>
    </div>
</div>

<footer class="text-center mt-5 mb-4 small text-muted">
    <p>&copy; <?php echo date("Y"); ?> EgoTECH. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>