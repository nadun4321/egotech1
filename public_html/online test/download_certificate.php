<?php
include 'navigation.php';
?>
<div class="container">
<?php
include 'db_connection.php'; // Include database connection

if (isset($_GET['email']) && isset($_GET['phone'])) {
    $email = $_GET['email'];
    $phone = $_GET['phone'];

    // Fetch user details and marks from the database
    $stmt = $conn->prepare("SELECT * FROM marks WHERE email = ? AND phone = ?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<h2>For your certificate, contact us on WhatsApp:</h2>";
        echo "<h1 style='color: green;'>📱 +94 74 312 6123</h1>";
        echo "<p>Thank you for completing the EgoTECH Certification";
        echo "<a href='showyourmarks.php'>Go Back</a>";
    } else {
        echo "<script>alert('No records found! Please check your details.'); window.location.href='showyourmarks.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request!'); window.location.href='showyourmarks.php';</script>";
}
?>
</div>
<?php
include 'footer.php';
?>
