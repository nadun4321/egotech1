<?php 
session_start();
require_once 'includes/head.php'; 
?>

<main class="container">
  <div class="card shadow-lg border-0 mx-auto" style="max-width: 450px; margin-top: 50px; margin-bottom: 50px;">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <i class="bi bi-box-arrow-in-right" style="font-size: 3rem; color: #0d6efd;"></i>
        <h2 class="fw-bold mt-2">Account Login</h2>
      </div>

      <?php
      // Display error messages if they exist
      if (isset($_SESSION['error'])) {
          echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
          unset($_SESSION['error']); // Clear the message after displaying
      }
      ?>

      <form action="login_done.php" method="POST">
        <div class="form-floating mb-3">
          <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
          <label for="email">Email Address</label>
        </div>
        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
          <label for="password">Password</label>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember_me">
                <label class="form-check-label">Remember me</label>
            </div>
            <a href="forgot-password.php" class="small">Forgot Password?</a>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg fw-bold">Login</button>
        </div>
      </form>
      
      <div class="text-center mt-4">
        <p class="mb-0 text-muted">Don't have an account? <a href="register.php" class="fw-bold">Sign Up</a></p>
      </div>
    </div>
  </div>
</main>

<?php 
require_once 'includes/footer.php'; 
?>