@extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funds Management - {{ $employee->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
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
        .dashboard-header {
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

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee-info {
            color: var(--text-light);
            font-size: 1.1rem;
            margin: 8px 0 0 0;
        }

        /* Tabs Navigation */
        .tabs-container {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .tabs-header {
            background: #f8fafc;
            padding: 0;
            border-bottom: 1px solid var(--border);
        }

        .tabs-nav {
            display: flex;
            gap: 0;
        }

        .tab-btn {
            flex: 1;
            padding: 20px 30px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .tab-btn:hover {
            background: rgba(30, 64, 175, 0.05);
            color: var(--primary);
        }

        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background: rgba(30, 64, 175, 0.08);
        }

        /* Tab Content */
        .tab-content {
            display: none;
            padding: 30px;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text);
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: var(--card-bg);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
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

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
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
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #e2e8f0;
            transform: translateX(-3px);
        }

        /* Table Styles */
        .history-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card-bg);
        }

        .history-table th {
            background: #f1f5f9;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--text);
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        .history-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text);
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .history-table tr:hover {
            background: #f8fafc;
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
        }

        .balance-warning {
            color: var(--warning);
            font-weight: 600;
        }

        .balance-danger {
            color: var(--danger);
            font-weight: 600;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px 15px;
            }
            
            .dashboard-header {
                padding: 20px;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .dashboard-title {
                font-size: 1.6rem;
            }
            
            .tabs-nav {
                flex-direction: column;
            }
            
            .tab-btn {
                padding: 15px 20px;
                justify-content: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .history-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Employee
        </a>

        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <div>
                    <h1 class="dashboard-title">
                        <i class="fas fa-money-bill-wave"></i>
                        Funds Management
                    </h1>
                    <div class="employee-info">
                        <strong>{{ $employee->name }}</strong> 
                        <span class="badge badge-primary">
                            <i class="fas fa-id-card"></i>
                            {{ $employee->employee_id }}
                        </span>
                        | Department: 
                        <span class="badge badge-success">
                            {{ $employee->department }}
                        </span>
                        | Current Balance: 
                        <span class="{{ $employee->remaining_balance < 100 ? 'balance-danger' : ($employee->remaining_balance < 500 ? 'balance-warning' : 'balance-positive') }}">
                            {{ number_format($employee->remaining_balance, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-number">{{ number_format($employee->remaining_balance, 2) }}</div>
                    <div class="stat-label">Current Balance</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="stat-number">{{ $funds->count() }}</div>
                    <div class="stat-label">Total Funds </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-label">{{ $employee->department }}</div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="tabs-container" x-data="{ activeTab: 'add-funds' }">
            <div class="tabs-header">
                <div class="tabs-nav">
                    <button 
                        class="tab-btn" 
                        :class="{ 'active': activeTab === 'add-funds' }"
                        @click="activeTab = 'add-funds'"
                    >
                        <i class="fas fa-plus-circle"></i>
                        Add Funds
                    </button>
                    <button 
                        class="tab-btn" 
                        :class="{ 'active': activeTab === 'view-history' }"
                        @click="activeTab = 'view-history'"
                    >
                        <i class="fas fa-history"></i>
                        View History
                    </button>
                </div>
            </div>

            <!-- Add Funds Tab -->
            <div class="tab-content" :class="{ 'active': activeTab === 'add-funds' }" id="add-funds">
                <form method="POST" action="{{ route('employees.funds.add', $employee) }}">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="form-group">
                            <label class="form-label">Amount to Add</label>
                            <input 
                                class="form-input" 
                                type="number" 
                                step="0.01" 
                                min="1" 
                                name="amount" 
                                placeholder="Enter amount"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Current Balance</label>
                            <div class="form-input" style="background: #f8fafc; color: var(--text-light);">
                                {{ number_format($employee->remaining_balance, 2) }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Transaction Note (Optional)</label>
                        <textarea 
                            class="form-input form-textarea" 
                            name="note" 
                            placeholder="Enter reason or reference for this transaction"
                            rows="3"
                        ></textarea>
                    </div>

                    <div style="text-align: right; margin-top: 30px;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-plus"></i>
                            Add Funds
                        </button>
                    </div>
                </form>
            </div>

            <!-- View History Tab -->
            <div class="tab-content" :class="{ 'active': activeTab === 'view-history' }" id="view-history">
                @if($funds->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h3>No Transaction History</h3>
                        <p>No fund allocations have been made for this employee yet.</p>
                    </div>
                @else
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Amount Added</th>
                                <th>Balance Before</th>
                                <th>Balance After</th>
                                <th>Notes</th>
                                 <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($funds as $f)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text);">
                                            {{ $f->created_at->format('M j, Y') }}
                                        </div>
                                       
                                    </td>
                                    <td class="balance-positive">
                                        +{{ number_format($f->amount, 2) }}
                                    </td>
                                    <td>
                                        {{ number_format($f->before_balance, 2) }}
                                    </td>
                                    <td class="balance-positive">
                                        {{ number_format($f->after_balance, 2) }}
                                    </td>
                                    <td>
                                        @if($f->note)
                                            <div style="color: var(--text);">{{ $f->note }}</div>
                                        @else
                                            <span style="color: var(--text-light); font-style: italic;">No note</span>
                                        @endif
                                    </td>
                                    <td class="action-cell space-x-2">
    <!-- Edit Employee -->
    

   

  <!-- Edit & Delete Funds (if employee has funds) -->
@if($employee->fundAllocations->count() > 0)
    @foreach($employee->fundAllocations as $fund)
        <div class="d-flex gap-2 mt-1">
            <!-- Edit button -->
            <a href="{{ route('employees.funds.edit', $fund) }}" class="btn btn-sm btn-success">
                <i class="fas fa-edit"></i> Edit
            </a>

            <!-- Delete button -->
            <form action="{{ route('employees.funds.delete', $fund) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this fund?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    @endforeach
@endif

</td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Auto-focus on amount input when Add Funds tab is active
        document.addEventListener('alpine:init', () => {
            Alpine.data('tabs', () => ({
                activeTab: 'add-funds',
                
                init() {
                    // Focus on amount input when Add Funds tab becomes active
                    this.$watch('activeTab', (value) => {
                        if (value === 'add-funds') {
                            setTimeout(() => {
                                const amountInput = document.querySelector('input[name="amount"]');
                                if (amountInput) {
                                    amountInput.focus();
                                }
                            }, 300);
                        }
                    });
                }
            }));
        });

        // Add form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const amountInput = document.querySelector('input[name="amount"]');
            
            if (form && amountInput) {
                form.addEventListener('submit', function(e) {
                    const amount = parseFloat(amountInput.value);
                    if (amount <= 0) {
                        e.preventDefault();
                        alert('Please enter a valid amount greater than 0.');
                        amountInput.focus();
                    }
                });
            }
        });
    </script>
</body>
</html>

@endsection