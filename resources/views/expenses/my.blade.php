<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>syergyflow  - Expense Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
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

        /* Power-ups Section */
        .power-ups {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .power-up-card {
            background: rgba(30, 41, 59, 0.6);
            border-radius: var(--radius);
            padding: 16px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid transparent;
        }

        .power-up-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary-light);
        }

        .power-up-card.active {
            background: rgba(37, 99, 235, 0.2);
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(37, 99, 235, 0.3);
        }

        .power-up-icon {
            font-size: 28px;
            margin-bottom: 8px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .power-up-name {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .power-up-desc {
            font-size: 12px;
            color: var(--gray-light);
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
            
            .stats-grid, .power-ups, .controls, .instructions-grid {
                grid-template-columns: 1fr;
            }
            
            .panel {
                padding: 20px;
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
<style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --border-radius: 10px;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px 0;
            color: var(--dark);
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 600;
            font-size: 1.25rem;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .profile-image-container {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .profile-image {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .profile-image:hover {
            transform: scale(1.03);
        }
        
        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 0.85rem;
            border-bottom-left-radius: 90px;
            border-bottom-right-radius: 90px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }
        
        .file-input-container {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .file-input {
            width: 100%;
            height: 50px;
            opacity: 0;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 2;
            cursor: pointer;
        }
        
        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background-color: white;
            border: 2px dashed #ced4da;
            border-radius: var(--border-radius);
            color: #6c757d;
            transition: var(--transition);
            height: 50px;
        }
        
        .file-input-label:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .file-input-label i {
            font-size: 1.25rem;
        }
        
        .file-name {
            font-size: 0.9rem;
            color: var(--dark);
            margin-top: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: var(--secondary);
            border: 2px solid var(--secondary);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
        }
        
        .btn-secondary:hover {
            background: var(--light);
            transform: translateY(-2px);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .requirements {
            background-color: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 1rem;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        
        .requirements h6 {
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .requirements ul {
            margin-bottom: 0;
            padding-left: 1.2rem;
        }
        
        .requirements li {
            margin-bottom: 0.25rem;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
            }
        }
        
        .form-control-file {
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .form-control-file:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc3545;
        }
    </style>
    <style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --light-bg: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background: #f8fafc;
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }


</style>
</head>
<body>
    <!-- Alert Container for displaying messages -->
   
<div class="layout">
    <!-- Header -->
    <header class="bg-blue-900 text-white flex items-center">
      <div class="header-content flex items-center justify-between w-full h-16">
        <button class="mobile-menu-toggle lg:hidden text-white text-2xl mr-4">
          <i class="fas fa-bars"></i>
        </button>
        <div class="flex-1">
          @include('employee.header')
        </div>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Sidebar -->
      <aside class="sidebar">
        @include('employee.menu')
      </aside>

      <!-- ✅ Empty main area for your future content -->
      <main class="flex-1 p-6 bg-gray-50">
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
            <!-- Header -->
            <div class="panel">
                <div class="game-header">
                    <div class="game-title">
                        <i class="fas fa-gamepad"></i> Snake Pro
                    </div>
                    <div class="game-version">v2.1.0</div>
                </div>
                <div class="game-subtitle">Professional Snake Gaming Experience</div>
            </div>
            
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
            </div>
            
            <!-- Power-ups -->
            <div class="panel">
                <h3>Active Power-ups</h3>
                <div class="power-ups">
                    <div class="power-up-card" id="speedBoost">
                        <div class="power-up-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="power-up-name">Speed Boost</div>
                        <div class="power-up-desc">Increases movement speed</div>
                    </div>
                    <div class="power-up-card" id="scoreMultiplier">
                        <div class="power-up-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="power-up-name">2x Score</div>
                        <div class="power-up-desc">Doubles points earned</div>
                    </div>
                </div>
            </div>
            
            <!-- Controls -->
            <div class="panel">
                <h3>Game Controls</h3>
                <div class="controls">
                    <button class="btn" onclick="startGame()" id="startBtn">
                        <i class="fas fa-play"></i> Start
                    </button>
                    <button class="btn btn-secondary" onclick="pauseGame()" id="pauseBtn">
                        <i class="fas fa-pause"></i> Pause
                    </button>
                    <button class="btn btn-secondary" onclick="resetGame()">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                    <button class="btn btn-danger" onclick="confirmExit()">
                        <i class="fas fa-times"></i> Exit
                    </button>
                </div>
            </div>
            
            <!-- Instructions -->
            <div class="panel instructions">
                <h3>How to Play</h3>
                <div class="instructions-grid">
                    <div class="instruction-item">
                        <div class="key">↑</div>
                        <span>Move Up</span>
                    </div>
                    <div class="instruction-item">
                        <div class="key">↓</div>
                        <span>Move Down</span>
                    </div>
                    <div class="instruction-item">
                        <div class="key">←</div>
                        <span>Move Left</span>
                    </div>
                    <div class="instruction-item">
                        <div class="key">→</div>
                        <span>Move Right</span>
                    </div>
                    <div class="instruction-item">
                        <div class="key">Space</div>
                        <span>Pause/Resume</span>
                    </div>
                    <div class="instruction-item">
                        <div class="key">R</div>
                        <span>Restart Game</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

      </main>

      <!-- Right Profile -->
      <aside class="right-profile hidden lg:block">
        <div class="mt-2 sticky top-6">
          @include('employee.profile')
        </div>
      </aside>
    </div>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay"></div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
                this.highScore = localStorage.getItem('snakeProHighScore') || 0;
                this.updateDisplay();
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
                this.speedMultiplier = 1;
                this.scoreMultiplier = 1;
                this.powerUps = {
                    speed: { active: false, duration: 0 },
                    score: { active: false, duration: 0 }
                };
                
                this.updateDisplay();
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
                        y: Math.floor(Math.random() * this.tileCount),
                        type: Math.random() > 0.85 ? 'special' : 'normal'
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
                        
                        if (this.powerUps.speed.active) {
                            headGradient.addColorStop(0, '#f59e0b');
                            headGradient.addColorStop(1, '#d97706');
                        } else if (this.powerUps.score.active) {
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
                        
                        if (this.powerUps.speed.active) {
                            bodyGradient.addColorStop(0, '#fbbf24');
                            bodyGradient.addColorStop(1, '#f59e0b');
                        } else if (this.powerUps.score.active) {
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

                // Draw food with professional styling
                if (this.food.type === 'special') {
                    // Special food (golden)
                    this.ctx.fillStyle = '#f59e0b';
                    this.ctx.beginPath();
                    this.ctx.arc(
                        this.food.x * this.gridSize + this.gridSize/2,
                        this.food.y * this.gridSize + this.gridSize/2,
                        this.gridSize/2 - 1, 0, 2 * Math.PI
                    );
                    this.ctx.fill();
                    
                    // Glow effect for special food
                    this.ctx.shadowColor = '#f59e0b';
                    this.ctx.shadowBlur = 15;
                    this.ctx.fill();
                    this.ctx.shadowBlur = 0;
                } else {
                    // Normal food
                    this.ctx.fillStyle = '#ef4444';
                    this.ctx.beginPath();
                    this.ctx.arc(
                        this.food.x * this.gridSize + this.gridSize/2,
                        this.food.y * this.gridSize + this.gridSize/2,
                        this.gridSize/2 - 2, 0, 2 * Math.PI
                    );
                    this.ctx.fill();
                }
            }

            update() {
                if (!this.gameRunning || this.gamePaused) return;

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
                    let points = 10;
                    
                    if (this.food.type === 'special') {
                        points = 50;
                        this.activateRandomPowerUp();
                    }
                    
                    this.score += points * this.level * this.scoreMultiplier;
                    this.foodEaten++;
                    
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
                } else {
                    this.snake.pop();
                }

                // Update power-up timers
                this.updatePowerUps();
                this.updateDisplay();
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

            activateRandomPowerUp() {
                const powerUpType = Math.random() > 0.5 ? 'speed' : 'score';
                
                if (powerUpType === 'speed') {
                    this.powerUps.speed.active = true;
                    this.powerUps.speed.duration = 10000;
                    this.speedMultiplier = 1.5;
                    document.getElementById('speedBoost').classList.add('active');
                    this.showAchievement('Speed Boost', 'Movement speed increased!', '⚡');
                } else {
                    this.powerUps.score.active = true;
                    this.powerUps.score.duration = 8000;
                    this.scoreMultiplier = 2;
                    document.getElementById('scoreMultiplier').classList.add('active');
                    this.showAchievement('Score Multiplier', 'Points doubled!', '⭐');
                }
            }

            updatePowerUps() {
                if (this.powerUps.speed.active) {
                    this.powerUps.speed.duration -= 16;
                    if (this.powerUps.speed.duration <= 0) {
                        this.powerUps.speed.active = false;
                        this.speedMultiplier = 1;
                        document.getElementById('speedBoost').classList.remove('active');
                    }
                }
                
                if (this.powerUps.score.active) {
                    this.powerUps.score.duration -= 16;
                    if (this.powerUps.score.duration <= 0) {
                        this.powerUps.score.active = false;
                        this.scoreMultiplier = 1;
                        document.getElementById('scoreMultiplier').classList.remove('active');
                    }
                }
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
                const saveUrl = '{{ route("snake.saveScore") }}';
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                const scoreData = {
                    score: this.score,
                    level: this.level,
                    food_eaten: this.foodEaten,
                    time_played: Math.floor((Date.now() - this.startTime) / 1000),
                    _token: csrfToken
                };

                fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(scoreData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Network response was not ok: ${response.status} ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Score saved successfully:', data);
                })
                .catch(error => {
                    console.error('Error saving score:', error);
                });
            }

            setupEventListeners() {
                document.addEventListener('keydown', (e) => {
                    if ((!this.gameRunning || this.gamePaused) && 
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
                this.reset();
                document.getElementById('gameOver').style.display = 'none';
                document.getElementById('startBtn').innerHTML = '<i class="fas fa-play"></i> Start';
                this.draw();
            }

            gameLoop() {
                if (this.gameRunning && !this.gamePaused) {
                    this.update();
                    this.draw();
                    
                    // Adjust speed based on level and power-ups
                    let baseSpeed = Math.max(80, 200 - (this.level * 15));
                    const speed = baseSpeed / this.speedMultiplier;
                    
                    setTimeout(() => this.gameLoop(), speed);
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

