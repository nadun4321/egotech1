<?php
// upload.php
session_start();

// Check if user is logged in as a student
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["payment_proof"])) {
    // Database connection
    $servername = "localhost";
    $username = "egotechw_user";
    $password = "F132Randiwela#";
    $dbname = "egotechw_jobs";
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");

    $student_id = $_SESSION['student_id'];
    $month = $_POST['month']; // e.g., 'jan', 'feb'

    // File upload logic
    $target_dir = "uploads/";
    // Create a unique file name to avoid overwriting files
    $file_extension = pathinfo($_FILES["payment_proof"]["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . $student_id . '_' . $month . '_' . time() . '.' . $file_extension;
    $uploadOk = 1;
    $imageFileType = strtolower($file_extension);

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["payment_proof"]["tmp_name"]);
    if($check === false) {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file)) {
            // Update the database with the file path and set status to 'Pending'
            $proof_col = 'payment_proof_' . $month;
            $status_col = 'payment_' . $month;

            $stmt = $conn->prepare("UPDATE students SET $proof_col = ?, $status_col = 'Pending' WHERE id = ?");
            $stmt->bind_param("si", $target_file, $student_id);
            $stmt->execute();
            $stmt->close();

            header("Location: student_dashboard.php");
            exit();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
    $conn->close();
} else {
    header("Location: student_dashboard.php");
    exit();
}
?>

