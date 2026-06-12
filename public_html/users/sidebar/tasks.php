<?php
// Start session and include necessary files
session_start();

// Include the database connection
include '../db.php'; // Make sure the path is correct

// Check if $mysqli is set and valid
if (!$mysqli) {
    die("Database connection is not established. Check your db.php file.");
}
include 'sidebar_header.php'; 
?>

<div class="container mt-5">
    <h2 class="text-center">Tasks Overview</h2>
    <div class="row mt-4">
        <!-- User Greeting -->
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>!</h5>
                </div>
            </div>
        </div>
        <!-- Total Tasks -->
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Tasks</h5>
                    <h3>
                        <?php
                        $result = $mysqli->query("SELECT COUNT(*) AS total_tasks FROM tasks");
                        $row = $result->fetch_assoc();
                        echo $row['total_tasks'];
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <!-- Start Date -->
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Start Date</h5>
                    <p>N/A</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Your Tasks Table -->
        <div class="col-md-8">
            <h4>Your Tasks</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Task ID</th>
                        <th>Task Name</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Assigned User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch tasks and user details
                    $result = $mysqli->query("SELECT t.task_id, t.task_name, t.task_details, t.status, u.username 
                                              FROM tasks t 
                                              LEFT JOIN usertable u ON t.employee_id = u.user_id");

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['task_id'] . "</td>";
                            echo "<td>" . $row['task_name'] . "</td>";
                            echo "<td>" . $row['task_details'] . "</td>";
                            echo "<td>" . $row['status'] . "</td>";
                            echo "<td>" . ($row['username'] ? $row['username'] : 'No Employee') . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No tasks found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Add Note Section -->
        <div class="col-md-4">
            <div class="card"><div class="card-body">
            <h4>Whatsapp</h4>
            <h5>Whatsapp +94743126123</h5>
            </div></div>
        </div>
    </div>
</div>



