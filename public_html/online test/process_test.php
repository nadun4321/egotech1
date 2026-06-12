<?php
include 'navigation.php'; 
?> <div class="container"><h2>

<?php
include 'db_connection.php';  // Ensure database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $test_id = $_POST['test_id']; // e.g., 't1', 't2', etc.
    $score = isset($_POST['marks']) ? (int)$_POST['marks'] : 0; // Retrieve marks safely

    // Dynamically determine column name for the test score based on the test_id
    $column = "";

    // Using if-else statements for dynamic column assignment
    if ($test_id == "t1") {
        $column = "t1marks";
    } elseif ($test_id == "t2") {
        $column = "t2marks";
    } elseif ($test_id == "t3") {
        $column = "t3marks";
    } elseif ($test_id == "t4") {
        $column = "t4marks";
    } elseif ($test_id == "t5") {
        $column = "t5marks";
    } elseif ($test_id == "t6") {
        $column = "t6marks";
    } elseif ($test_id == "t7") {
        $column = "t7marks";
    } elseif ($test_id == "t8") {
        $column = "t8marks";
    } elseif ($test_id == "t9") {
        $column = "t9marks";
    } elseif ($test_id == "t10") {
        $column = "t10marks";
    } else {
        echo "Error: Invalid test ID.";
        exit();
    }

    // Check if the user already exists
    $sql = "SELECT * FROM marks WHERE email = ? AND phone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User exists, update their marks for the specific test
        $update_sql = "UPDATE marks SET $column = ? WHERE email = ? AND phone = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("iss", $score, $email, $phone);
        if ($update_stmt->execute()) {
            echo "Your score for $test_id has been updated!";
        } else {
            echo "Error updating score.";
        }
        $update_stmt->close();
    } else {
        // User does not exist, insert a new record
        $insert_sql = "INSERT INTO marks (email, phone, $column) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssi", $email, $phone, $score);
        if ($insert_stmt->execute()) {
            echo "Your score for $test_id has been saved!";
        } else {
            echo "Error saving score.";
        }
        $insert_stmt->close();
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
?> </h2></div>
<?php
include 'footer.php'; 
?>
