<?php include 'navigation.php'; ?>
<main id="main-section">
    <div class="container bg-warning p-5">
        <header><h3><b>EgoTECH Certification Final Results</b></h3></header>
        <main>
            

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $email = $_POST['email'];
                $phone = $_POST['phone'];

                // Database connection
                include 'db_connection.php';

                // Query to fetch marks
                $stmt = $conn->prepare("SELECT * FROM marks WHERE email = ? AND phone = ?");
                $stmt->bind_param("ss", $email, $phone);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo '<div class="card p-4 mt-4 bg-light">';
                    echo '<h4 class="text-center">Your Results</h4>';
                    echo '<table class="table table-bordered">';
                    echo '<tr><th>Test</th><th>Score</th></tr>';

                    $total_marks = 0;

                    while ($row = $result->fetch_assoc()) {
                        for ($i = 1; $i <= 9; $i++) {
                            echo "<tr><td>Test $i</td><td>" . $row["t{$i}marks"] . "</td></tr>";
                            $total_marks += $row["t{$i}marks"];
                        }
                    }

                    echo "<tr><th>Total Marks</th><th>$total_marks</th></tr>";
                    echo '</table>';
                    echo '<div class="text-center mt-3">';
                    echo '<a href="download_certificate.php?email=' . urlencode($email) . '&phone=' . urlencode($phone) . '" class="btn btn-success">Download Certificate</a>';
                    echo '</div>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-danger mt-3 text-center">No records found. Please check your details.</div>';
                }

                $stmt->close();
                $conn->close();
            }
            ?>

            <div class="text-center mt-3">
                <a href="computer_security_test.php" class="btn btn-secondary">Retake Test</a>
            </div>
        </main>
    </div>
</main>
<?php include 'footer.php'; ?>
