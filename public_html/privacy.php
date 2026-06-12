<?php include 'includes/head.php'; ?>

<!-- Main Content -->
<header>
  <div class="jumbotron jumbotron-fluid bg-dark text-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h2><b>Privacy Policy</b></h2>
          <p style="text-align: justify;">
          Your privacy is very important to us. This privacy policy outlines the types of personal information we collect, how we use it, and how we protect it. By using our website, you agree to the practices described in this policy.
          </p>
        </div>

        <div class="col-md-6">
          <img src="images/privacy.jpg" class="img-fluid" alt="Privacy Policy Illustration">
        </div>
      </div>
    </div>
  </div>
</header>

<main id="main-section">
  <div class="container">
    <h3 class="card-title text-center my-4">EgoTECH Privacy Policy</h3>

    <!-- Privacy Policy Content -->
    <div class="row">
      <div class="col-md-12">
        <div class="card p-3">
          <h5><b>1. Information We Collect</b></h5>
          <p>We collect personal information such as your name, email address, phone number, and payment details when you register on our website or make a purchase. We also collect non-personally identifiable information such as your IP address and browsing behavior.</p>

          <h5><b>2. How We Use Your Information</b></h5>
          <p>We use your information to process orders, improve our services, send promotional emails, and respond to customer support inquiries. We may also use your information to personalize your experience on our website and for marketing purposes.</p>

          <h5><b>3. Data Security</b></h5>
          <p>Your personal data is stored securely and protected from unauthorized access. We use encryption and other security measures to safeguard your data. However, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.</p>

          <h5><b>4. Sharing Your Information</b></h5>
          <p>We do not sell, rent, or trade your personal information. We may share your information with trusted third-party service providers who assist in delivering our services, such as payment processors, shipping companies, and email marketing services. These third parties are obligated to protect your information.</p>

          <h5><b>5. Cookies</b></h5>
          <p>We use cookies to enhance your browsing experience. Cookies are small files stored on your device that help us analyze website traffic and personalize content. Additionally, third-party services like Google AdSense may use cookies for personalized advertising. You can opt out of personalized ads through your browser settings or visit <a href="https://www.google.com/settings/ads" target="_blank">Google Ads Settings</a>.</p>

          <h5><b>6. Your Rights</b></h5>
          <p>You have the right to access, update, or delete your personal information at any time. If you wish to exercise these rights, please contact us at <a href="mailto:support@egotechworld.com">support@egotechworld.com</a>.</p>

          <h5><b>7. Cookie Consent</b></h5>
          <p>By using this website, you consent to our use of cookies. You can manage or disable cookies through your browser settings. For more information, please see our <a href="cookies-policy.php">Cookie Policy</a>.</p>

          <h5><b>8. Changes to This Privacy Policy</b></h5>
          <p>We reserve the right to update or change this privacy policy at any time. Any changes will be posted on this page, and the updated policy will be effective immediately upon posting.</p>

          <h5><b>9. Contact Information</b></h5>
          <p>If you have any questions or concerns regarding our privacy policy, please contact us at <a href="mailto:support@egotechworld.com">support@egotechworld.com</a>.</p>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  // Smooth scroll for all anchor links starting with #
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (event) {
      event.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
    });
  });
</script>

<?php include 'includes/footer.php'; ?>
