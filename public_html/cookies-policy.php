<?php include 'includes/head.php'; ?>

<!-- Main Content -->
<header>
  <div class="jumbotron jumbotron-fluid bg-dark text-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h2><b>Cookie Policy</b></h2>
          <p style="text-align: justify;">
          This Cookie Policy explains how EgoTECH uses cookies and similar technologies to recognize you when you visit our website. It explains what these technologies are and why we use them, as well as your rights to control their use.
          </p>
        </div>

        <div class="col-md-6">
          <img src="images/cookies.jpg" class="img-fluid" alt="Cookie Policy Illustration">
        </div>
      </div>
    </div>
  </div>
</header>

<main id="main-section">
  <div class="container">
    <h3 class="card-title text-center my-4">EgoTECH Cookie Policy</h3>

    <!-- Cookie Policy Content -->
    <div class="row">
      <div class="col-md-12">
        <div class="card p-3">
          <h5><b>1. What Are Cookies?</b></h5>
          <p>Cookies are small text files that are placed on your device when you visit a website. They are widely used to make websites work more efficiently and to provide reporting information to website owners.</p>

          <h5><b>2. Types of Cookies We Use</b></h5>
          <p>We use the following types of cookies on our website:</p>
          <ul>
            <li><b>Essential Cookies:</b> These cookies are necessary for the operation of our website. They include, for example, cookies that enable you to log into secure areas of our site.</li>
            <li><b>Performance Cookies:</b> These cookies collect information about how you use our website, such as which pages you visit most often. This helps us improve our website.</li>
            <li><b>Functionality Cookies:</b> These cookies allow us to remember choices you make and provide enhanced features.</li>
            <li><b>Advertising Cookies:</b> These cookies are used to deliver advertisements relevant to you and measure the effectiveness of advertising campaigns.</li>
          </ul>

          <h5><b>3. Third-Party Cookies</b></h5>
          <p>Some cookies are placed by third-party services that appear on our pages. For example, Google AdSense may place cookies to deliver personalized ads. You can learn more about how Google uses cookies <a href="https://policies.google.com/technologies/cookies" target="_blank">here</a>.</p>

          <h5><b>4. Managing Cookies</b></h5>
          <p>You can manage or disable cookies through your browser settings. However, please note that disabling cookies may impact the functionality of our website. For instructions on how to manage cookies, visit <a href="https://www.allaboutcookies.org/manage-cookies/" target="_blank">All About Cookies</a>.</p>

          <h5><b>5. Changes to This Cookie Policy</b></h5>
          <p>We may update this Cookie Policy from time to time to reflect changes in technology, legislation, or our operations. We encourage you to review this policy periodically.</p>

          <h5><b>6. Contact Information</b></h5>
          <p>If you have any questions or concerns about our use of cookies, please contact us at <a href="mailto:support@egotechworld.com">support@egotechworld.com</a>.</p>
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
