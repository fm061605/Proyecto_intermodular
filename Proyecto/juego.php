<?php
require 'includes/session.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="stylesheet" href="css/styles.css">
<title>Snake Game Fullscreen</title>
</head>
<body>
  <!-- Overlay del juego -->
  <div id="gameOverlay">
    <h1>Snake Game</h1>
    <p>Jugador: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
    <p>Puntaje: <span id="score">0</span></p>
    <p>Tiempo: <span id="time">0:00</span></p>
    <button id="start-btn">Iniciar Juego</button>
    <button id="restart-btn" onclick="restartGame()" style="display:none;">Reiniciar</button>
  </div>

  <!-- Canvas del juego -->
  <canvas id="gameCanvas"></canvas>

  <div id="generalUI">
      <button id="stats-btn" onclick="window.location.href='/stats.php'">Ver Estadísticas</button>
    <form id="logout-form" action="app/logout.php" method="POST">
      <button type="submit">Cerrar Sesión</button>
    </form>
  </div>

  <script>
    const canvas = document.getElementById('gameCanvas');
    const ctx = canvas.getContext('2d');
    const overlay = document.getElementById('gameOverlay');
    const scoreDisplay = document.getElementById('score');
    const startBtn = document.getElementById('start-btn');
    const restartBtn = document.getElementById('restart-btn');
    const timeDisplay = document.getElementById('time');

    const box = 20;
    const COLS =30;
    const ROWS = 20;
    let score = 0;
    let direction = 'RIGHT';
    let allowDirectionChange = true;
    let game;
    let timerInterval;
    let startTime;
    let gameOverFlag = false;
    let started = false;

    function resizeCanvas() {
  canvas.width = COLS * box;
  canvas.height = ROWS * box;
}
resizeCanvas();


    let snake = [
      { x: 9 * box, y: 10 * box },
      { x: 8 * box, y: 10 * box },
      { x: 7 * box, y: 10 * box },
    ];

    function generateFood() {
      let foodX, foodY;
      do {
        foodX = Math.floor(Math.random() * COLS) * box;
        foodY = Math.floor(Math.random() * ROWS) * box;
      } while (snake.some(s => s.x === foodX && s.y === foodY));
      return { x: foodX, y: foodY };
    }

    let food = generateFood();
    document.addEventListener('keydown', changeDirection);

    function changeDirection(e) {
      if (!allowDirectionChange || gameOverFlag) return;

      const key = e.keyCode;

      if (key === 37 && direction !== 'RIGHT') direction = 'LEFT';
      else if (key === 38 && direction !== 'DOWN') direction = 'UP';
      else if (key === 39 && direction !== 'LEFT') direction = 'RIGHT';
      else if (key === 40 && direction !== 'UP') direction = 'DOWN';
      allowDirectionChange = false;
    }

    function collision(head, array) {
      return array.some(s => s.x === head.x && s.y === head.y);
    }

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      // comida
      ctx.fillStyle = '#FF0000';
      ctx.fillRect(food.x, food.y, box, box);

      // serpiente
      for (let i = 0; i < snake.length; i++) {
        ctx.fillStyle = i === 0 ? '#00FF00' : '#00AA00';
        ctx.fillRect(snake[i].x, snake[i].y, box, box);
      }

      // nueva cabeza
      let headX = snake[0].x;
      let headY = snake[0].y;
      if (direction === 'LEFT') headX -= box;
      if (direction === 'RIGHT') headX += box;
      if (direction === 'UP') headY -= box;
      if (direction === 'DOWN') headY += box;
      const newHead = { x: headX, y: headY };

      // colisión
      if (
        newHead.x < 0 || newHead.x >= COLS * box ||
        newHead.y < 0 || newHead.y >= ROWS * box ||
        collision(newHead, snake)
      ) {
        gameOver();
        return;
      }

      snake.unshift(newHead);

      if (newHead.x === food.x && newHead.y === food.y) {
        score++;
        scoreDisplay.textContent = score;
        food = generateFood();
      } else {
        snake.pop();
      }

      allowDirectionChange = true;
    }

    function updateTime() {
      const elapsed = Math.floor((Date.now() - startTime) / 1000);
      const minutes = Math.floor(elapsed / 60);
      const seconds = elapsed % 60;
      timeDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    }

    function startTimer() {
      startTime = Date.now();
      timerInterval = setInterval(updateTime, 1000);
    }

    function stopTimer() {
      clearInterval(timerInterval);
    }

    function gameOver() {
      clearInterval(game);
      stopTimer(); 
      gameOverFlag = true;
      overlay.classList.remove('hidden');
      restartBtn.style.display = 'inline-block';

      // Guardar estadísticas en el servidor
      fetch('app/stats_logic.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          save: 1,
          user: '<?php echo $_SESSION['usuario']; ?>',
          score: score,
          time: timeDisplay.textContent
        })
      }).then(r => r.text()).then(console.log).catch(console.error);

      alert(`☠️ ¡Juego terminado! Tu puntuación: ${score}\nTiempo: ${timeDisplay.textContent}`);
    }

    function restartGame() {
      score = 0;
      direction = 'RIGHT';
      allowDirectionChange = true;
      gameOverFlag = false;
      started = true;
      snake = [
        { x: 9 * box, y: 10 * box },
        { x: 8 * box, y: 10 * box },
        { x: 7 * box, y: 10 * box },
      ];
      food = generateFood();
      scoreDisplay.textContent = score;
      timeDisplay.textContent = "0:00"; 
      restartBtn.style.display = 'none';
      startBtn.style.display = 'none';
      overlay.classList.add('hidden');
      startTimer(); 
      game = setInterval(draw, 100);
    }

    startBtn.addEventListener('click', () => {
      overlay.classList.add('hidden');
      started = true;
      startBtn.style.display = 'none';
      startTimer(); 
      game = setInterval(draw, 100);
    });
  </script>
</body>
</html>
