<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Retro Tic Tac Toe</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');

  body {
    font-family: 'Press Start 2P', cursive;
    background: #222;
    color: #39ff14;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    user-select: none;
  }
  .game-container {
    text-align: center;
    background: #111;
    padding: 30px 40px;
    border: 4px solid #39ff14;
    box-shadow:
      0 0 10px #39ff14,
      inset 0 0 20px #0f0;
    border-radius: 12px;
  }
  h1 {
    margin-bottom: 25px;
    font-size: 18px;
    letter-spacing: 2px;
    color: #39ff14;
  }
  #board {
    display: grid;
    grid-template-columns: repeat(3, 90px);
    grid-template-rows: repeat(3, 90px);
    gap: 8px;
    margin-bottom: 20px;
  }
  .cell {
    background: #222;
    border: 3px solid #39ff14;
    box-shadow:
      inset 2px 2px 5px #0f0,
      inset -2px -2px 5px #060;
    font-size: 48px;
    color: #39ff14;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: background 0.2s ease, color 0.2s ease;
    text-shadow:
      0 0 5px #39ff14,
      0 0 10px #39ff14;
  }
  .cell:hover:not(.disabled) {
    background: #39ff14;
    color: #111;
    text-shadow: none;
  }
  .cell.disabled {
    cursor: default;
    color: #0f0;
    opacity: 0.8;
  }
  #status {
    font-size: 14px;
    height: 24px;
    margin-bottom: 15px;
    color: #39ff14;
    letter-spacing: 1px;
  }
  button {
    font-family: 'Press Start 2P', cursive;
    font-size: 13px;
    background: #222;
    color: #39ff14;
    border: 3px solid #39ff14;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    letter-spacing: 1px;
    box-shadow:
      0 0 10px #39ff14,
      inset 0 0 15px #0f0;
    transition: background 0.3s ease, color 0.3s ease;
  }
  button:hover {
    background: #39ff14;
    color: #111;
    box-shadow:
      0 0 20px #39ff14,
      inset 0 0 25px #0f0;
  }
</style>
</head>
<body>

<div class="game-container">
  <h1>TIC TAC TOE</h1>
  <div id="board"></div>
  <div id="status"></div>
  <button onclick="startGame()">RESTART</button>
</div>

<script>
  const boardElement = document.getElementById('board');
  const statusElement = document.getElementById('status');

  let board = ['', '', '', '', '', '', '', '', ''];
  let gameOver = false;

  const winCombos = [
    [0,1,2],[3,4,5],[6,7,8],
    [0,3,6],[1,4,7],[2,5,8],
    [0,4,8],[2,4,6]
  ];

  function startGame() {
    board.fill('');
    gameOver = false;
    statusElement.textContent = "YOUR TURN";
    renderBoard();
  }

  function renderBoard() {
    boardElement.innerHTML = '';
    board.forEach((cell, idx) => {
      const div = document.createElement('div');
      div.classList.add('cell');
      if (cell) {
        div.textContent = cell;
        div.classList.add('disabled');
      } else if (!gameOver) {
        div.addEventListener('click', () => playerMove(idx));
      } else {
        div.classList.add('disabled');
      }
      boardElement.appendChild(div);
    });
  }

  function playerMove(idx) {
    if (board[idx] === '' && !gameOver) {
      board[idx] = 'X';
      renderBoard();
      if (checkWin('X')) {
        statusElement.textContent = 'YOU WIN! ★';
        gameOver = true;
        return;
      } else if (isDraw()) {
        statusElement.textContent = 'DRAW!';
        gameOver = true;
        return;
      }
      statusElement.textContent = 'COMPUTER\'S TURN...';
      setTimeout(computerMove, 600);
    }
  }

  function computerMove() {
    if (gameOver) return;
    let avail = board.map((v,i) => v === '' ? i : null).filter(i => i !== null);
    if (avail.length === 0) return;

    // Random move AI
    let move = avail[Math.floor(Math.random() * avail.length)];
    board[move] = 'O';
    renderBoard();

    if (checkWin('O')) {
      statusElement.textContent = 'COMPUTER WINS! ☠';
      gameOver = true;
    } else if (isDraw()) {
      statusElement.textContent = 'DRAW!';
      gameOver = true;
    } else {
      statusElement.textContent = 'YOUR TURN';
    }
  }

  function checkWin(player) {
    return winCombos.some(combo => combo.every(i => board[i] === player));
  }

  function isDraw() {
    return board.every(cell => cell !== '');
  }

  startGame();
</script>

</body>
</html>
