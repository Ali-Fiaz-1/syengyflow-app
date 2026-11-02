<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses Dashboard - {{ $department }} / {{ $project }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            --office-color: #4361ee;
            --project-color: #28a745;
            --personal-color: #ffc107;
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
            max-width: 1400px;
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
        }

        /* Filter Section */
        .filter-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }

        .filter-form {
            display: flex;
            gap: 1rem;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 0.75rem 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(67, 97, 238, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #24a138);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(40, 167, 69, 0.4);
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid;
            transition: var(--transition);
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .summary-card.office { border-left-color: var(--office-color); }
        .summary-card.project { border-left-color: var(--project-color); }
        .summary-card.personal { border-left-color: var(--personal-color); }
        .summary-card.total { border-left-color: var(--dark); }

        .summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            margin-bottom: 1rem;
        }

        .summary-icon.office { background: var(--office-color); }
        .summary-icon.project { background: var(--project-color); }
        .summary-icon.personal { background: var(--personal-color); }
        .summary-icon.total { background: var(--dark); }

        .summary-amount {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }

        .summary-label {
            font-size: 0.9rem;
            color: var(--secondary);
            font-weight: 500;
        }

        /* Category Sections */
        .category-section {
            margin-bottom: 2.5rem;
        }

        .category-header {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--primary);
        }

        .category-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Table Styling */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .expenses-table {
            width: 100%;
            border-collapse: collapse;
        }

        .expenses-table thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .expenses-table th {
            padding: 1rem 1.25rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .expenses-table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid #f1f5f9;
        }

        .expenses-table tbody tr:hover {
            background: #f8fafc;
        }

        .expenses-table td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .amount-cell {
            font-weight: 700;
            color: var(--dark);
        }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-paid { background: rgba(40, 167, 69, 0.1); color: var(--success); }
        .status-pending { background: rgba(255, 193, 7, 0.1); color: var(--warning); }
        .status-overdue { background: rgba(220, 53, 69, 0.1); color: var(--danger); }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-edit {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border: none;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-edit:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
            border: none;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-1px);
        }

        /* Chart Section */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 0 15px;
            }

            .card-header {
                padding: 1.5rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .filter-form {
                flex-direction: column;
            }

            .form-group {
                min-width: 100%;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }

            .table-container {
                overflow-x: auto;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
       @extends('employeeheader')

@section('title', 'Purchase Orders by Department')

@section('content')
    <div class="dashboard-container">
        <div class="dashboard-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h2>
                            <i class="fas fa-receipt"></i>
                            Expenses Dashboard
                            <span class="department-badge">{{ $department }} / {{ $project }}</span>
                        </h2>
                        <p class="mb-0 mt-2 opacity-90">Detailed expense tracking and management</p>
                    </div>
                    <a href="{{ route('expenses.exportExcel', [
                            'department' => $department,
                            'project' => $project,
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date')
                        ]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel"></i>
                        Download Excel
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" class="filter-form">
                        <div class="form-group">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i>
                                Apply Filters
                            </button>
                        </div>
                        <div class="form-group">
                            <a href="?" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-refresh"></i>
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card office">
                        <div class="summary-icon office">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="summary-amount">₨{{ number_format($totals['office'] ?? 0, 2) }}</div>
                        <div class="summary-label">Office Expenses</div>
                    </div>
                    
                    <div class="summary-card project">
                        <div class="summary-icon project">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="summary-amount">₨{{ number_format($totals['project'] ?? 0, 2) }}</div>
                        <div class="summary-label">Project Expenses</div>
                    </div>
                    
                    <div class="summary-card personal">
                        <div class="summary-icon personal">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="summary-amount">₨{{ number_format($totals['personal'] ?? 0, 2) }}</div>
                        <div class="summary-label">Personal Expenses</div>
                    </div>
                    
                    <div class="summary-card total">
                        <div class="summary-icon total">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="summary-amount">₨{{ number_format($totals['overall'] ?? 0, 2) }}</div>
                        <div class="summary-label">Total Expenses</div>
                    </div>
                </div>

                <!-- Expenses by Category -->
                @foreach($expenses as $category => $items)
                <div class="category-section">
                    <div class="category-header">
                        <h3 class="category-title">
                            <i class="fas fa-folder"></i>
                            {{ $category }} Expenses
                            <span class="badge bg-primary ms-2">{{ count($items) }} items</span>
                        </h3>
                    </div>

                    <div class="table-container">
                        <table class="expenses-table">
                            <thead>
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Client</th>
                                    <th>PO #</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Amount</th>
                                    <th>Bill Status</th>
                                    <th>Payment Mode</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $exp)
                                <tr>
                                    <td>
                                        <strong>{{ $exp->tracking_number }}</strong>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($exp->date)->format('M d, Y') }}</td>
                                    <td>
                                        <div class="fw-medium">{{ $exp->employee->name ?? 'N/A' }}</div>
                                    </td>
                                    <td>{{ $exp->client_name ?? '-' }}</td>
                                    <td>{{ $exp->po_number ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $exp->expense_category }}</span>
                                    </td>
                                    <td>
                                        @if($exp->expense_subcategory)
                                            <small class="text-muted">{{ $exp->expense_subcategory }}</small>
                                            @if($exp->expense_nested_subcategory)
                                                <br><small class="text-muted">{{ $exp->expense_nested_subcategory }}</small>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="amount-cell">₨{{ number_format($exp->amount, 2) }}</td>
                                    <td>
                                        @php
                                            $statusClass = 'status-pending';
                                            if($exp->bill_status === 'Paid') $statusClass = 'status-paid';
                                            if($exp->bill_status === 'Overdue') $statusClass = 'status-overdue';
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $exp->bill_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $exp->mode_of_payment }}</small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('expenses.edit', $exp->id) }}" class="btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this expense?');" 
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach

                <!-- Empty State -->
                @if(count($expenses) === 0)
                <div class="text-center py-5">
                    <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted">No Expenses Found</h3>
                    <p class="text-muted">No expenses match your current filters.</p>
                    <a href="?" class="btn btn-primary">
                        <i class="fas fa-refresh"></i>
                        Clear Filters
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation to summary cards
        document.addEventListener('DOMContentLoaded', function() {
            const summaryCards = document.querySelectorAll('.summary-card');
            
            summaryCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add row animation
            const tableRows = document.querySelectorAll('.expenses-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, index * 50);
            });
        });
    </script>
    @endsection
</body>
</html>