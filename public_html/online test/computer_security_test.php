<?php
include 'navigation.php'; 

$questions = [
    "What is the process of converting data into a secure format?",
    "Which protocol ensures secure communication over the web?",
    "What is a common type of cyber attack that tricks users into revealing information?",
    "Which network technology is used for securely connecting to remote networks?",
    "Which scripting language is commonly used in web security exploits?",
    "What type of malware replicates itself and spreads?",
    "What malware locks or encrypts files and demands payment?",
    "Which authentication method uses fingerprints or facial recognition?",
    "Which encryption standard is widely used for securing sensitive data?",
    "Which network security system monitors and controls incoming traffic?",
    "Which cyber attack involves intercepting communication between two parties?",
    "Which port number is used for HTTPS?",
    "What term refers to unauthorized access to or manipulation of a system?",
    "Which organization provides security frameworks like NIST?",
    "What type of attack floods a system with traffic to cause disruption?",
    "What is the term for setting up a fake Wi-Fi hotspot to steal user data?",
    "Which email protocol is commonly exploited for phishing attacks?",
    "What is an undiscovered software vulnerability exploited by hackers?",
    "Which security model assigns permissions based on roles?",
    "Which term refers to the process of verifying a user's identity?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Computer Security Test</b></h3></header>
        <main>
            <section>
                <h2>Computer Security Knowledge Test</h2>
                <br>
            </section>

            <div class="card p-4 bg-warning">
                <form method="post" action="computer_security_results.php">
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
