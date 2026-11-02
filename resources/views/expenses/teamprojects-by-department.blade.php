<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects Dashboard - {{ $department }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #6c757d;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
            --light: #f8f9fa;
            --dark: #343a40;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .dashboard-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 30px;
            border: none;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1.75rem 2rem;
            border-bottom: none;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--success), var(--info));
        }

        .card-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-header h2 i {
            font-size: 1.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        .department-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-left: 1rem;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-2px);
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary);
            font-weight: 500;
        }

        /* Projects Table */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .projects-table {
            width: 100%;
            border-collapse: collapse;
        }

        .projects-table thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .projects-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .projects-table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid #f1f5f9;
        }

        .projects-table tbody tr:hover {
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .projects-table td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
        }

        .project-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 1.05rem;
        }

        .expense-amount {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--dark);
        }

        .btn-view {
            background: linear-gradient(135deg, var(--success), #24a138);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--secondary);
        }

        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }

        .btn-create {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 0.875rem 1.75rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(67, 97, 238, 0.4);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 0 15px;
            }

            .card-header {
                padding: 1.5rem;
            }

            .card-header h2 {
                font-size: 1.5rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .stats-overview {
                grid-template-columns: 1fr;
            }

            .projects-table th,
            .projects-table td {
                padding: 1rem;
            }

            .header-actions {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .projects-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2>
                            <i class="fas fa-folder-open"></i>
                            Projects Overview
                            <span class="department-badge">{{ $department }}</span>
                        </h2>
                        <p class="mb-0 mt-2 opacity-90">Manage and monitor all projects within the department</p>
                    </div>
                </div>
                
                <div class="header-actions">
                    <a class="btn-back" href="{{ route('expenses.index') }}">
                        <i class="fas fa-arrow-left"></i>
                        Back to Expenses
                    </a>
                    
                    <div class="d-flex gap-2">
                        <button class="btn btn-light">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <button class="btn btn-light">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Stats Overview -->
                <div class="stats-overview">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="stat-number">{{ count($projects) }}</div>
                        <div class="stat-label">Total Projects</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--success), #24a138);">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-number">
                            ₨{{ number_format($projects->sum('total_amount'), 2) }}
                        </div>
                        <div class="stat-label">Total Expenses</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--info), #138da0);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-number">
                            ₨{{ number_format($projects->avg('total_amount'), 2) }}
                        </div>
                        <div class="stat-label">Average per Project</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--warning), #e6ac00);">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number">
                            {{ $projects->count() > 0 ? $projects->max('total_amount') ? 'High' : 'N/A' : 'N/A' }}
                        </div>
                        <div class="stat-label">Budget Status</div>
                    </div>
                </div>

                <!-- Projects Table -->
                <div class="table-container">
                    @if(count($projects) > 0)
                        <table class="projects-table">
                            <thead>
                                <tr>
                                    <th>Project Details</th>
                                    <th>Total Expense</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projects as $project)
                                    <tr>
                                        <td>
                                            <div class="project-name">{{ $project->project_name }}</div>
                                        </td>
                                        <td>
                                            <div class="expense-amount">₨{{ number_format($project->total_amount, 2) }}</div>
                                            <small class="text-muted">
                                                @if($project->total_amount > 100000)
                                                    <span class="text-danger">High Budget</span>
                                                @elseif($project->total_amount > 50000)
                                                    <span class="text-warning">Medium Budget</span>
                                                @else
                                                    <span class="text-success">Low Budget</span>
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <a class="btn-view" 
                                               href="{{ route('expenses.byProject', [$department, $project->project_name]) }}">
                                                <i class="fas fa-eye"></i>
                                                View Expenses
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <h3>No Projects Found</h3>
                            <p>There are no projects available for the {{ $department }} department.</p>
                            <a href="#" class="btn-create">
                                <i class="fas fa-plus"></i>
                                Create First Project
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Additional Info -->
                @if(count($projects) > 0)
                    <div class="mt-4 p-3 bg-light rounded">
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary me-2"></i>Department Summary</h5>
                                <p class="mb-1">Total Projects: <strong>{{ count($projects) }}</strong></p>
                                <p class="mb-1">Total Department Expenses: <strong>₨{{ number_format($projects->sum('total_amount'), 2) }}</strong></p>
                                <p class="mb-0">Average Project Cost: <strong>₨{{ number_format($projects->avg('total_amount'), 2) }}</strong></p>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-chart-pie text-success me-2"></i>Budget Distribution</h5>
                                <p class="mb-1">High Budget Projects: <strong>{{ $projects->where('total_amount', '>', 100000)->count() }}</strong></p>
                                <p class="mb-1">Medium Budget Projects: <strong>{{ $projects->whereBetween('total_amount', [50000, 100000])->count() }}</strong></p>
                                <p class="mb-0">Low Budget Projects: <strong>{{ $projects->where('total_amount', '<', 50000)->count() }}</strong></p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation to stat cards
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>