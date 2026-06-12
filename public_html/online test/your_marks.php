<?php
include 'navigation.php';

?>
<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification Final Results</b></h3></header>
        <main>

            <div class="card p-4 bg-warning">
        
                
            <form method="post" action="showyourmarks.php"> 
                    <div class="mb-3">
                        <label class="form-label"><b>Enter Email</b></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Contact Number</b></label>
                        <input type="text" name="phone" class="form-control" required pattern="[0-9]{10,15}" title="Enter a valid phone number (10-15 digits)">
                    </div>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Check Marks</button>
                    </div>
                </form>

                
            </div>
        </main>
    </div>
</main>
<?php
include 'footer.php';
?>