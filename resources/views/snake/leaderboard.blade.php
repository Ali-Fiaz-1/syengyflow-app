<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Game Leaderboard | Professional Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --radius: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: var(--light);
            line-height: 1.6;
        }

        .professional-header {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--gray-light);
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        /* Professional Cards */
        .pro-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow);
            transition: var(--transition);
            overflow: hidden;
            height: 100%;
        }

        .pro-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .pro-card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .pro-card-body {
            padding: 1.5rem;
        }

        /* Rank Badges */
        .rank-badge {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }

        .rank-1 {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #000;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
        }

        .rank-2 {
            background: linear-gradient(135deg, #C0C0C0, #A0A0A0);
            color: #000;
            box-shadow: 0 0 10px rgba(192, 192, 192, 0.4);
        }

        .rank-3 {
            background: linear-gradient(135deg, #CD7F32, #A66A28);
            color: #fff;
            box-shadow: 0 0 10px rgba(205, 127, 50, 0.4);
        }

        .rank-other {
            background: rgba(30, 41, 59, 0.8);
            color: var(--light);
            border: 1px solid var(--glass-border);
        }

        /* Player Cards */
        .player-card {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: var(--radius);
            margin-bottom: 0.75rem;
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .player-card:hover {
            background: rgba(37, 99, 235, 0.1);
            border-color: var(--primary);
        }

        .player-info {
            flex: 1;
            margin-left: 1rem;
        }

        .player-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--light);
        }

        .player-department {
            font-size: 0.85rem;
            color: var(--gray-light);
        }

        .player-score {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--accent);
        }

        /* Department Sections */
        .department-section {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .department-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .department-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .department-title {
            font-weight: 600;
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .department-stats {
            font-size: 0.85rem;
            color: var(--gray-light);
        }

        /* Statistics Cards */
        .stat-card {
            background: rgba(30, 41, 59, 0.6);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            border: 1px solid transparent;
            transition: var(--transition);
            height: 100%;
        }

        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-primary { color: var(--primary); }
        .stat-success { color: var(--success); }
        .stat-warning { color: var(--warning); }
        .stat-danger { color: var(--danger); }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-pro {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow);
        }

        .btn-pro:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
        }

        .btn-pro-outline {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: var(--light);
        }

        .btn-pro-outline:hover {
            background: rgba(37, 99, 235, 0.1);
            border-color: var(--primary);
            color: var(--light);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray-light);
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-pro {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }

        /* Animation for rank changes */
        @keyframes highlight {
            0% { background-color: rgba(59, 130, 246, 0); }
            50% { background-color: rgba(59, 130, 246, 0.3); }
            100% { background-color: rgba(59, 130, 246, 0); }
        }

        .highlight {
            animation: highlight 2s ease;
        }

        /* Filter and Search */
        .filter-section {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--glass-border);
        }

        .filter-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--light);
        }

        .filter-options {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid var(--glass-border);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            color: var(--light);
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-btn.active {
            background: var(--primary);
            border-color: var(--primary);
        }

        .filter-btn:hover:not(.active) {
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <!-- Professional Header -->
    <header class="professional-header">
        <div class="dashboard-container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div class="mb-3 mb-md-0">
                    <h1 class="page-title">
                        <i class="fas fa-trophy me-2"></i>Snake Game Leaderboard
                    </h1>
                    <p class="page-subtitle">Professional Gaming Analytics Dashboard</p>
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('snake.game') }}" class="btn-pro">
                        <i class="fas fa-gamepad"></i> Play Game
                    </a>
                    <a href="{{ route('home') }}" class="btn-pro btn-pro-outline">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="dashboard-container">
        <!-- Filter Section -->
        <div class="filter-section">
            <h5 class="filter-title">Filter Leaderboard</h5>
            <div class="filter-options">
                <button class="filter-btn active" data-filter="all">All Players</button>
                <button class="filter-btn" data-filter="top10">Top 10</button>
                <button class="filter-btn" data-filter="department">By Department</button>
                <button class="filter-btn" data-filter="today">Today</button>
                <button class="filter-btn" data-filter="week">This Week</button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Top Players -->
            <div class="col-lg-6">
                <div class="pro-card">
                    <div class="pro-card-header">
                        <h3 class="mb-0">
                            <i class="fas fa-crown me-2"></i>Top Players
                        </h3>
                    </div>
                    <div class="pro-card-body">
                        @if($leaderboard && $leaderboard->count() > 0)
                            @foreach($leaderboard as $index => $score)
                            <div class="player-card {{ $index < 3 ? 'highlight' : '' }}" data-rank="{{ $index + 1 }}">
                                <div class="rank-badge {{ $index < 3 ? 'rank-' . ($index + 1) : 'rank-other' }}">
                                    {{ $index + 1 }}
                                </div>
                                <div class="player-info">
                                    <div class="player-name">
                                        {{ $score->user->employeeDetail->employee_name ?? $score->user->name ?? 'Unknown User' }}
                                    </div>
                                    <div class="player-department">
                                        <i class="fas fa-building me-1"></i>
                                        {{ $score->user->employeeDetail->department ?? 'Unknown Department' }}
                                    </div>
                                </div>
                                <div class="player-score">
                                    {{ $score->max_score }}
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <h4>No Scores Yet</h4>
                                <p class="mb-4">Be the first to play and claim the top spot!</p>
                                <a href="{{ route('snake.game') }}" class="btn-pro">
                                    <i class="fas fa-gamepad"></i> Play Now
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Department Champions -->
            <div class="col-lg-6">
                <div class="pro-card">
                    <div class="pro-card-header">
                        <h3 class="mb-0">
                            <i class="fas fa-building me-2"></i>Department Champions
                        </h3>
                    </div>
                    <div class="pro-card-body">
                        @if($departmentLeaderboard && $departmentLeaderboard->count() > 0)
                            @foreach($departmentLeaderboard as $department => $scores)
                            <div class="department-section">
                                <div class="department-header">
                                    <h5 class="department-title">
                                        <i class="fas fa-chart-bar"></i> {{ $department }}
                                    </h5>
                                    <span class="department-stats">
                                        {{ $scores->count() }} players
                                    </span>
                                </div>
                                
                                @foreach($scores->take(3) as $score)
                                <div class="player-card">
                                    <div class="player-info">
                                        <div class="player-name">
                                            {{ $score->user->employeeDetail->employee_name ?? $score->user->name ?? 'Unknown User' }}
                                        </div>
                                    </div>
                                    <div class="player-score">
                                        {{ $score->max_score }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h4>No Department Scores</h4>
                                <p>Department rankings will appear once players from different departments start playing.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Game Statistics -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="pro-card">
                    <div class="pro-card-header">
                        <h3 class="mb-0">
                            <i class="fas fa-chart-line me-2"></i>Game Statistics
                        </h3>
                    </div>
                    <div class="pro-card-body">
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <div class="stat-card">
                                    <div class="stat-value stat-primary">
                                        {{ $leaderboard ? $leaderboard->count() : 0 }}
                                    </div>
                                    <div class="stat-label">Total Players</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-card">
                                    <div class="stat-value stat-success">
                                        {{ $leaderboard && $leaderboard->count() > 0 ? $leaderboard->max('max_score') : 0 }}
                                    </div>
                                    <div class="stat-label">Highest Score</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-card">
                                    <div class="stat-value stat-warning">
                                        {{ $leaderboard && $leaderboard->count() > 0 ? number_format($leaderboard->avg('max_score'), 0) : 0 }}
                                    </div>
                                    <div class="stat-label">Average Score</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-card">
                                    <div class="stat-value stat-danger">
                                        {{ \App\Models\SnakeScore::count() }}
                                    </div>
                                    <div class="stat-label">Games Played</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('snake.game') }}" class="btn-pro">
                <i class="fas fa-gamepad"></i> Play Snake Game
            </a>
            <a href="{{ route('home') }}" class="btn-pro btn-pro-outline">
                <i class="fas fa-home"></i> Back to Dashboard
            </a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Get filter type
                    const filterType = this.getAttribute('data-filter');
                    
                    // In a real application, you would make an AJAX request here
                    // to filter the leaderboard data based on the selected filter
                    console.log('Filtering by:', filterType);
                    
                    // For demo purposes, we'll just show a message
                    if (filterType !== 'all') {
                        alert(`Filtering by: ${filterType}. In a real application, this would update the leaderboard data.`);
                    }
                });
            });
            
            // Add highlight animation to top 3 players on page load
            const topPlayers = document.querySelectorAll('.player-card[data-rank="1"], .player-card[data-rank="2"], .player-card[data-rank="3"]');
            topPlayers.forEach(player => {
                setTimeout(() => {
                    player.classList.add('highlight');
                }, 500);
            });
        });
    </script>
</body>
</html>