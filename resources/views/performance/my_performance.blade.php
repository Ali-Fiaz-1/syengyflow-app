<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --primary-color: #4990F8;
            --primary-light: #e8f1ff;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --border-radius: 12px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), #3a7de0);
            color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-header::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .dashboard-header h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .filter-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            border: none;
        }
        
        .filter-card .form-select {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #e1e5eb;
            transition: var(--transition);
        }
        
        .filter-card .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(73, 144, 248, 0.25);
        }
        
        .filter-card .btn {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            background-color: var(--primary-color);
            border: none;
            transition: var(--transition);
        }
        
        .filter-card .btn:hover {
            background-color: #3a7de0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .summary-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
            border: none;
        }
        
        .summary-card h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .metric-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            height: 100%;
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .metric-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }
        
        .metric-card.task::before {
            background-color: var(--success-color);
        }
        
        .metric-card.evaluation::before {
            background-color: var(--info-color);
        }
        
        .metric-card.designation::before {
            background-color: var(--warning-color);
        }
        
        .metric-card.attendance::before {
            background-color: var(--primary-color);
        }
        
        .metric-card.target::before {
            background-color: var(--danger-color);
        }
        
        .metric-card.overall::before {
            background-color: var(--dark-color);
        }
        
        .metric-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .metric-card.task h5 {
            color: var(--success-color);
        }
        
        .metric-card.evaluation h5 {
            color: var(--info-color);
        }
        
        .metric-card.designation h5 {
            color: var(--warning-color);
        }
        
        .metric-card.attendance h5 {
            color: var(--primary-color);
        }
        
        .metric-card.target h5 {
            color: var(--danger-color);
        }
        
        .metric-card.overall h5 {
            color: var(--dark-color);
        }
        
        .metric-card p {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0;
        }
        
        .performance-table {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            margin-bottom: 2rem;
        }
        
        .performance-table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        .performance-table th {
            padding: 1rem;
            font-weight: 600;
            border: none;
        }
        
        .performance-table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #e9ecef;
        }
        
        .performance-table tbody tr {
            transition: var(--transition);
        }
        
        .performance-table tbody tr:hover {
            background-color: var(--primary-light);
        }
        
        .performance-table .month-label {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .performance-table .overall-score {
            font-weight: 700;
            color: var(--success-color);
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
        }
        
        .progress-ring {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
        }
        
        .progress-ring circle {
            fill: none;
            stroke-width: 6;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
        
        .progress-ring-bg {
            stroke: #e9ecef;
        }
        
        .progress-ring-circle {
            stroke-linecap: round;
            transition: stroke-dashoffset 0.5s ease;
        }
        
        .progress-value {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .metric-card {
                margin-bottom: 1rem;
            }
            
            .performance-table {
                font-size: 0.85rem;
            }
            
            .performance-table th, 
            .performance-table td {
                padding: 0.75rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4 mb-5">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3>My Performance Dashboard</h3>
                    <p class="mb-0">Analyze your progress and achievements across months</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="fas fa-chart-line fa-3x opacity-75"></i>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="filter-card">
            <form method="GET">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Select Month</label>
                        <select name="month" class="form-select">
                            @foreach($months as $m)
                                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($m)->format('F Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold d-md-none">Apply Filter</label>
                        <button class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Selected Month Summary -->
        <div class="summary-card">
            <h4>Performance Summary – {{ \Carbon\Carbon::parse($month)->format('F Y') }}</h4>
            <p class="text-muted">Overview of your performance for this month</p>

            <div class="row mt-4">
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card task">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['task'] / 100) }}" 
                                        style="stroke: var(--success-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['task'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['task'] }}%</h5>
                        <p>Tasks (5%)</p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card evaluation">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['evaluation'] / 100) }}" 
                                        style="stroke: var(--info-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['evaluation'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['evaluation'] }}%</h5>
                        <p>Evaluation (5%)</p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card designation">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['designation'] / 100) }}" 
                                        style="stroke: var(--warning-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['designation'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['designation'] }}%</h5>
                        <p>Designation (5%)</p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card attendance">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['attendance'] / 100) }}" 
                                        style="stroke: var(--primary-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['attendance'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['attendance'] }}%</h5>
                        <p>Attendance (5%)</p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card target">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['target'] / 100) }}" 
                                        style="stroke: var(--danger-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['target'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['target'] }}%</h5>
                        <p>Target (80%)</p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-4">
                    <div class="metric-card overall">
                        <div class="progress-ring">
                            <svg width="80" height="80">
                                <circle class="progress-ring-bg" r="35" cx="40" cy="40"></circle>
                                <circle class="progress-ring-circle" r="35" cx="40" cy="40" 
                                        stroke-dasharray="219.91" 
                                        stroke-dashoffset="{{ 219.91 - (219.91 * $selectedStats['overall'] / 100) }}" 
                                        style="stroke: var(--dark-color);"></circle>
                            </svg>
                            <div class="progress-value">{{ $selectedStats['overall'] }}%</div>
                        </div>
                        <h5>{{ $selectedStats['overall'] }}%</h5>
                        <p>Overall</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Months Performance -->
        <h4 class="section-title">Performance History</h4>
      <div class="bg-white shadow-md rounded-xl p-4 sm:p-6 mb-6 hover:shadow-lg transition">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
    <h3 class="text-lg sm:text-xl font-semibold text-gray-700">Monthly Performance</h3>
  </div>

  <!-- Table Container -->
  <div class="overflow-x-auto">
    <table class="min-w-full border border-gray-200 text-xs sm:text-sm md:text-base">
      <thead class="bg-gray-100 text-gray-700 uppercase text-[10px] sm:text-xs md:text-sm">
        <tr>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Month</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Task</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Evaluation</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Designation</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Attendance</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Target</th>
          <th class="py-2 px-3 sm:px-4 border-b text-left">Overall</th>
        </tr>
      </thead>

      <tbody class="text-gray-600">
        @forelse($performanceByMonth as $p)
          <tr class="hover:bg-gray-50 transition">
            <td class="py-2 px-3 sm:px-4 border-b whitespace-nowrap font-medium text-gray-800">
              {{ $p['month_label'] }}
            </td>
            <td class="py-2 px-3 sm:px-4 border-b">{{ $p['stats']['task'] }}%</td>
            <td class="py-2 px-3 sm:px-4 border-b">{{ $p['stats']['evaluation'] }}%</td>
            <td class="py-2 px-3 sm:px-4 border-b">{{ $p['stats']['designation'] }}%</td>
            <td class="py-2 px-3 sm:px-4 border-b">{{ $p['stats']['attendance'] }}%</td>
            <td class="py-2 px-3 sm:px-4 border-b">{{ $p['stats']['target'] }}%</td>
            <td class="py-2 px-3 sm:px-4 border-b">
              <span class="px-2 py-1 rounded-full text-[11px] sm:text-xs md:text-sm font-medium text-white
                {{ $p['stats']['overall'] >= 80 ? 'bg-green-500' :
                   ($p['stats']['overall'] >= 50 ? 'bg-yellow-500' : 'bg-red-500') }}">
                {{ $p['stats']['overall'] }}%
              </span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="py-6 text-gray-400 text-center">No performance data available.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Responsive Fine-Tuning -->
<style>
  .overflow-x-auto::-webkit-scrollbar {
    height: 6px;
  }
  .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: #c7c7c7;
    border-radius: 10px;
  }

  @media (max-width: 480px) {
    table {
      font-size: 12px !important;
    }
    th, td {
      padding: 0.4rem 0.5rem !important;
    }
    th:nth-child(3),
    td:nth-child(3),
    th:nth-child(4),
    td:nth-child(4) {
      display: none;
    }
  }
</style>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>