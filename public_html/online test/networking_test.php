<?php 
include 'navigation.php'; 

$questions = [
    "What does IP stand for?",
    "Which protocol is used for web browsing?",
    "What is the default port number for HTTP?",
    "What does DNS stand for?",
    "Which protocol is used for sending emails?",
    "Which protocol is used to receive emails via a mail server?",
    "What is the full form of LAN?",
    "Which device connects multiple networks together?",
    "What type of network covers a small geographic area?",
    "Which network topology has a central node?",
    "What does VPN stand for?",
    "Which protocol is used for secure web browsing?",
    "What is the default subnet mask for a Class C network?",
    "Which layer of the OSI model deals with routing?",
    "What type of IP address is assigned dynamically?",
    "Which protocol translates domain names into IP addresses?",
    "What does MAC stand for in networking?",
    "Which device is used to extend a network by repeating signals?",
    "What is the maximum length of a Cat5e Ethernet cable?",
    "Which protocol is used to transfer files over the internet?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header>
            <h3><b>EgoTECH Certification - Networking Test</b></h3>
        </header>
        <main>
            <section>
                <h2>Part 4 - Networking Test</h2>
                <br>
            </section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="networking_results.php">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="mb-3">
                            <label class="form-label"><b><?php echo ($index + 1) . ". " . $question; ?></b></label>
                            <input type="text" name="q<?php echo $index; ?>" class="form-control" required>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="text-center">
                        <input type="submit" value="Submit" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
