<?php
include 'header.php'; // Include your header file
include 'db.php'; // Include your database connection settings

// Fetch all attendance records with student and course details
$sql = "SELECT attendance.id, student.name AS student_name, course.name AS course_name, attendance.date, attendance.status 
        FROM attendance 
        JOIN student ON attendance.student_id = student.id 
        JOIN course ON attendance.course_id = course.id 
        ORDER BY attendance.date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Attendance Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>All Attendance Records</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Course Name</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                              <td>" . $row['id'] . "</td>
                              <td>" . htmlspecialchars($row['student_name']) . "</td>
                              <td>" . htmlspecialchars($row['course_name']) . "</td>
                              <td>" . date('Y-m-d', strtotime($row['date'])) . "</td>
                              <td>" . htmlspecialchars($row['status']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No attendance records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php
$conn->close();
?>
