<style>
/* Styles for the Hard Game Puzzle - Placed directly in this file */
/* Reusing most styles but with distinct class prefixes for safety */
.egotech-hard-modal-overlay {
  display: none; /* Hidden by default */
  position: fixed; 
  z-index: 1050; /* Ensure it's on top */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto; 
  background-color: rgba(13, 27, 42, 0.7); /* Dark background with opacity */
  backdrop-filter: blur(5px);
}

.egotech-hard-modal-content {
  background-color: #ffffff;
  margin: 10% auto; 
  padding: 25px;
  border: 1px solid #ddd;
  width: 90%;
  max-width: 600px; /* Slightly wider for more complex code */
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  position: relative;
  animation: egotech-hard-fadeIn 0.4s ease-out;
  text-align: center;
}

@keyframes egotech-hard-fadeIn {
  from {transform: translateY(-50px); opacity: 0;}
  to {transform: translateY(0); opacity: 1;}
}

.egotech-hard-close-button {
  color: #aaa;
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 30px;
  font-weight: bold;
  line-height: 1;
}

.egotech-hard-close-button:hover,
.egotech-hard-close-button:focus {
  color: #d9534f;
  text-decoration: none;
  cursor: pointer;
}

/* Game specific styles for hard puzzle */
.egotech-hard-modal-content h3 {
    font-weight: bold;
    margin-bottom: 8px;
    color: #0d1b2a;
}

.egotech-hard-code-snippet {
  background-color: #0d1b2a; /* Dark background for code */
  color: #ffffff;
  border: 1px solid #ddd;
  padding: 15px;
  border-radius: 8px;
  margin: 20px 0;
  text-align: left;
  font-family: 'Courier New', Courier, monospace;
  white-space: pre-wrap; /* Ensure long lines wrap */
  word-wrap: break-word; /* Break long words if necessary */
}

.egotech-hard-options .btn {
  margin: 5px;
  min-width: 120px; /* Give buttons a consistent size */
}

.egotech-hard-feedback {
  margin-top: 15px;
  font-weight: bold;
  font-size: 1.1rem;
  min-height: 25px;
}

.egotech-hard-correct { color: #28a745; } 
.egotech-hard-incorrect { color: #dc3545; } 
</style>

<div id="egotech-hard-game-modal" class="egotech-hard-modal-overlay">
  <div class="egotech-hard-modal-content">
    <span id="egotech-hard-close" class="egotech-hard-close-button">&times;</span>
    <h3>Advanced Python Challenge! 🧠</h3>
    <p>Consider the following Python code using closures. What will it print?</p>
    
    <div class="egotech-hard-code-snippet">
      <pre><code>
def outer_func(x):
    def inner_func(y):
        return x + y
    return inner_func

closure_instance = outer_func(10)
result = closure_instance(5)
print(result)
      </code></pre>
    </div>
    
    <div id="egotech-hard-game-options" class="egotech-hard-options">
      <button class="btn btn-outline-info">10</button>
      <button class="btn btn-outline-info">5</button>
      <button class="btn btn-outline-info">15</button>
      <button class="btn btn-outline-info">Error</button>
    </div>
    
    <p id="egotech-hard-game-feedback" class="egotech-hard-feedback"></p>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Get modal elements using unique IDs for the hard puzzle
  const modal = document.getElementById('egotech-hard-game-modal');
  const closeButton = document.getElementById('egotech-hard-close');
  const options = document.querySelectorAll('#egotech-hard-game-options .btn');
  const feedback = document.getElementById('egotech-hard-game-feedback');

  const showHardModal = () => {
    if (modal) {
        modal.style.display = 'block';
    }
  };

  const closeHardModal = () => {
    if (modal) {
        modal.style.display = 'none';
    }
  };
  
  // --- Trigger the Popup ---
  // Using sessionStorage for this hard puzzle too, shown after a slightly longer delay
  // to avoid overlapping with the easier one if both are included.
  if (!sessionStorage.getItem('egotechHardPopupShown')) {
    const popupTimer = setTimeout(() => {
      showHardModal();
      sessionStorage.setItem('egotechHardPopupShown', 'true');
    }, 20000); // 20 seconds for the hard puzzle
  }

  // --- Modal Controls ---
  if (closeButton) {
      closeButton.onclick = closeHardModal;
  }
  
  window.onclick = function(event) {
    if (event.target == modal) {
      closeHardModal();
    }
  }

  // --- Game Logic ---
  const correctAnswer = "15"; // The correct answer for the closure puzzle
  options.forEach(button => {
    button.addEventListener('click', () => {
      // Disable all buttons and remove outline styles
      options.forEach(btn => {
          btn.disabled = true;
          btn.classList.remove('btn-outline-info');
      });
      
      if (button.innerText === correctAnswer) {
        button.classList.add('btn-success'); 
        feedback.innerText = 'Excellent! You understand Python closures.';
        feedback.className = 'egotech-hard-feedback egotech-hard-correct';
      } else {
        button.classList.add('btn-danger'); 
        feedback.innerText = `Incorrect. The answer is "${correctAnswer}" (due to closure preserving 'x').`;
        feedback.className = 'egotech-hard-feedback egotech-hard-incorrect';
        // Highlight the correct answer
        options.forEach(btn => {
            if (btn.innerText === correctAnswer) {
                btn.classList.add('btn-success');
            }
        });
      }
    });
  });
});
</script>