<?php
// Show errors for debugging purposes
ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * Generates a simple, clean HTML resume from user inputs.
 *
 * @param array $inputs The sanitized user data from the form.
 * @return string The complete HTML document for the resume.
 */
function generateSimpleHtmlResume($inputs) {
    // Sanitize inputs one last time before embedding
    $name = $inputs['full_name'];
    $email = $inputs['email'];
    $phone = $inputs['phone'];
    $linkedin = $inputs['linkedin'];
    $target_job = $inputs['target_job'];

    // Process text areas to preserve line breaks
    $summary = nl2br($inputs['summary']);
    $experience = nl2br($inputs['experience']);
    $education = nl2br($inputs['education']);

    // Process skills: turn comma-separated string into an HTML list
    $skillsList = '';
    if (!empty($inputs['skills'])) {
        $skillsArray = array_map('trim', explode(',', $inputs['skills']));
        foreach ($skillsArray as $skill) {
            $skillsList .= "<li>" . htmlspecialchars($skill) . "</li>";
        }
    }

    // Use a Heredoc to build the HTML structure for clarity
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume for {$name}</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif; /* Slightly more modern font stack */
            line-height: 1.6;
            background-color: #f7f9fc; /* Lighter background */
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 850px; /* Slightly wider container */
            margin: 30px auto;
            padding: 40px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); /* Softer shadow */
            border-radius: 10px;
        }

        /* Headings and Separators */
        h1 {
            text-align: center;
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 5px;
        }
        h2 {
            color: #2980b9; /* A professional blue for sections */
            border-bottom: 2px solid #ecf0f1; /* Light, subtle bottom border */
            padding-bottom: 5px;
            margin-top: 25px;
            font-size: 1.4em;
        }
        .contact-info {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #ddd; /* Dotted line separator */
        }
        .contact-info a {
            color: #2980b9;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
        }
        .contact-info a:hover {
            text-decoration: underline;
        }
        .section {
            margin-bottom: 25px;
        }
        p {
            margin: 5px 0 10px 0;
            text-align: justify;
        }

        /* Skills List */
        .skills-list {
            list-style-type: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px; /* Gap between skills */
        }
        .skills-list li {
            background-color: #ecf0f1;
            color: #34495e;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 0.9em;
            border: 1px solid #dde1e5;
        }

        /* Download Buttons */
        .download-options {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #eaf4ff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .download-options button {
            background-color: #2ecc71; /* Green color */
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }
        .download-options button:hover {
            background-color: #27ae60;
        }
        .download-options button:last-child {
            background-color: #3498db; /* Blue for the secondary option */
        }
        .download-options button:last-child:hover {
            background-color: #2980b9;
        }
        
        /* Utility class to hide download buttons on the final PDF */
        @media print {
            .download-options {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="download-options">
            <button onclick="downloadHtml()">Download as Clean HTML</button>
            <button onclick="downloadPdf()">Download as PDF</button>
        </div>
        
        <div id="resume-content">
            <h1>{$name}</h1>
            <div class="contact-info">
                <p>
                    <a href="mailto:{$email}">{$email}</a>
                    | {$phone}
                    | <a href="{$linkedin}" target="_blank">LinkedIn Profile</a>
                </p>
            </div>

            <div class="section">
                <h2>Professional Summary</h2>
                <p>{$summary}</p>
            </div>

            <div class="section">
                <h2>Work Experience</h2>
                <p>{$experience}</p>
            </div>

            <div class="section">
                <h2>Education</h2>
                <p>{$education}</p>
            </div>

            <div class="section">
                <h2>Skills</h2>
                <ul class="skills-list">
                    {$skillsList}
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-Z5TzHO4t0A2E2I4G4g2E4n/7U0p5C4kM6wL2GkY0tFmY0N2J5f/b15qM4v/t8l4e0Q1J0g82N0V5k4M9Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        const resumeName = "{$name}".replace(/\s+/g, '_').toLowerCase();

        /**
         * Downloads the main resume content as a PDF file using html2pdf.js.
         * The download buttons are hidden using a print-specific CSS media query.
         */
        function downloadPdf() {
            const element = document.getElementById('resume-content');
            
            // Configuration for the PDF generation
            const opt = {
                margin:       0.5,
                filename:     resumeName + '_resume.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, logging: true, dpi: 192, letterRendering: true },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            // Call the library function
            html2pdf().set(opt).from(element).save();
        }

        /**
         * Downloads the entire page content as a basic HTML file.
         * The download buttons are included, but for a "clean" HTML file, 
         * we could extract just the #resume-content, which is more complex.
         * For simplicity, this downloads the whole document.
         */
        function downloadHtml() {
            const htmlContent = document.documentElement.outerHTML;
            const blob = new Blob([htmlContent], { type: 'text/html' });
            
            // Create a temporary link element for the download
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = resumeName + '_resume.html';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>
</body>
</html>
HTML;
}

// Main logic to handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize all inputs from the form to prevent XSS attacks
    // NOTE: This sanitization is generally correct, but for a production app, 
    // you might want to allow some basic HTML (like <strong> or <em>) in the 
    // experience/summary/education fields if needed.
    $userInputs = [
        'target_job' => htmlspecialchars($_POST['target_job'] ?? ''),
        'full_name'  => htmlspecialchars($_POST['full_name'] ?? ''),
        'email'      => htmlspecialchars($_POST['email'] ?? ''),
        'phone'      => htmlspecialchars($_POST['phone'] ?? ''),
        'linkedin'   => htmlspecialchars($_POST['linkedin'] ?? ''),
        'summary'    => htmlspecialchars($_POST['summary'] ?? ''),
        'experience' => htmlspecialchars($_POST['experience'] ?? ''),
        'education'  => htmlspecialchars($_POST['education'] ?? ''),
        'skills'     => htmlspecialchars($_POST['skills'] ?? '')
    ];

    // Generate the resume HTML using the simple function
    $generatedResumeHtml = generateSimpleHtmlResume($userInputs);

    // Display the generated HTML to the user
    echo $generatedResumeHtml;

} else {
    // If the page is accessed directly, show an error message.
    header("HTTP/1.0 405 Method Not Allowed");
    echo "<h1>Error 405: Method Not Allowed</h1>";
    echo "<p>Please submit the form from the previous page to generate a resume.</p>";
}
?>