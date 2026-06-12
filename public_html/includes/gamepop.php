<style>
/* Styles for the Game Popup - Placed directly in this file */
.egotech-modal-overlay {
  display: none; /* Hidden by default */
  position: fixed; 
  z-index: 1050; /* Higher z-index to be on top of other content */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto; 
  background-color: rgba(13, 27, 42, 0.7); /* Using a dark blue from your site's theme */
  backdrop-filter: blur(5px);
}

.egotech-modal-content {
  background-color: #ffffff;
  margin: 10% auto; 
  padding: 25px;
  border: 1px solid #ddd;
  width: 90%;
  max-width: 550px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  position: relative;
  animation: egotech-fadeIn 0.4s ease-out;
  text-align: center; /* Center align the content */
}

@keyframes egotech-fadeIn {
  from {transform: translateY(-50px); opacity: 0;}
  to {transform: translateY(0); opacity: 1;}
}

.egotech-close-button {
  color: #aaa;
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 30px;
  font-weight: bold;
  line-height: 1;
}

.egotech-close-button:hover,
.egotech-close-button:focus {
  color: #d9534f; /* A reddish color for hover */
  text-decoration: none;
  cursor: pointer;
}

/* Game specific styles */
.egotech-modal-content h3 {
    font-weight: bold;
    margin-bottom: 8px;
}
.egotech-modal-content p.question-text {
    min-height: 40px;
}

.egotech-code-snippet {
  background-color: #0d1b2a; /* Dark background for code */
  color: #ffffff;
  border: 1px solid #ddd;
  padding: 15px;
  border-radius: 8px;
  margin: 20px 0;
  text-align: left;
  font-family: 'Courier New', Courier, monospace;
  white-space: pre;
}

.egotech-options .btn {
  margin: 5px;
}

.egotech-feedback {
  margin-top: 15px;
  font-weight: bold;
  font-size: 1.1rem;
  min-height: 25px;
}

.egotech-correct { color: #28a745; } /* Bootstrap success green */
.egotech-incorrect { color: #dc3545; } /* Bootstrap danger red */
</style>

<div id="egotech-game-modal" class="egotech-modal-overlay">
  <div class="egotech-modal-content">
    <span id="egotech-close" class="egotech-close-button">&times;</span>
    <h3 id="quiz-title">Test Your Skills!</h3>
    <p id="quiz-question" class="question-text">Here is the question...</p>
    
    <div id="egotech-code-container"></div>
    
    <div id="egotech-game-options" class="egotech-options">
      </div>
    
    <p id="egotech-game-feedback" class="egotech-feedback"></p>
    
    <div class="ad-container" style="margin-top: 20px; min-height: 50px;">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3416474107962121"
             crossorigin="anonymous"></script>
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-3416474107962121"
             data-ad-slot="5249299813"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- QUIZ DATA ---
    const quizzes = [
        {
            type: 'programming',
            title: 'Python Skills! 🐍',
            question: 'What is the output of this list comprehension?',
            code: 'print([x * 2 for x in range(3)])',
            options: ['[0, 2, 4]', '[0, 1, 2]', 'Error'],
            answer: '[0, 2, 4]'
        },
        {
            type: 'iq',
            title: 'Logic Puzzle! 🧠',
            question: 'Which number logically follows this series? 4, 6, 9, 13, __',
            code: null,
            options: ['15', '18', '17'],
            answer: '18'
        },
        {
            type: 'programming',
            title: 'JavaScript Challenge! ⚡️',
            question: 'What does `typeof null` return in JavaScript?',
            code: null,
            options: ['"null"', '"undefined"', '"object"'],
            answer: '"object"'
        },
        {
            type: 'iq',
            title: 'Pattern Recognition! 👁️',
            question: 'A is the father of B. But B is not the son of A. How is that possible?',
            code: null,
            options: ['B is adopted', 'B is A\'s daughter', 'Impossible'],
            answer: 'B is A\'s daughter'
        },
        {
            type: 'programming',
            title: 'SQL Knowledge! 🗃️',
            question: 'Which keyword is used to retrieve only unique values?',
            code: null,
            options: ['UNIQUE', 'DISTINCT', 'DIFFERENT'],
            answer: 'DISTINCT'
        }
    ];

    let currentQuizIndex = 0;
    let quizInterval;

    // --- DOM Elements ---
    const modal = document.getElementById('egotech-game-modal');
    const closeButton = document.getElementById('egotech-close');
    const titleEl = document.getElementById('quiz-title');
    const questionEl = document.getElementById('quiz-question');
    const codeContainerEl = document.getElementById('egotech-code-container');
    const optionsEl = document.getElementById('egotech-game-options');
    const feedbackEl = document.getElementById('egotech-game-feedback');

    // --- Core Functions ---
    const showModal = () => {
        if (modal) {
            modal.style.display = 'block';
            // **AD FIX**: Push the ad only when the modal is visible.
            try {
                (adsbygoogle = window.adsbygoogle || []).push({});
            } catch (e) {
                console.error("AdSense error:", e);
            }
        }
    };

    const closeModal = () => {
        if (modal) modal.style.display = 'none';
    };

    const displayQuiz = (quiz) => {
        titleEl.innerText = quiz.title;
        questionEl.innerText = quiz.question;
        feedbackEl.innerText = '';
        optionsEl.innerHTML = ''; // Clear old options
        codeContainerEl.innerHTML = ''; // Clear old code snippet

        if (quiz.code) {
            codeContainerEl.innerHTML = `<div class="egotech-code-snippet"><pre><code>${quiz.code}</code></pre></div>`;
        }

        quiz.options.forEach(optionText => {
            const button = document.createElement('button');
            button.className = 'btn btn-outline-primary';
            button.innerText = optionText;
            button.onclick = () => checkAnswer(button, quiz.answer);
            optionsEl.appendChild(button);
        });

        showModal();
    };

    const checkAnswer = (selectedButton, correctAnswer) => {
        const buttons = optionsEl.querySelectorAll('button');
        buttons.forEach(btn => {
            btn.disabled = true; // Disable all buttons
            btn.classList.remove('btn-outline-primary');
        });

        if (selectedButton.innerText === correctAnswer) {
            selectedButton.classList.add('btn-success');
            feedbackEl.innerText = 'Correct! Great job.';
            feedbackEl.className = 'egotech-feedback egotech-correct';
        } else {
            selectedButton.classList.add('btn-danger');
            feedbackEl.innerText = `Not quite. The correct answer was "${correctAnswer}".`;
            feedbackEl.className = 'egotech-feedback egotech-incorrect';
            buttons.forEach(btn => {
                if (btn.innerText === correctAnswer) {
                    btn.classList.add('btn-success');
                }
            });
        }
    };

    const startQuizCycle = () => {
        if (currentQuizIndex >= quizzes.length) {
            clearInterval(quizInterval); // Stop if we've shown all quizzes
            return;
        }
        
        // Don't show a new quiz if the modal is already open
        if (modal.style.display !== 'block') {
            displayQuiz(quizzes[currentQuizIndex]);
            currentQuizIndex++;
        }
    };

    // --- Event Listeners & Timers ---
    if (closeButton) {
        closeButton.onclick = closeModal;
    }
    window.onclick = function(event) {
        if (event.target == modal) closeModal();
    };

    // Start the quiz cycle, showing one every 30 seconds
    if (!sessionStorage.getItem('egotechQuizCycleStarted')) {
        quizInterval = setInterval(startQuizCycle, 30000); // 30 seconds
        sessionStorage.setItem('egotechQuizCycleStarted', 'true');
    }
});
</script>