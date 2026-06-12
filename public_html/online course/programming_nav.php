<div class="container my-5">
    <!-- Horizontal Navigation Bar -->
    <nav class="nav nav-pills justify-content-center bg-light shadow-sm p-3 rounded">
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_intro.php') ? 'active' : ''; ?>" href="programming_intro.php">
            <i class="bi bi-book-fill me-2"></i>1 Introduction
        </a>
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_variables.php') ? 'active' : ''; ?>" href="programming_variables.php">
            <i class="bi bi-boxes me-2"></i>2 Variables
        </a>
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_datatypes.php') ? 'active' : ''; ?>" href="programming_datatypes.php">
            <i class="bi bi-grid-3x3-gap me-2"></i>3 Data Types
        </a>
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_control.php') ? 'active' : ''; ?>" href="programming_control.php">
            <i class="bi bi-toggle-on me-2"></i>4 Control Structures
        </a>
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_functions.php') ? 'active' : ''; ?>" href="programming_functions.php">
            <i class="bi bi-lightbulb-fill me-2"></i>5 Functions
        </a>
        <a class="nav-link d-flex align-items-center text-dark fw-bold <?php echo ($current_page == 'programming_oop.php') ? 'active' : ''; ?>" href="programming_oop.php">
            <i class="bi bi-diagram-3 me-2"></i>6 OOP
        </a>
    </nav>
</div>
