<?php
// Assuming you have a session started and user authentication handled
session_start();
include('../db.php');  // Include your database connection

// Fetch user data from database (example query, adapt as needed)
$user_id = $_SESSION['user_id'];  // Assuming user_id is stored in the session
$query = "SELECT username, email FROM usertable WHERE user_id = ?";
$stmt = $mysqli->prepare($query);  // Use $mysqli instead of $conn
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">User Profile</h1>
        <div class="row">
            <div class="col-md-4">
                <!-- Profile Picture -->
                <div class="card">

                    <div class="card-body">
                        <p class="card-text">Username: <?php echo $user['username']; ?></p>
                        <p class="card-text">Email: <?php echo $user['email']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <!-- Profile Information Form -->
                <div class="card">
                    <div class="card-header">
                        <strong>Update Profile Information</strong>
                    </div>
                    <div class="card-body">
                        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $user['username']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="profile_pic" class="form-label">Profile Picture</label>
                                <input type="file" class="form-control" id="profile_pic" name="profile_pic">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
