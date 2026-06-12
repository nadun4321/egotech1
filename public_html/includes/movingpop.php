<style>
/* Styles for the IQ Sliding Puzzle */
.iq-puzzle-overlay {
  display: none; /* Hidden by default */
  position: fixed; 
  z-index: 1055; /* Highest z-index to be on top of everything */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto; 
  background-color: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(6px);
}

.iq-puzzle-content {
  background-color: #f0f2f5;
  margin: 5% auto; 
  padding: 25px;
  border: 1px solid #ccc;
  width: 95%;
  max-width: 450px;
  border-radius: 15px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.15);
  position: relative;
  animation: iq-puzzle-slideIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  text-align: center;
}

@keyframes iq-puzzle-slideIn {
  from {transform: scale(0.9) translateY(-50px); opacity: 0;}
  to {transform: scale(1) translateY(0); opacity: 1;}
}

.iq-puzzle-close-button {
  color: #888;
  position: absolute;
  top: 10px;
  right: 20px;
  font-size: 35px;
  font-weight: bold;
}

.iq-puzzle-close-button:hover,
.iq-puzzle-close-button:focus {
  color: #333;
  text-decoration: none;
  cursor: pointer;
}

.iq-puzzle-content h3 {
    font-weight: 700;
    margin-bottom: 5px;
    color: #1c1e21;
}

#puzzle-board {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-gap: 5px;
    width: 100%;
    max-width: 400px;
    height: 400px; /* Force square aspect ratio */
    margin: 20px auto;
    padding: 5px;
    background-color: #778da9;
    border-radius: 10px;
    border: 3px solid #415a77;
}

.tile {
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.8rem;
    font-weight: bold;
    color: #fff;
    background-color: #1b263b;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s ease, background-color 0.2s ease;
    user-select: none; /* Prevents text selection on click */
}

.tile:hover {
    background-color: #0d1b2a;
    transform: scale(1.05);
}

.empty {
    background-color: transparent;
    cursor: default;
    box-shadow: none;
}
.empty:hover {
    transform: none;
    background-color: transparent;
}

#puzzle-controls {
    margin-top: 15px;
}
</style>

<div id="iq-puzzle-modal" class="iq-puzzle-overlay">
  <div class="iq-puzzle-content">
    <span id="iq-puzzle-close" class="iq-puzzle-close-button">&times;</span>
    <h3>Logic Challenge 🧠</h3>
    <p>Arrange the numbers in order from 1 to 15.</p>
    
    <div id="puzzle-board"></div>
    
    <div id="puzzle-controls">
        <button id="shuffle-button" class="btn btn-primary">Shuffle</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('iq-puzzle-modal');
  const closeButton = document.getElementById('iq-puzzle-close');
  const boardElement = document.getElementById('puzzle-board');
  const shuffleButton = document.getElementById('shuffle-button');

  const SIZE = 4;
  let board = [];
  let emptyTile = { row: SIZE - 1, col: SIZE - 1 };

  // --- Modal Control ---
  const showModal = () => modal && (modal.style.display = 'block');
  const closeModal = () => modal && (modal.style.display = 'none');

  if (!sessionStorage.getItem('iqPuzzleShown')) {
    setTimeout(() => {
        showModal();
        initPuzzle();
        sessionStorage.setItem('iqPuzzleShown', 'true');
    }, 15000); // Trigger after 15 seconds
  }

  closeButton && (closeButton.onclick = closeModal);
  window.onclick = (event) => {
    if (event.target == modal) closeModal();
  };

  // --- Puzzle Logic ---
  const createTile = (number) => {
    const tile = document.createElement('div');
    tile.classList.add('tile');
    if (number === null) {
      tile.classList.add('empty');
    } else {
      tile.textContent = number;
      tile.onclick = () => moveTile(tile);
    }
    return tile;
  };

  const drawBoard = () => {
    boardElement.innerHTML = '';
    for (let r = 0; r < SIZE; r++) {
      for (let c = 0; c < SIZE; c++) {
        boardElement.appendChild(createTile(board[r][c]));
      }
    }
  };

  const findTilePos = (tile) => {
    const num = parseInt(tile.textContent);
    for (let r = 0; r < SIZE; r++) {
      for (let c = 0; c < SIZE; c++) {
        if (board[r][c] === num) return { row: r, col: c };
      }
    }
  };

  const moveTile = (tile) => {
    const pos = findTilePos(tile);
    const dr = Math.abs(pos.row - emptyTile.row);
    const dc = Math.abs(pos.col - emptyTile.col);

    if ((dr === 1 && dc === 0) || (dr === 0 && dc === 1)) {
      board[emptyTile.row][emptyTile.col] = board[pos.row][pos.col];
      board[pos.row][pos.col] = null;
      emptyTile = pos;
      drawBoard();
      checkWin();
    }
  };
  
  const shuffle = () => {
    let numbers = Array.from({ length: SIZE * SIZE - 1 }, (_, i) => i + 1);
    // A simple, though not perfectly random, shuffle
    for(let i=0; i<1000; i++) {
        const neighbors = [];
        if (emptyTile.row > 0) neighbors.push({row: emptyTile.row - 1, col: emptyTile.col});
        if (emptyTile.row < SIZE - 1) neighbors.push({row: emptyTile.row + 1, col: emptyTile.col});
        if (emptyTile.col > 0) neighbors.push({row: emptyTile.row, col: emptyTile.col - 1});
        if (emptyTile.col < SIZE - 1) neighbors.push({row: emptyTile.row, col: emptyTile.col + 1});
        
        const move = neighbors[Math.floor(Math.random() * neighbors.length)];
        board[emptyTile.row][emptyTile.col] = board[move.row][move.col];
        board[move.row][move.col] = null;
        emptyTile = move;
    }
    drawBoard();
  };
  
  const checkWin = () => {
    let current = 1;
    for (let r = 0; r < SIZE; r++) {
        for (let c = 0; c < SIZE; c++) {
            if (current <= SIZE * SIZE - 1 && board[r][c] !== current++) return;
        }
    }
    setTimeout(() => alert('Congratulations! You solved the puzzle!'), 100);
  };

  const initPuzzle = () => {
    let count = 1;
    board = Array(SIZE).fill(null).map(() => Array(SIZE).fill(null));
    for (let r = 0; r < SIZE; r++) {
      for (let c = 0; c < SIZE; c++) {
        if (r === SIZE - 1 && c === SIZE - 1) {
          board[r][c] = null;
        } else {
          board[r][c] = count++;
        }
      }
    }
    shuffle();
  };

  shuffleButton && (shuffleButton.onclick = initPuzzle);
});
</script>