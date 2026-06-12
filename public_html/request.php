<?php
include 'includes/head.php';

// Retrieve data from the URL
$service_id = isset($_GET['service_id']) ? htmlspecialchars($_GET['service_id']) : '';
$service_name = isset($_GET['service_name']) ? htmlspecialchars($_GET['service_name']) : '';
$tech_stack = isset($_GET['tech_stack']) ? htmlspecialchars($_GET['tech_stack']) : '';

$message = "";

// Process the form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include 'includes/db.php';
    $email = $_POST['email'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $requirements = $_POST['requirements'] ?? '';

    // Insert into database
    if (!empty($email) && !empty($contact_number) && !empty($requirements)) {
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO service_requests (service_id, service_name, tech_stack, email, contact_number, requirements) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $service_id, $service_name, $tech_stack, $email, $contact_number, $requirements);

        if ($stmt->execute()) {
            $message = "Your request has been submitted successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        $message = "Please fill in all fields!";
    }
}
?>

<div class="container mt-5">
    <h3>Submit Your Requirements</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= $message; ?><a href="services.php">Request Another</div>
    <?php else: ?>
        <form method="post" action="request.php?service_id=<?= $service_id ?>&service_name=<?= urlencode($service_name) ?>&tech_stack=<?= urlencode($tech_stack) ?>">
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" class="form-control" value="<?= $service_name; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Tech Stack</label>
                <input type="text" class="form-control" value="<?= $tech_stack; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Your Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" class="form-control" name="contact_number" placeholder="Enter your contact number" required>
            </div>
            <div class="form-group">
                <label>Your Requirements</label>
                <textarea name="requirements" class="form-control" rows="5" placeholder="Enter your requirements" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
