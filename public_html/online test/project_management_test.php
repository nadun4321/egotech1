<?php 
include 'navigation.php'; 

$questions = [
    "What does PM stand for in project management?",
    "Which methodology uses sprints and iterations?",
    "What is the first phase of the project lifecycle?",
    "Which document defines project scope, objectives, and deliverables?",
    "What does WBS stand for?",
    "Which tool is used to visualize project timelines?",
    "What does KPI stand for?",
    "Which project management framework uses Kanban boards?",
    "What does CPM stand for in scheduling?",
    "Which methodology follows a sequential process from planning to delivery?",
    "What does RACI stand for?",
    "What is the final phase of the project lifecycle?",
    "Which role is responsible for overall project success?",
    "What does PERT stand for?",
    "Which risk analysis technique involves likelihood and impact assessment?",
    "What does SLA stand for?",
    "Which methodology is known for continuous delivery and flexibility?",
    "What tool is commonly used to manage tasks in Agile projects?",
    "What does RAID stand for in project management?",
    "Which term refers to unauthorized changes to project scope?"
];
?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header>
            <h3><b>EgoTECH Certification - Project Management Test</b></h3>
        </header>
        <main>
            <section>
                <h2>Part 5 - Project Management Test</h2>
                <br>
            </section>
            
            <div class="card p-4 bg-warning">
                <form method="post" action="project_management_results.php">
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
