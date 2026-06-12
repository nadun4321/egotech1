<?php 
include 'navigation.php'; 

?>

<main id="main-section">
    <div class="container bg-warning p-5">
        <header>
            <h3><b>EgoTECH Certification - Web Development</b></h3>
        </header>
        <main>
            <section>
                <h2>Web Development Basics</h2><br>
            </section>

            <form action="web_results.php" method="POST">
                <?php 
                $questions = [
                    "What does HTML stand for?", "What does CSS stand for?", "Which language is used for web scripting?",
                    "What is the default file extension for a web page?", "Which CSS property changes text color?",
                    "Which HTML tag is used for images?", "What does URL stand for?", "Which language is used for styling web pages?",
                    "What does JS stand for?", "Which tag is used for creating links?", "Which tag is used for tables?",
                    "Which HTML tag is used for forms?", "Which tag is used to create a list?", "What is the default port for HTTP?",
                    "Which tag is used for headings?", "What is the full form of API?", "Which HTML tag is used for a paragraph?",
                    "Which CSS property is used for background color?", "Which protocol is used for secure web communication?",
                    "Which framework is commonly used for frontend development?"
                ];

                foreach ($questions as $index => $question) {
                    echo "<div class='mb-3'>
                            <label class='form-label'>Question " . ($index + 1) . ": $question</label>
                            <input type='text' class='form-control' name='q" . ($index + 1) . "' required>
                          </div>";
                }
                ?>

                <button type="submit" class="btn btn-primary">Submit Answers</button>
            </form>
        </main>
    </div>
</main>

<?php include 'footer.php'; ?>
