<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Pro | Enterprise Gaming Platform</title>
    <!-- CSRF Token for Laravel -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Professional CSS Reset and Base Styles */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --secondary: #10b981;
            --accent: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --darker: #0f172a;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #cbd5e1;
            --success: #10b981;
            --warning: #f59e0b;
            --info: #3b82f6;
            
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.12);
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            --radius: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: black;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 0;
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Professional Layout */
        .game-container {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            max-width: 1300px;
            width: 100%;
            background: var(--glass);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--glass-border);
            position: relative;
            z-index: 1;
        }

        /* Game Board with Professional Styling */
        .game-board {
            position: relative;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--darker);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #gameCanvas {
            background: var(--darker);
            display: block;
            width: 100%;
            height: auto;
            max-width: 700px;
            transition: var(--transition);
        }

        /* Professional UI Panel */
        .game-ui {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .panel {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--glass-border);
        }

        /* Header with Logo */
        .game-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .game-title {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .game-subtitle {
            color: var(--gray-light);
            font-size: 14px;
            font-weight: 500;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.6);
            border-radius: var(--radius);
            padding: 16px;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .stat-card:hover {
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .stat-label {
            font-size: 12px;
            color: var(--gray-light);
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--light);
        }

        .stat-value.highlight {
            color: var(--accent);
        }

        /* Progress Bar */
        .progress-container {
            margin-top: 8px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--gray-light);
            margin-bottom: 6px;
        }

        .progress-bar {
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        /* Controls Section */
        .controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 14px 16px;
            border-radius: var(--radius);
            color: white;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: var(--shadow);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid var(--glass-border);
        }

        .btn-secondary:hover {
            background: rgba(37, 99, 235, 0.2);
            border-color: var(--primary);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
        }

        /* Instructions Section */
        .instructions {
            font-size: 14px;
        }

        .instructions h3 {
            margin-bottom: 16px;
            color: var(--light);
            font-size: 16px;
            font-weight: 600;
        }

        .instructions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .instruction-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
        }

        .key {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid var(--glass-border);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 600;
            min-width: 40px;
            text-align: center;
        }

        /* Welcome and Game Over Screens */
        .screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            z-index: 10;
            padding: 40px;
            border-radius: var(--radius);
            backdrop-filter: blur(5px);
        }

        .screen h2 {
            font-size: 36px;
            margin-bottom: 16px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .screen p {
            margin-bottom: 12px;
            font-size: 16px;
            max-width: 80%;
            color: var(--gray-light);
        }

        .screen .btn {
            margin-top: 24px;
            min-width: 180px;
        }

        .game-over {
            display: none;
        }

        /* Achievement Notification */
        .achievement {
            position: fixed;
            top: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 16px 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            transform: translateX(120%);
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 320px;
        }

        .achievement.show {
            transform: translateX(0);
        }

        .achievement-icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        .achievement-content {
            flex: 1;
        }

        .achievement-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .achievement-desc {
            font-size: 13px;
            opacity: 0.9;
        }

        /* Leaderboard */
        .leaderboard {
            margin-top: 16px;
            width: 100%;
        }

        .leaderboard-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--light);
        }

        .leaderboard-list {
            list-style: none;
        }

        .leaderboard-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13px;
        }

        .leaderboard-item:last-child {
            border-bottom: none;
        }

        .leaderboard-rank {
            font-weight: 600;
            color: var(--accent);
            width: 20px;
        }

        .leaderboard-score {
            font-weight: 600;
        }

        /* Game Description Panel */
        .game-description {
            font-size: 14px;
            line-height: 1.6;
        }

        .game-description h3 {
            margin-bottom: 16px;
            color: var(--light);
            font-size: 16px;
            font-weight: 600;
        }

        .description-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .description-item:last-child {
            border-bottom: none;
        }

        .description-icon {
            font-size: 18px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .description-content {
            flex: 1;
        }

        .description-title {
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--light);
        }

        .description-text {
            font-size: 13px;
            color: var(--gray-light);
        }

        /* Active Status Indicators */
        .status-indicators {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: rgba(30, 41, 59, 0.6);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-indicator.active {
            background: rgba(37, 99, 235, 0.3);
            border: 1px solid var(--primary);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gray);
        }

        .status-dot.active {
            background: var(--success);
            box-shadow: 0 0 6px var(--success);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .game-container {
                grid-template-columns: 1fr;
                max-width: 700px;
            }
            
            .game-ui {
                order: -1;
            }
        }

        @media (max-width: 640px) {
            .game-container {
                padding: 20px;
            }
            
            .stats-grid, .controls, .instructions-grid {
                grid-template-columns: 1fr;
            }
            
            .panel {
                padding: 20px;
            }
            
            .status-indicators {
                flex-direction: column;
            }
        }

        /* Animations */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Professional Focus States */
        button:focus-visible, .power-up-card:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        /* Loading State */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }
    </style>
