@extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $department }} Department - syergyflow </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --secondary: #64748b;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --text-light: #64748b;
        }

        body {
            background: var(--bg);
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        

        /* Header Styles */
        .department-header {
            background: var(--card-bg);
            border-left: 4px solid var(--primary);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 0 8px 8px 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .department-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .department-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin: 8px 0 0 0;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
            text-align: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 1.3rem;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Main Table Card */
        .table-card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .table-header {
            background: #f8fafc;
            padding: 24px 30px;
            border-bottom: 1px solid var(--border);
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Employees Table */
        .employees-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card-bg);
        }

        .employees-table th {
            background: #f1f5f9;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--text);
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        .employees-table td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text);
            transition: all 0.2s ease;
        }

        .employees-table tr:last-child td {
            border-bottom: none;
        }

        .employees-table tr:hover {
            background: #f8fafc;
        }

        .employees-table tr:hover td {
            transform: translateX(5px);
        }

        /* Employee Info */
        .employee-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .employee-details h4 {
            font-weight: 600;
            color: var(--text);
            margin: 0 0 2px 0;
            font-size: 0.95rem;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-primary {
            background: #dbeafe;
            color: var(--primary);
        }

        .badge-success {
            background: #d1fae5;
            color: var(--success);
        }

        /* Balance Styles */
        .balance-positive {
            color: var(--success);
            font-weight: 600;
            font-size: 1rem;
        }

        .balance-warning {
            color: var(--warning);
            font-weight: 600;
            font-size: 1rem;
        }

        .balance-danger {
            color: var(--danger);
            font-weight: 600;
            font-size: 1rem;
        }

        /* Action Buttons */
        .action-cell {
            text-align: right;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            padding: 60px 40px;
            text-align: center;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--text);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--text-light);
            font-size: 1rem;
            margin: 0;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #f1f5f9;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .back-btn:hover {
            background: #e2e8f0;
            transform: translateX(-3px);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .employees-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px 15px;
            }
            
            .department-header {
                padding: 20px;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .department-title {
                font-size: 1.6rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .employees-table td {
                padding: 15px 10px;
            }
            
            .btn {
                padding: 8px 16px;
                font-size: 0.85rem;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }
            
            .department-header,
            .table-card {
                box-shadow: none;
                border: 1px solid var(--border);
            }
            
            .btn {
                border: 1px solid var(--border);
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="department-header">
            <div class="header-content">
                <div>
                    <a href="{{ url()->previous() }}" class="back-btn mb-4">
                        <i class="fas fa-arrow-left"></i>
                        Back to Departments
                    </a>
                    <h1 class="department-title">
                        <i class="fas fa-building"></i>
                        {{ $department }} Department
                    </h1>
                    <p class="department-subtitle">Employee management and fund allocation</p>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">{{ $employees->count() }}</div>
                    <div class="stat-label">Total Employees</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                   <div class="stat-number">
    {{ number_format($employees->sum('remaining_balance'), 2) }}
</div>
<div class="stat-label">Total Available Balance</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-number">
                        {{ number_format($employees->sum('remaining_balance'), 2) }}
                    </div>
                    <div class="stat-label">Total Remaining Balance</div>
                </div>
            </div>
        </div>

        <!-- Employees Table -->
        <div class="table-card">
            <div class="table-header">
                <h2 class="table-title">
                    <i class="fas fa-list"></i>
                    Department Employees
                </h2>
            </div>

            @if($employees->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <h3>No Employees Found</h3>
                    <p>There are no employees in this department at the moment.</p>
                </div>
            @else
                <table class="employees-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Initial Balance</th>
                            <th>Remaining Balance</th>
                            <th class="action-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $e)
                        <tr>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        {{ strtoupper(substr($e->name, 0, 1)) }}
                                    </div>
                                    <div class="employee-details">
                                        <h4>{{ $e->name }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-primary">
                                    <i class="fas fa-id-card"></i>
                                    {{ $e->employee_id }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-success">
                                    {{ $e->department }}
                                </span>
                            </td>
                            <td class="balance-positive">
                                {{ number_format($e->initial_balance, 2) }}
                            </td>
                            <td class="{{ $e->remaining_balance < 100 ? 'balance-danger' : ($e->remaining_balance < 500 ? 'balance-warning' : 'balance-positive') }}">
                                {{ number_format($e->remaining_balance, 2) }}
                            </td>
                            <td class="action-cell">
                                <a class="btn btn-secondary" href="{{ route('employees.funds.form', $e) }}">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Manage Funds
                                </a>
                            </td>
                            <td class="action-cell space-x-2">
    <!-- Edit Employee -->
    <a href="{{ route('employees.edit', $e) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit
    </a>

    <!-- Delete Employee -->
    <form action="{{ route('employees.destroy', $e) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this employee?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Delete
        </button>
    </form>

   
</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script>
        // Add interactive functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('.employees-table tbody tr');
            
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.2s ease';
                });
            });

            // Add loading animation
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            .stat-card {
                animation: fadeInUp 0.6s ease-out both;
            }
            
            .employees-table tbody tr {
                animation: fadeInUp 0.5s ease-out both;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .employees-table tbody tr:nth-child(1) { animation-delay: 0.1s; }
            .employees-table tbody tr:nth-child(2) { animation-delay: 0.2s; }
            .employees-table tbody tr:nth-child(3) { animation-delay: 0.3s; }
            .employees-table tbody tr:nth-child(4) { animation-delay: 0.4s; }
            .employees-table tbody tr:nth-child(5) { animation-delay: 0.5s; }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>


@endsection