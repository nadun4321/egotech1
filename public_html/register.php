<?php 
session_start();
// The head.php file should contain your HTML head, CSS links, and the navigation bar.
require_once 'includes/head.php'; 
?>

<main class="container">
  <div class="card shadow-lg border-0 mx-auto" style="max-width: 450px; margin-top: 50px; margin-bottom: 50px;">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <i class="bi bi-person-plus-fill" style="font-size: 3rem; color: #0d6efd;"></i>
        <h2 class="fw-bold mt-2">Create an Account</h2>
        <p class="text-muted">Join our community to start learning.</p>
      </div>

      <?php
      // Display error messages if they exist
      if (isset($_SESSION['error'])) {
          echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
          unset($_SESSION['error']); // Clear the message after displaying
      }
      ?>

      <form action="register_done.php" method="POST">
        <div class="form-floating mb-3">
          <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
          <label for="email">Email Address</label>
        </div>
        <div class="form-floating mb-3">
            <input type="tel" class="form-control" id="whatsapp" name="whatsapp" placeholder="07XXXXXXXX" required>
            <label for="whatsapp">WhatsApp Number</label>
        </div>
        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
          <label for="password">Password</label>
        </div>
        <div class="form-floating mb-4">
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
            <label for="confirm_password">Confirm Password</label>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg fw-bold">Create Account</button>
        </div>
      </form>
      
      <div class="text-center mt-4">
        <p class="mb-0 text-muted">Already have an account? <a href="login.php" class="fw-bold">Login</a></p>
      </div>
    </div>
  </div>
</main>

<?php 
// The footer.php file should contain your footer content and closing HTML tags.
require_once 'includes/footer.php'; 
?>