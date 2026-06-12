<?php
// Step 1: Show any hidden errors for easier debugging.
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- IMPORTANT SECURITY NOTE ---
// It is highly recommended to store your API key in a secure location
// outside of your public web directory and load it from there, for example:
// $apiKey = file_get_contents('/path/to/your/secure/api_key.txt');
// For this example, we will use the key directly.
$apiKey = "AIzaSyAw_FJ9zoiEfhwiaOGiO51m5UrXPtUtNqA"; // <-- Replace with your actual Gemini API Key

/**
 * Fetches fictional job listings from the Google Gemini API based on a skill.
 *
 * @param string $skill The skill to search for.
 * @param string $apiKey Your Google Gemini API key.
 * @return array An array of job listings or an array with an 'error' key.
 */
function getJobsFromGemini($skill, $apiKey) {
    $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=' . $apiKey;
    
    // The prompt is carefully crafted to request structured JSON output.
    $prompt = "You are a helpful AI that functions as a job search engine API. Generate a list of 5 fictional job openings based on the following skill: '{$skill}'. The job openings must be located in Sri Lanka. Provide the output as a clean JSON array of objects, with no other text, markdown, or explanations before or after the JSON array. Each object in the array must have these exact keys: 'title', 'company', 'location', 'description', 'skills' (which should be an array of 3 to 5 relevant string values), 'apply_link' (a fictional but valid-looking URL like 'https://jobs.examplecorp.lk/apply/123'), and 'contact_email' (a fictional email like 'careers@examplecorp.lk').";

    $data = [
        'contents' => [
            ['parts' => [['text' => $prompt]]]
        ],
        // Adding generation config to encourage JSON output
        'generationConfig' => [
            'response_mime_type' => 'application/json',
        ]
    ];
    $jsonData = json_encode($data);

    $maxRetries = 3;
    $lastError = null;

    for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15); // Increased timeout
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);      // Increased timeout
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // It's better to keep this true in production
        $response = curl_exec($ch);
        
        if ($response === false) {
            $lastError = 'cURL Error: ' . curl_error($ch);
            curl_close($ch);
            if ($attempt < $maxRetries) {
                sleep($attempt); // Wait longer on each retry
                continue;
            }
            return ['error' => $lastError];
        }
        curl_close($ch);

        $result = json_decode($response, true);
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $jsonText = $result['candidates'][0]['content']['parts'][0]['text'];
            // Sometimes the API might still wrap the output in markdown, this removes it.
            $cleanJsonText = preg_replace('/^```json\s*|\s*```$/', '', $jsonText);
            $jobs = json_decode(trim($cleanJsonText), true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($jobs)) {
                return $jobs; // Success!
            }
            $lastError = 'Failed to parse the AI\'s JSON response. Raw Text: <pre>' . htmlspecialchars($jsonText) . '</pre>';
        } 
        elseif (isset($result['error']['message'])) {
            $lastError = 'API Error: ' . $result['error']['message'];
            // Stop retrying on critical errors like invalid API key
            if (strpos($lastError, 'API key not valid') !== false) {
                break;
            }
        }

        if ($attempt < $maxRetries) {
            sleep($attempt);
        }
    }
    
    return ['error' => $lastError ?? 'An unknown error occurred after multiple retries.'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Job Search Results | Egotechworld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; color: #333; line-height: 1.6; }
        .container { max-width: 800px; margin: 20px auto; }
        h1 { color: #2c3e50; text-align: center; }
        .search-term { color: #3498db; }
        .job-listing { background-color: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 25px; border-left: 5px solid #3498db; }
        .job-listing h3 { margin-top: 0; color: #2c3e50; }
        .job-listing p { margin: 5px 0; }
        .job-skills span { display: inline-block; background-color: #e0eaf1; color: #2980b9; padding: 5px 10px; border-radius: 15px; font-size: 14px; margin-right: 5px; margin-top: 5px; }
        .error, .no-results { text-align: center; background-color: #ffffff; padding: 40px; border-radius: 8px; border: 1px solid #e74c3c; margin-top: 20px;}
        .back-link { display: block; text-align: center; margin-top: 20px; margin-bottom: 30px; color: #3498db; text-decoration: none; font-weight: 500;}
        .back-link:hover { text-decoration: underline; }
        .apply-button { display: inline-block; padding: 10px 20px; margin-top: 15px; background-color: #27ae60; color: white !important; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; }
        .apply-button:hover { background-color: #229954; color: white; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="https://www.egotechworld.com/index.php" title="Go to EgoTECH homepage">EgoTECH</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav me-3">
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/jobs.php">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/projects.php">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/courses.php">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.egotechworld.com/about.php">About</a></li>
                </ul>
                <a href="https://www.egotechworld.com/login.php" class="btn btn-outline-dark">Login</a>
            </div>
        </div>
    </nav>

    <div class="container flex-grow-1">
        <?php
        // --- Main Logic: Check for the 'skill' parameter ---
        if (isset($_GET['skill']) && !empty(trim($_GET['skill']))) {
            // Sanitize user input to prevent XSS attacks
            $userSkill = htmlspecialchars(trim($_GET['skill']));
            
            echo "<h1>AI Job Results for '<span class='search-term'>{$userSkill}</span>'</h1>";
            echo "<a href='index.php' class='back-link'>&larr; Start a New Search</a>";
            
            $foundJobs = getJobsFromGemini($userSkill, $apiKey);
            
            if (isset($foundJobs['error'])) {
                // Display a user-friendly error message
                echo "<div class='error'><strong>An Error Occurred:</strong> " . $foundJobs['error'] . "</div>";
            } elseif (!empty($foundJobs)) {
                // Loop through and display each job
                foreach ($foundJobs as $job) {
                    // Use null coalescing operator (??) for safety in case the AI misses a key
                    $title = htmlspecialchars($job['title'] ?? 'N/A');
                    $company = htmlspecialchars($job['company'] ?? 'N/A');
                    $location = htmlspecialchars($job['location'] ?? 'N/A');
                    $description = htmlspecialchars($job['description'] ?? 'No description provided.');
                    $skills = $job['skills'] ?? [];
                    $applyLink = htmlspecialchars($job['apply_link'] ?? '#');
                    $contactEmail = htmlspecialchars($job['contact_email'] ?? '');

                    echo "<div class='job-listing'>";
                    echo "<h3>" . $title . "</h3>";
                    echo "<p><strong>Company:</strong> " . $company . "</p>";
                    echo "<p><strong>Location:</strong> " . $location . "</p>";
                    echo "<p>" . nl2br($description) . "</p>"; // nl2br preserves line breaks in the description
                    
                    if (!empty($contactEmail)) { 
                        echo "<p><strong>Contact:</strong> <a href='mailto:{$contactEmail}'>{$contactEmail}</a></p>"; 
                    }
                    if (!empty($skills) && is_array($skills)) { 
                        echo "<p class='job-skills'><strong>Skills:</strong> <span>" . implode("</span><span>", array_map('htmlspecialchars', $skills)) . "</span></p>"; 
                    }
                    
                    if ($applyLink !== '#') { 
                        echo "<a href='{$applyLink}' target='_blank' class='apply-button'>Apply Now &rarr;</a>"; 
                    }
                    echo "</div>";
                }
            } else {
                // Handle the case where the AI returns an empty result
                echo "<div class='no-results'><h2>No Jobs Found</h2><p>The AI could not generate any jobs for that skill. Please try another search term.</p></div>";
            }
        } else {
            // Handle the case where the user lands on the page without a search term
            echo "<div class='no-results'><h1>Please Enter a Skill</h1><p>You need to search for a skill to see results.</p><a href='index.php' class='btn btn-primary mt-3'>Go to Search Page</a></div>";
        }
        ?>
    </div>
    
    <footer class="mt-auto py-4 bg-white text-center border-top">
        <div class="container">
            <p class="mb-0 text-muted">&copy; <?php echo date("Y"); ?> EgoTECH. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>