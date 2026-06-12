<?php
// Get the current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-warning">
    <div class="container">
        <!-- Facebook Link -->
        <a href="https://web.facebook.com/profile.php?id=61551768597476" class="btn btn-primary me-3" target="_blank">
            <i class="bi bi-facebook"></i> Facebook
        </a>

        <!-- Navbar Brand (Optional) -->
        <a class="navbar-brand" href="index.php">
            Terry Cabs
        </a>

        <!-- Toggler for Mobile View -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php"><b>Home</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'order.php' ? 'active' : ''; ?>" href="order.php"><b>Taxi Booking</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="about.php"><b>About</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'map.php' ? 'active' : ''; ?>" href="map.php"><b>Map</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>" href="gallery.php"><b>Gallery</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'kegalle.php' ? 'active' : ''; ?>" href="kegalle.php"><b>Travel Sri Lanka</b></a>
                </li>
            </ul>
        </div>

        <!-- Contact Number -->
        <div class="d-none d-lg-block ms-3">
            <span class="text-dark">
                <i class="bi bi-telephone-fill"></i> Call Us: <a href="tel:+94765662922" class="text-decoration-none text-dark"><b>+94 76 566 2922</b></a>
            </span>
        </div>
    </div>
</nav>

