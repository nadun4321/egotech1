<?php 
include 'navigation.php'; 

$questions = [
    "What does SDLC stand for?", "Which diagram represents system structure?", "What does API stand for?", 
    "Which UML diagram models software components?", "What does ERD stand for?", "Which document defines software architecture?", 
    "What does MVC stand for?", "Which design principle focuses on modularity?", "Which design pattern ensures a single class instance?", 
    "What does SOA stand for?", "Which principle states 'Open for extension, closed for modification'?", 
    "What does REST stand for in web services?", "Which architecture style follows client-server interactions?", 
    "Which document captures system constraints?", "What does DFD stand for?", "Which architecture is used for microservices?", 
    "Which principle promotes separation of concerns?", "What does CQRS stand for?", "Which principle focuses on minimizing dependencies?", 
    "What does UML stand for?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Solution Design</b></h3></header>
        <main>
            <section><h2>Part 4 - Solution Design Test</h2><br></section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="solution_design_test_result.php">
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
