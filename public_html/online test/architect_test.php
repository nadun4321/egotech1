<?php 

include 'navigation.php'; 


$questions = [
    "What is the brain of the computer?", "Which memory is volatile?", 
    "What is the smallest unit of data in a computer?", "What is the full form of ALU?", 
    "What does CPU stand for?", "Which type of memory is the fastest?", 
    "Which unit controls data flow in the CPU?", "What is the binary representation of 2?", 
    "Which unit performs calculations in the CPU?", "What does ROM stand for?", 
    "What does RAM stand for?", "What is the default base of binary numbers?", 
    "What does 'RISC' stand for?", "What does 'CISC' stand for?", 
    "What is used to measure CPU speed?", "Which bus transfers data between CPU and memory?", 
    "What does DMA stand for?", "What does BIOS stand for?", 
    "What does GPU stand for?", "What is the binary equivalent of decimal 10?", 
    "What is the purpose of a heat sink in a computer?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Computer Architecture</b></h3></header>
        <main>
            <section><h2>Part 1 - Computer Architecture</h2><br></section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="architect_results.php">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="mb-3">
                            <label class="form-label"><b><?= ($index + 1) . ". " . $question; ?></b></label>
                            <input type="text" name="q<?= $index; ?>" class="form-control" required>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit Answers</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
