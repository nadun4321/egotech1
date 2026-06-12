<?php
// Database connection
include 'includes/db.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize variables
$searchITSkills = '';
$searchCountry = '';
$query = "SELECT * FROM job_applications WHERE 1=1";

// Check for search inputs
if (!empty($_GET['it_skills'])) {
    $searchITSkills = filter_input(INPUT_GET, 'it_skills', FILTER_SANITIZE_STRING);
    $query .= " AND it_skills LIKE :it_skills";
}

if (!empty($_GET['country'])) {
    $searchCountry = filter_input(INPUT_GET, 'country', FILTER_SANITIZE_STRING);
    $query .= " AND country LIKE :country";
}
$query .= " ORDER BY created_at DESC";

// Prepare query and bind parameters
$stmt = $pdo->prepare($query);

if (!empty($searchITSkills)) {
    $stmt->bindValue(':it_skills', '%' . $searchITSkills . '%');
}

if (!empty($searchCountry)) {
    $stmt->bindValue(':country', '%' . $searchCountry . '%');
}

$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/head.php'; ?>
    <div class="container my-5">
        <h3 class="text-center">Submitted Applications</h3>

        <!-- Search Form -->
        <div class="card bg-warning p-2">
            <form method="GET" action="" class="mb-4">
                <div class="row">
                    <!-- IT Skills Dropdown -->
                    <div class="col-md-5">
                        <label for="it_skills" class="form-label">Your IT Skills</label>
                        <select class="form-control" id="it_skills" name="it_skills">
                            <option value="" disabled selected>Search by skill</option>
                            <?php
                            // Include joboptions.php and extract only option tags
                            ob_start();
                            include 'joboptions.php';
                            $content = ob_get_clean();

                            $dom = new DOMDocument();
                            libxml_use_internal_errors(true);
                            $dom->loadHTML($content);
                            libxml_clear_errors();

                            $options = $dom->getElementsByTagName('option');
                            foreach ($options as $option) {
                                echo $dom->saveHTML($option);
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Country Input -->
                    <div class="col-md-5">
                        <label for="country" class="form-label">Search by Country</label>
                        <input type="text" id="country" name="country" class="form-control"
                               placeholder="Enter Country"
                               value="<?php echo htmlspecialchars($searchCountry); ?>">
                    </div>

                    <!-- Submit Button -->
                    <div class="col-md-2 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Applications Table -->
        <?php if (!empty($applications)): ?>
            <br>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Country</th>
                        <th>IT Skills</th>
                        <th>Resume</th>
                        <th>Job ID</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $application): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($application['id']); ?></td>
                            <td><?php echo htmlspecialchars($application['name']); ?></td>
                            <td><?php echo htmlspecialchars($application['email']); ?></td>
                            <td><?php echo htmlspecialchars($application['country']); ?></td>
                            <td><?php echo htmlspecialchars($application['it_skills']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($application['resume']); ?>" target="_blank">
                                    Download Resume
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($application['job_id']); ?></td>
                            <td><?php echo htmlspecialchars($application['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">No applications found.</p>
        <?php endif; ?>
    </div>
<?php include 'includes/footer.php'; ?>
