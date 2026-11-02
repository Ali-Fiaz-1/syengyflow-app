<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }

        .slip-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* Header Styles */
        .slip-header {
            background: #ffffff;
            border-left: 4px solid #1e40af;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 0 8px 8px 0;
        }

        .slip-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .slip-header p {
            color: #64748b;
            margin: 8px 0 0 0;
            font-size: 1.1rem;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: #1e40af;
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
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Salary Table */
        .salary-table-container {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-header {
            background: #f8fafc;
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .salary-table th {
            background: #f1f5f9;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .salary-table td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
        }

        .salary-table tr:last-child td {
            border-bottom: none;
        }

        .salary-table tr:hover {
            background: #f8fafc;
        }

        .month-cell {
            font-weight: 600;
            color: #1e293b;
        }

        .salary-amount {
            font-weight: 700;
            color: #059669;
            font-size: 1.1rem;
        }

        .designation-cell {
            color: #64748b;
        }

        .action-cell {
            text-align: right;
        }

        .view-btn {
            background: #1e40af;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .view-btn:hover {
            background: #1e3a8a;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            background: #ffffff;
            padding: 60px 40px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #475569;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .empty-state p {
            color: #64748b;
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .status-processed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .slip-container {
                padding: 20px 15px;
            }
            
            .slip-header {
                padding: 20px;
            }
            
            .slip-header h1 {
                font-size: 1.6rem;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .salary-table {
                display: block;
                overflow-x: auto;
            }
            
            .table-header {
                padding: 15px 20px;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }
            
            .slip-header {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
            
            .salary-table-container {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }
    </style>
</head>
<body>
    <div class="slip-container">
        <!-- Header -->
        <div class="slip-header">
            <h1>
                <i class="fas fa-file-invoice-dollar"></i>
                Salary Slips
            </h1>
            <p>Access your monthly salary information and download pay slips</p>
        </div>

        <!-- Quick Stats -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-number">{{ $salarySlips->count() }}</div>
                <div class="stat-label">Total Slips</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-number">{{ date('Y') }}</div>
                <div class="stat-label">Current Year</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-label">syergyflow </div>
            </div>
        </div>

        <!-- Salary Slips Table -->
        @if($salarySlips->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h3>No Salary Slips Available</h3>
                <p>Your salary slips will appear here once they are processed by the HR department.</p>
            </div>
        @else
            <div class="salary-table-container">
                <div class="table-header">
                    <h2>Monthly Salary Records</h2>
                </div>
                <table class="salary-table">
                    <thead>
                        <tr>
                            <th>Pay Period</th>
                            <th>Employee ID</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Net Salary</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salarySlips as $slip)
                        <tr>
                            <td class="month-cell">
                                <i class="fas fa-calendar text-blue-600 mr-2"></i>
                                {{ \Carbon\Carbon::parse($slip->month)->format('F Y') }}
                            </td>
                            <td>
                                <strong>{{ $slip->employee_id }}</strong>
                            </td>
                            <td class="designation-cell">
                                {{ $slip->designation }}
                            </td>
                            <td>
                                {{ $slip->department }}
                            </td>
                            <td class="salary-amount">
                                PKR {{ number_format($slip->net_salary, 2) }}
                            </td>
                            <td>
                                <span class="status-badge status-processed">
                                    <i class="fas fa-check-circle"></i>
                                    Processed
                                </span>
                            </td>
                            <td class="action-cell flex space-x-2">
                                <!-- Edit Button -->
    {{-- Edit Button --}}
@can('slip-edit')
    <a href="{{ route('salary-slips.edit', $slip->id) }}" class="edit-btn">
        <i class="fas fa-edit"></i> Edit
    </a>
@endcan

{{-- Delete Button --}}
@can('slip-delete')
    <form action="{{ route('salary-slips.destroy', $slip->id) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Are you sure you want to delete this salary slip?');">
        @csrf
        @method('DELETE')
        <button class="delete-btn" type="submit">
            <i class="fas fa-trash"></i> Delete
        </button>
    </form>
@endcan

{{-- View Button --}}
@can('slip-view-pdf')
    <a href="{{ route('salary-slips.show', $slip->id) }}" class="view-btn">
        <i class="fas fa-eye"></i> View
    </a>
@endcan


                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
<style>
    .view-btn, .edit-btn, .delete-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    color: #fff;
}

.view-btn {
    background-color: #007bff;
}
.view-btn:hover {
    background-color: #0056b3;
}

.edit-btn {
    background-color: #ffc107;
    color: #000;
}
.edit-btn:hover {
    background-color: #e0a800;
    color: #000;
}

.delete-btn {
    background-color: #dc3545;
}
.delete-btn:hover {
    background-color: #b02a37;
}

</style>
    <script>
        // Add professional interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth hover effects
            const tableRows = document.querySelectorAll('.salary-table tr');
            
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.2s ease';
                });
            });

            // Print functionality
            const printButtons = document.querySelectorAll('.print-btn');
            printButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    window.print();
                });
            });
        });
    </script>
</body>
</html>