<?php include 'includes/head.php'; ?>

<!-- Main Content -->
<header>
  <div class="jumbotron jumbotron-fluid bg-dark text-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h2><b>Return Policy</b></h2>
          <p style="text-align: justify;">
          Our Return Policy is designed to ensure customer satisfaction with every purchase. If you're not fully satisfied with your purchase, you can request a return within 30 days from the date of purchase. Please review the following details for returns and refunds.
          </p>
        </div>

        <div class="col-md-6">
          <img src="images/returns.jpg" class="img-fluid" alt="Return Policy">
        </div>
      </div>
    </div>
  </div>
</header>

<main id="main-section">
  <div class="container">
    <h3 class="card-title text-center my-4">EgoTECH Return Policy</h3>

    <!-- Return Policy Content -->
    <div class="row">
      <div class="col-md-12">
        <div class="card p-3">
          <h5><b>1. Eligibility for Return</b></h5>
          <p>If you are not satisfied with your purchase, you may return the product within 30 days. The product must be unused and in the same condition that you received it.</p>
          
          <h5><b>2. Return Process</b></h5>
          <p>To initiate a return, please contact us at support@example.com with your order number. Once we approve your return request, we will provide you with instructions on how to return the product.</p>

          <h5><b>3. Refunds</b></h5>
          <p>Refunds will be processed once the returned item is received and inspected. Refunds will be issued to the original payment method. Please allow up to 10 business days for processing.</p>

          <h5><b>4. Non-Refundable Items</b></h5>
          <p>Digital products such as PDFs or downloadable courses are non-refundable once purchased, unless there are technical issues. If there is a problem with a digital product, please contact support.</p>

          <h5><b>5. Shipping Fees</b></h5>
          <p>The customer is responsible for return shipping costs unless the return is due to a defective or incorrect item sent by us.</p>

          <h5><b>6. Contact Information</b></h5>
          <p>If you have any questions or need further assistance, feel free to contact us at <a href="mailto:support@example.com">support@egotechworld.com</a>.</p>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  // Function to scroll smoothly to the target element
  function scrollToElement(element) {
    document.querySelector(element).scrollIntoView({ behavior: "smooth" });
  }

  // Add an event listener to the button
  document.querySelector("a[href='#main-section']").addEventListener("click", function (event) {
    event.preventDefault(); // Prevent the default link behavior
    scrollToElement(this.getAttribute("href"));
  });
</script>

<?php include 'includes/footer.php'; ?>