</head>
<body>
    
    <div class="achievement" id="achievement">
        <div class="achievement-icon">🏆</div>
        <div class="achievement-content">
            <div class="achievement-title">New High Score!</div>
            <div class="achievement-desc">You've reached 100 points!</div>
        </div>
    </div>

    <div class="game-container">
        <div class="game-board">
            <canvas id="gameCanvas" width="700" height="700"></canvas>
            
            <!-- Welcome Screen -->
            <div class="screen" id="welcomeScreen">
                <h2><i class="fas fa-gamepad"></i> Snake Pro</h2>
                <p class="game-subtitle">Enterprise Gaming Platform</p>
                <p>Use <strong>Arrow Keys</strong> to control the snake</p>
                <p>Press <strong>Spacebar</strong> to pause/resume the game</p>
                <p>Collect food and avoid collisions to maximize your score</p>
                <button class="btn" onclick="startGame()">
                    <i class="fas fa-play"></i> Start Game
                </button>
                
                <div class="leaderboard">
                    <div class="leaderboard-title">Top Scores</div>
                    <ul class="leaderboard-list" id="welcomeLeaderboard">
                        <li class="leaderboard-item">
                            <span class="leaderboard-rank">1.</span>
                            <span>Player 1</span>
                            <span class="leaderboard-score">450</span>
                        </li>
                        <li class="leaderboard-item">
                            <span class="leaderboard-rank">2.</span>
                            <span>Player 2</span>
                            <span class="leaderboard-score">380</span>
                        </li>
                        <li class="leaderboard-item">
                            <span class="leaderboard-rank">3.</span>
                            <span>Player 3</span>
                            <span class="leaderboard-score">320</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Game Over Screen -->
            <div class="screen game-over" id="gameOver">
                <h2>Game Over</h2>
                <p id="finalScore">Score: 0</p>
                <p id="finalLevel">Level: 1</p>
                <p id="performanceRating">Performance: Good</p>
                <button class="btn" onclick="restartGame()">
                    <i class="fas fa-redo"></i> Play Again
                </button>
            </div>
        </div>
        
        <div class="game-ui">
            <!-- Stats -->
            <div class="panel">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Score</div>
                        <div class="stat-value" id="currentScore">0</div>
                        <div class="progress-container">
                            <div class="progress-label">
                                <span>Next Level</span>
                                <span id="levelProgress">0/5</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" id="levelProgressBar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Level</div>
                        <div class="stat-value highlight" id="currentLevel">1</div>
                        <div class="progress-container">
                            <div class="progress-label">
                                <span>High Score</span>
                                <span id="highScore">0</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" id="highScoreProgress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Food Eaten</div>
                        <div class="stat-value" id="foodCount">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Time Played</div>
                        <div class="stat-value" id="timePlayed">0s</div>
                    </div>
                </div>
                
                <!-- Active Status Indicators -->
                <div class="status-indicators">
                    <div class="status-indicator" id="speedStatus">
                        <div class="status-dot"></div>
                        <span>Speed Boost</span>
                    </div>
                    <div class="status-indicator" id="doubleScoreStatus">
                        <div class="status-dot"></div>
                        <span>Double Score</span>
                    </div>
                </div>
            </div>
            
            <!-- Game Description -->
            <div class="panel game-description">
                <h3>Game Mechanics</h3>
                <div id="gameDescription">
                    <div class="description-item">
                        <div class="description-icon">🎯</div>
                        <div class="description-content">
                            <div class="description-title">Game Objective</div>
                            <div class="description-text">Control the snake to eat food and grow longer without hitting walls or yourself.</div>
                        </div>
                    </div>
                    <div class="description-item">
                        <div class="description-icon">⚡</div>
                        <div class="description-content">
                            <div class="description-title">Speed Boost System</div>
                            <div class="description-text">Every 5 foods eaten increases your speed. After 3 foods, speed returns to normal.</div>
                        </div>
                    </div>
                    <div class="description-item">
                        <div class="description-icon">⭐</div>
                        <div class="description-content">
                            <div class="description-title">Double Score</div>
                            <div class="description-text">Eating 3 foods during speed boost doubles your score for those foods.</div>
                        </div>
                    </div>
                    <div class="description-item">
                        <div class="description-icon">📈</div>
                        <div class="description-content">
                            <div class="description-title">Progressive Scoring</div>
                            <div class="description-text">Points per food: Level 1=10, Level 2=20, Level 3=30, Level 4=40.</div>
                        </div>
                    </div>
                </div>
            </div>
      
        </div>
    </div>

    <script>
        class ProfessionalSnakeGame {
            constructor() {
                this.canvas = document.getElementById('gameCanvas');
                this.ctx = this.canvas.getContext('2d');
                this.gridSize = 20;
                this.tileCount = this.canvas.width / this.gridSize;
                
                // Game state
                this.reset();
                this.setupEventListeners();
                
                // Show welcome screen initially
                this.showWelcomeScreen();
                
                // Load high score from localStorage
                this.highScore = parseInt(localStorage.getItem('snakeProHighScore') || 0);
                this.updateDisplay();
                
                // Game loop variables
                this.lastRenderTime = 0;
                this.gameLoopId = null;
                
                // Game mechanics variables
                this.foodCounter = 0; // Counts consecutive foods eaten
                this.speedBoostActive = false;
                this.speedBoostCounter = 0; // Counts foods eaten during speed boost
                this.doubleScoreActive = false;
                this.baseSpeed = 150; // Base game speed (ms per frame)
                this.normalSpeed = 150;
                this.boostSpeed = 100;
            }

            reset() {
                this.snake = [
                    {x: 10, y: 10}
                ];
                this.food = this.generateFood();
                this.dx = 0;
                this.dy = 0;
                this.score = 0;
                this.level = 1;
                this.foodEaten = 0;
                this.startTime = Date.now();
                this.gameRunning = false;
                this.gamePaused = false;
                
                // Reset game mechanics
                this.foodCounter = 0;
                this.speedBoostActive = false;
                this.speedBoostCounter = 0;
                this.doubleScoreActive = false;
                this.baseSpeed = this.normalSpeed;
                
                this.updateDisplay();
                this.updateStatusIndicators();
            }

            showWelcomeScreen() {
                document.getElementById('welcomeScreen').style.display = 'flex';
                document.getElementById('gameOver').style.display = 'none';
            }

            hideWelcomeScreen() {
                document.getElementById('welcomeScreen').style.display = 'none';
            }

            generateFood() {
                let newFood;
                let attempts = 0;
                do {
                    newFood = {
                        x: Math.floor(Math.random() * this.tileCount),
                        y: Math.floor(Math.random() * this.tileCount)
                    };
                    attempts++;
                    if (attempts > 100) {
                        break;
                    }
                } while (this.snake.some(segment => segment.x === newFood.x && segment.y === newFood.y));
                
                return newFood;
            }

            draw() {
                // Clear canvas with professional gradient
                const gradient = this.ctx.createLinearGradient(0, 0, this.canvas.width, this.canvas.height);
                gradient.addColorStop(0, '#0f172a');
                gradient.addColorStop(1, '#1e293b');
                this.ctx.fillStyle = gradient;
                this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

                // Draw subtle grid
                this.ctx.strokeStyle = 'rgba(255, 255, 255, 0.03)';
                this.ctx.lineWidth = 1;
                for (let x = 0; x < this.tileCount; x++) {
                    for (let y = 0; y < this.tileCount; y++) {
                        this.ctx.strokeRect(x * this.gridSize, y * this.gridSize, this.gridSize, this.gridSize);
                    }
                }

                // Draw snake with professional styling
                this.snake.forEach((segment, index) => {
                    if (index === 0) {
                        // Snake head
                        const headGradient = this.ctx.createRadialGradient(
                            segment.x * this.gridSize + this.gridSize/2,
                            segment.y * this.gridSize + this.gridSize/2,
                            0,
                            segment.x * this.gridSize + this.gridSize/2,
                            segment.y * this.gridSize + this.gridSize/2,
                            this.gridSize
                        );
                        
                        if (this.speedBoostActive) {
                            headGradient.addColorStop(0, '#f59e0b');
                            headGradient.addColorStop(1, '#d97706');
                        } else if (this.doubleScoreActive) {
                            headGradient.addColorStop(0, '#10b981');
                            headGradient.addColorStop(1, '#059669');
                        } else {
                            headGradient.addColorStop(0, '#3b82f6');
                            headGradient.addColorStop(1, '#2563eb');
                        }
                        
                        this.ctx.fillStyle = headGradient;
                        this.ctx.fillRect(segment.x * this.gridSize, segment.y * this.gridSize, this.gridSize, this.gridSize);
                        
                        // Head details (eyes)
                        this.ctx.fillStyle = '#1e293b';
                        this.ctx.fillRect(segment.x * this.gridSize + 4, segment.y * this.gridSize + 4, 4, 4);
                        this.ctx.fillRect(segment.x * this.gridSize + 12, segment.y * this.gridSize + 4, 4, 4);
                    } else {
                        // Snake body
                        const bodyGradient = this.ctx.createLinearGradient(
                            segment.x * this.gridSize, segment.y * this.gridSize,
                            (segment.x + 1) * this.gridSize, (segment.y + 1) * this.gridSize
                        );
                        
                        if (this.speedBoostActive) {
                            bodyGradient.addColorStop(0, '#fbbf24');
                            bodyGradient.addColorStop(1, '#f59e0b');
                        } else if (this.doubleScoreActive) {
                            bodyGradient.addColorStop(0, '#34d399');
                            bodyGradient.addColorStop(1, '#10b981');
                        } else {
                            bodyGradient.addColorStop(0, '#60a5fa');
                            bodyGradient.addColorStop(1, '#3b82f6');
                        }
                        
                        this.ctx.fillStyle = bodyGradient;
                        this.ctx.fillRect(segment.x * this.gridSize, segment.y * this.gridSize, this.gridSize, this.gridSize);
                        
                        // Body pattern
                        this.ctx.fillStyle = 'rgba(255, 255, 255, 0.2)';
                        this.ctx.fillRect(segment.x * this.gridSize + 4, segment.y * this.gridSize + 4, 3, 3);
                        this.ctx.fillRect(segment.x * this.gridSize + 13, segment.y * this.gridSize + 13, 3, 3);
                    }
                });

                // Draw food
                this.ctx.fillStyle = '#ef4444';
                this.ctx.beginPath();
                this.ctx.arc(
                    this.food.x * this.gridSize + this.gridSize/2,
                    this.food.y * this.gridSize + this.gridSize/2,
                    this.gridSize/2 - 2, 0, 2 * Math.PI
                );
                this.ctx.fill();
            }

            update(currentTime) {
                if (!this.gameRunning || this.gamePaused) return;

                // Calculate delta time for consistent movement
                if (!this.lastRenderTime) this.lastRenderTime = currentTime;
                const deltaTime = currentTime - this.lastRenderTime;
                
                // Adjust speed based on game mechanics
                let speed = this.baseSpeed;
                
                // Only update if enough time has passed
                if (deltaTime < speed) return;
                
                this.lastRenderTime = currentTime;

                const head = {x: this.snake[0].x + this.dx, y: this.snake[0].y + this.dy};

                // Wall collision (game over)
                if (head.x < 0 || head.x >= this.tileCount || head.y < 0 || head.y >= this.tileCount) {
                    this.gameOver();
                    return;
                }

                // Self collision (game over)
                for (let i = 1; i < this.snake.length; i++) {
                    if (head.x === this.snake[i].x && head.y === this.snake[i].y) {
                        this.gameOver();
                        return;
                    }
                }

                this.snake.unshift(head);

                // Food collision
                if (head.x === this.food.x && head.y === this.food.y) {
                    // Calculate base points based on level
                    let basePoints = 10;
                    if (this.level === 2) basePoints = 20;
                    else if (this.level === 3) basePoints = 30;
                    else if (this.level >= 4) basePoints = 40;
                    
                    let points = basePoints;
                    
                    // Double score if eating 3 foods during speed boost
                    if (this.speedBoostActive && this.speedBoostCounter >= 3) {
                        points *= 2;
                        this.doubleScoreActive = true;
                        this.showAchievement('Double Score!', 'Scored double points during speed boost!', '⭐');
                    } else {
                        this.doubleScoreActive = false;
                    }
                    
                    this.score += points;
                    this.foodEaten++;
                    this.foodCounter++;
                    
                    // Speed boost system: Every 5 foods increases speed
                    if (this.foodCounter >= 5) {
                        this.speedBoostActive = true;
                        this.baseSpeed = this.boostSpeed;
                        this.speedBoostCounter = 0;
                        this.showAchievement('Speed Boost!', 'Movement speed increased!', '⚡');
                    }
                    
                    // After 3 foods during speed boost, return to normal speed
                    if (this.speedBoostActive) {
                        this.speedBoostCounter++;
                        if (this.speedBoostCounter >= 3) {
                            this.speedBoostActive = false;
                            this.baseSpeed = this.normalSpeed;
                            this.foodCounter = 0;
                            this.doubleScoreActive = false;
                        }
                    }
                    
                    // Level up every 5 foods
                    if (this.foodEaten % 5 === 0) {
                        this.level++;
                        this.showAchievement(`Level ${this.level}`, 'Level up! Keep going!', '🚀');
                    }
                    
                    // Check for high score
                    if (this.score > this.highScore) {
                        this.highScore = this.score;
                        localStorage.setItem('snakeProHighScore', this.highScore);
                        
                        if (this.score >= 100 && this.score - points < 100) {
                            this.showAchievement('Centurion', 'Scored 100 points!', '🏆');
                        }
                        
                        if (this.score >= 500 && this.score - points < 500) {
                            this.showAchievement('Elite Player', 'Reached 500 points!', '⭐');
                        }
                    }
                    
                    this.food = this.generateFood();
                    this.updateStatusIndicators();
                } else {
                    this.snake.pop();
                }

                this.updateDisplay();
            }

            updateStatusIndicators() {
                const speedStatus = document.getElementById('speedStatus');
                const doubleScoreStatus = document.getElementById('doubleScoreStatus');
                
                if (this.speedBoostActive) {
                    speedStatus.classList.add('active');
                    speedStatus.querySelector('.status-dot').classList.add('active');
                } else {
                    speedStatus.classList.remove('active');
                    speedStatus.querySelector('.status-dot').classList.remove('active');
                }
                
                if (this.doubleScoreActive) {
                    doubleScoreStatus.classList.add('active');
                    doubleScoreStatus.querySelector('.status-dot').classList.add('active');
                } else {
                    doubleScoreStatus.classList.remove('active');
                    doubleScoreStatus.querySelector('.status-dot').classList.remove('active');
                }
            }

            showAchievement(title, description, icon) {
                const achievement = document.getElementById('achievement');
                achievement.querySelector('.achievement-icon').textContent = icon;
                achievement.querySelector('.achievement-title').textContent = title;
                achievement.querySelector('.achievement-desc').textContent = description;
                
                achievement.classList.add('show');
                
                setTimeout(() => {
                    achievement.classList.remove('show');
                }, 4000);
            }

            updateDisplay() {
                document.getElementById('currentScore').textContent = this.score;
                document.getElementById('currentLevel').textContent = this.level;
                document.getElementById('foodCount').textContent = this.foodEaten;
                document.getElementById('highScore').textContent = this.highScore;
                
                const timePlayed = Math.floor((Date.now() - this.startTime) / 1000);
                document.getElementById('timePlayed').textContent = timePlayed + 's';
                
                // Update progress bars
                const levelProgress = (this.foodEaten % 5) / 5 * 100;
                document.getElementById('levelProgressBar').style.width = levelProgress + '%';
                document.getElementById('levelProgress').textContent = (this.foodEaten % 5) + '/5';
                
                const highScoreProgress = Math.min(this.score / (this.highScore || 1) * 100, 100);
                document.getElementById('highScoreProgress').style.width = highScoreProgress + '%';
            }

            gameOver() {
                this.gameRunning = false;
                if (this.gameLoopId) {
                    cancelAnimationFrame(this.gameLoopId);
                    this.gameLoopId = null;
                }
                
                document.getElementById('finalScore').textContent = 'Score: ' + this.score;
                document.getElementById('finalLevel').textContent = 'Level: ' + this.level;
                
                // Performance rating
                let performance = 'Good';
                if (this.score >= 500) performance = 'Outstanding';
                else if (this.score >= 300) performance = 'Excellent';
                else if (this.score >= 200) performance = 'Great';
                else if (this.score >= 100) performance = 'Good';
                else performance = 'Keep Practicing';
                
                document.getElementById('performanceRating').textContent = 'Performance: ' + performance;
                document.getElementById('gameOver').style.display = 'flex';
                
                // Save score to server
                this.saveScore();
            }

            saveScore() {
                // This would typically save to a server/database
                console.log('Score saved:', this.score);
            }

            setupEventListeners() {
                document.addEventListener('keydown', (e) => {
                    // Allow controls even when paused
                    if (!this.gameRunning && 
                        e.key !== ' ' && e.key !== 'r' && e.key !== 'Enter') {
                        return;
                    }

                    const goingUp = this.dy === -1;
                    const goingDown = this.dy === 1;
                    const goingRight = this.dx === 1;
                    const goingLeft = this.dx === -1;

                    switch(e.key) {
                        case 'ArrowUp':
                            e.preventDefault();
                            if (!goingDown) {
                                this.dx = 0;
                                this.dy = -1;
                            }
                            break;
                        case 'ArrowDown':
                            e.preventDefault();
                            if (!goingUp) {
                                this.dx = 0;
                                this.dy = 1;
                            }
                            break;
                        case 'ArrowLeft':
                            e.preventDefault();
                            if (!goingRight) {
                                this.dx = -1;
                                this.dy = 0;
                            }
                            break;
                        case 'ArrowRight':
                            e.preventDefault();
                            if (!goingLeft) {
                                this.dx = 1;
                                this.dy = 0;
                            }
                            break;
                        case ' ':
                            e.preventDefault();
                            if (this.gameRunning) {
                                this.pauseGame();
                            }
                            break;
                        case 'r':
                        case 'R':
                            e.preventDefault();
                            this.resetGame();
                            this.startGame();
                            break;
                        case 'Enter':
                            e.preventDefault();
                            if (!this.gameRunning) {
                                this.startGame();
                            }
                            break;
                    }
                });
            }

            startGame() {
                if (!this.gameRunning) {
                    this.hideWelcomeScreen();
                    this.reset();
                    this.gameRunning = true;
                    this.startTime = Date.now();
                    this.lastRenderTime = 0;
                    this.gameLoop();
                    document.getElementById('startBtn').innerHTML = '<i class="fas fa-redo"></i> Restart';
                    document.getElementById('gameOver').style.display = 'none';
                }
            }

            pauseGame() {
                if (this.gameRunning) {
                    this.gamePaused = !this.gamePaused;
                    document.getElementById('pauseBtn').innerHTML = this.gamePaused ? 
                        '<i class="fas fa-play"></i> Resume' : '<i class="fas fa-pause"></i> Pause';
                }
            }

            resetGame() {
                if (this.gameLoopId) {
                    cancelAnimationFrame(this.gameLoopId);
                    this.gameLoopId = null;
                }
                this.reset();
                document.getElementById('gameOver').style.display = 'none';
                document.getElementById('startBtn').innerHTML = '<i class="fas fa-play"></i> Start';
                this.draw();
            }

            gameLoop(currentTime) {
                if (this.gameRunning) {
                    if (!this.gamePaused) {
                        this.update(currentTime);
                        this.draw();
                    }
                    this.gameLoopId = requestAnimationFrame((time) => this.gameLoop(time));
                }
            }
        }

        // Initialize game
        const game = new ProfessionalSnakeGame();

        // Global functions for buttons
        function startGame() {
            game.startGame();
        }

        function pauseGame() {
            game.pauseGame();
        }

        function resetGame() {
            game.resetGame();
        }

        function restartGame() {
            game.resetGame();
            startGame();
        }

        function confirmExit() {
            if (confirm('Are you sure you want to exit the game?')) {
                window.location.href = '/';
            }
        }

        // Initial draw
        game.draw();
    </script>
</body>
</html>