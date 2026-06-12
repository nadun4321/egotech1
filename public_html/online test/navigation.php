<?php
// Get the current page name dynamically
$current_page = basename($_SERVER['PHP_SELF']);
include 'head.php'; 
?>

<!-- Navigation Menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger bg-gradient shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand text-white fw-bold fs-4" href="online_cetificate.php">Tests</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'architect_test.php') ? 'active' : ''; ?>" href="architect_test.php">T1</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'programming_test.php') ? 'active' : ''; ?>" href="programming_test.php">T2</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'uml_test.php') ? 'active' : ''; ?>" href="uml_test.php">T3</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'networking_test.php') ? 'active' : ''; ?>" href="networking_test.php">T4</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'project_management_test.php') ? 'active' : ''; ?>" href="project_management_test.php">T5</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'requirement_analysis_test.php') ? 'active' : ''; ?>" href="requirement_analysis_test.php">T6</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'computer_security_test.php') ? 'active' : ''; ?>" href="computer_security_test.php">T7</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'web_development_test.php') ? 'active' : ''; ?>" href="web_development_test.php">T8</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'business_analysis_test.php') ? 'active' : ''; ?>" href="business_analysis_test.php">T9</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'final_project.php') ? 'active' : ''; ?>" href="final_project.php">Final T10</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'your_marks.php') ? 'active' : ''; ?>" href="your_marks.php">Total Marks and Cetification</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold px-3 <?= ($current_page == 'cetificate.php') ? 'active' : ''; ?>" href="cetificate.php">Cetificate Preview</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<br>

<!-- Custom CSS for Navbar -->
<style>
    .navbar {
        padding: 1rem 0;
    }
    .navbar-brand {
        font-size: 1.5rem;
    }
    .nav-link {
        position: relative;
        transition: all 0.3s ease;
    }
    .nav-link:hover {
        color: #ffc107 !important; /* Yellow color on hover */
    }
    .nav-link.active {
        color: #ffc107 !important; /* Yellow color for active link */
        font-weight: bold;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        background: #ffc107; /* Yellow underline */
        bottom: 0;
        left: 50%;
        transition: all 0.3s ease;
    }
    .nav-link:hover::after {
        width: 100%;
        left: 0;
    }
    .navbar-toggler {
        border: none;
    }
    .navbar-toggler:focus {
        box-shadow: none;
    }
</style>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>