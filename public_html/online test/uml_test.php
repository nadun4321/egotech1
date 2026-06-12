<?php 
include 'navigation.php'; 

$questions = [
    "What does UML stand for?", "Which UML diagram represents system structure?", 
    "Which UML diagram represents object interactions?", "What is the primary UML diagram for use cases?", 
    "Which diagram shows object states over time?", "Which UML diagram is used to model activities?", 
    "Which diagram represents the internal structure of a class?", "What type of UML diagram shows object collaborations?", 
    "What UML element represents an entity with attributes and behaviors?", "Which UML diagram is used for system deployment?", 
    "Which symbol represents inheritance in UML?", "What UML diagram shows the sequence of messages?", 
    "Which UML diagram models business processes?", "What UML element represents a blueprint for creating objects?", 
    "What UML concept represents a real-world entity?", "Which UML diagram shows the transition between states?", 
    "What UML diagram represents system interactions?", "Which UML diagram shows software component organization?", 
    "What type of UML diagram models database structures?", "Which UML diagram represents user interactions with the system?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification - Software Development</b></h3></header>
        <main>
            <section><h2>Part 3 - UML Test</h2><br></section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="uml_test_result.php">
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
