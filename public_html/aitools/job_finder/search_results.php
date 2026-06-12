<?php
$skill = isset($_GET['skill']) ? trim($_GET['skill']) : '';
$results = [];

if ($skill) {
    // API request
    $api_url = "https://jsearch.p.rapidapi.com/search?query=" . urlencode($skill) . "&page=1&num_pages=1&country=us&date_posted=all";

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $api_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => [
            "x-rapidapi-host: jsearch.p.rapidapi.com",
            "x-rapidapi-key: 7ce007221fmsh122ad8cde88a129p144d19jsn96fed2c57b8d"
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);
    if (isset($data['data'])) {
        $results = $data['data'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Results for <?= htmlspecialchars($skill) ?> | Egotechworld</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="https://www.egotechworld.com/">EgoTECH</a>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">Job Results for "<span class="text-primary"><?= htmlspecialchars($skill) ?></span>"</h1>

    <form action="search_results.php" method="GET" class="mx-auto mb-5" style="max-width: 500px;">
        <div class="input-group">
            <input type="text" name="skill" class="form-control form-control-lg" placeholder="Search another skill..." value="<?= htmlspecialchars($skill) ?>" required>
            <button class="btn btn-primary btn-lg">Search</button>
        </div>
    </form>

    <?php if ($skill && empty($results)): ?>
        <div class="alert alert-warning text-center">
            No jobs found for <strong><?= htmlspecialchars($skill) ?></strong>. Try a different keyword!
        </div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($results as $job): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-primary"><?= htmlspecialchars($job['job_title']) ?></h5>
                        <p class="mb-1"><strong><?= htmlspecialchars($job['employer_name'] ?? 'Unknown Company') ?></strong></p>
                        <p class="text-muted mb-2"><?= htmlspecialchars($job['job_city'] ?? 'Remote') ?><?= isset($job['job_country']) ? ', ' . htmlspecialchars($job['job_country']) : '' ?></p>
                        <p class="small text-muted"><?= htmlspecialchars(substr($job['job_description'], 0, 120)) ?>...</p>
                        <a href="<?= htmlspecialchars($job['job_apply_link'] ?? '#') ?>" target="_blank" class="btn btn-outline-primary btn-sm">View Job</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="py-4 bg-white text-center border-top">
    <p class="mb-0 text-muted">&copy; <?= date('Y') ?> EgoTECH. All Rights Reserved.</p>
</footer>

</body>
</html>
