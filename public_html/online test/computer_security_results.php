<?php
include 'navigation.php';
include 'db_connection.php'; 

// Define correct answers for Computer Security Test
$correct_answers = [
    "Encryption", "HTTPS", "Phishing", "VPN", "JavaScript",
    "Worm", "Ransomware", "Biometric", "AES", "Firewall",
    "MITM", "443", "Hacking", "NIST", "DDoS",
    "EvilTwin", "SMTP", "ZeroDay", "RBAC", "Authentication"
];

$score = 0;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Calculate the user's score
    foreach ($correct_answers as $index => $answer) {
        if (isset($_POST["q$index"]) && strcasecmp(trim($_POST["q$index"]), trim($answer)) == 0) {
            $score++;
        }
    }

    $message = "";

}
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Computer Security Results</b></h3></header>
        <main>
            <section>
                <h2>Your Score: <?= $score; ?>/20</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
        
                
            <form method="post" action="process_test.php"> 
                    <input type="hidden" name="test_id" value="t7">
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
                    <a href="computer_security_test.php" class="btn btn-secondary">Retake Test</a>
                </div>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
