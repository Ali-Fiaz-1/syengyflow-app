<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Invoices - {{ $projectName }} | syergyflow </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .header-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .page-subtitle {
            color: #64748b;
            font-size: 1.1rem;
            margin: 0.5rem 0 0 0;
        }
        
        .project-info {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .project-icon {
            width: 50px;
            height: 50px;
            background: #1e40af;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }
        
        .project-details h3 {
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 0.25rem 0;
        }
        
        .project-details p {
            color: #64748b;
            margin: 0;
            font-size: 0.9rem;
        }
        
        /* Financial Summary Cards */
        .financial-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .summary-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .summary-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .summary-icon.primary { background: #dbeafe; color: #1e40af; }
        .summary-icon.warning { background: #fef3c7; color: #d97706; }
        .summary-icon.danger { background: #fee2e2; color: #dc2626; }
        .summary-icon.success { background: #d1fae5; color: #059669; }
        
        .summary-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #64748b;
            margin: 0;
        }
        
        .summary-amount {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0.25rem 0 0 0;
        }
        
        .amount-positive { color: #059669; }
        .amount-warning { color: #d97706; }
        .amount-danger { color: #dc2626; }
        .amount-primary { color: #1e40af; }
        
        /* Invoices Table */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        
        .table-header {
            background: #f8fafc;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .invoices-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        .invoices-table th {
            background: #f1f5f9;
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .invoices-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            color: #6b7280;
        }
        
        .invoices-table tr:last-child td {
            border-bottom: none;
        }
        
        .invoices-table tr:hover {
            background: #f8fafc;
        }
        
        .invoice-number {
            font-weight: 600;
            color: #1e40af;
        }
        
        .employee-name, .client-name {
            font-weight: 500;
            color: #1e293b;
        }
        
        .amount {
            font-weight: 600;
            color: #059669;
        }
        
        .payment-mode {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            background: #f1f5f9;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #64748b;
        }
        
        .date {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: #1e40af;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
        }
        
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d97706;
        }
        
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: #6b7280;
        }
        
        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .empty-description {
            color: #6b7280;
            margin-bottom: 2rem;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s;
        }
        
        .back-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .financial-summary {
                grid-template-columns: 1fr;
            }
            
            .invoices-table {
                display: block;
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

@section('title', 'Assign Knowledge of Skill - syergyflow ')

@section('content')
    <div class="dashboard-container">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Projects
        </a>

        <!-- Header -->
        <div class="header-card">
            <div class="header-content">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-file-invoice"></i>
                        Project Invoices
                    </h1>
                    <p class="page-subtitle">Financial overview and invoice management for {{ $projectName }}</p>
                </div>
                
                <div class="project-info">
                    <div class="project-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="project-details">
                        <h3>{{ $projectName }}</h3>
                        <p>{{ $invoices->count() }} Invoices • Active Project</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="financial-summary">
            <div class="summary-card">
                <div class="summary-header">
                    <div class="summary-icon primary">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div>
                        <h4 class="summary-title">Total PO Amount</h4>
                        <p class="summary-amount amount-primary">PKR {{ number_format($poAmount, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <div class="summary-icon warning">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <h4 class="summary-title">Total Invoiced</h4>
                        <p class="summary-amount amount-warning">PKR {{ number_format($totalInvoiceAmount, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <div class="summary-icon danger">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <div>
                        <h4 class="summary-title">Remaining PO</h4>
                        <p class="summary-amount amount-danger">PKR {{ number_format($remainingAmount, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-header">
                    <div class="summary-icon success">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h4 class="summary-title">Avg. Invoice</h4>
                        <p class="summary-amount amount-positive">PKR {{ number_format($invoices->avg('amount'), 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($invoices->count())
            <!-- Invoices Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">
                        <i class="fas fa-list"></i>
                        Invoice Details ({{ $invoices->count() }} Records)
                    </h2>
                </div>

                <table class="invoices-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice No</th>
                            <th>Employee</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="invoice-number">INV-{{ $invoice->id }}</span>
                            </td>
                            <td>
                                <span class="employee-name">{{ $invoice->employee_name ?? 'Not specified' }}</span>
                            </td>
                            <td>
                                <span class="client-name">{{ $invoice->client_name ?? 'Not specified' }}</span>
                            </td>
                            <td class="amount">PKR {{ number_format($invoice->amount, 2) }}</td>
                            <td>
                                <span class="payment-mode">
                                    <i class="fas fa-credit-card"></i>
                                    {{ $invoice->mode_of_payment ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="date">
                                {{ $invoice->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
    <!-- Edit -->
    <a href="{{ route('invoices.edit', $invoice->id) }}"
       class="inline-flex items-center px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
        <i class="fas fa-edit mr-1"></i> Edit
    </a>

    <!-- Delete -->
    <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this invoice?');">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">
            <i class="fas fa-trash mr-1"></i> Delete
        </button>
    </form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- Empty State -->
            <div class="table-container">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 class="empty-title">No Invoices Found</h3>
                    <p class="empty-description">
                        No invoices have been created for this project yet. 
                        Invoices will appear here once they are generated.
                    </p>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                        <i class="fas fa-plus"></i>
                        Create First Invoice
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Add row hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.invoices-table tbody tr');
            
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.2s ease';
                });
            });

            // Add loading animation
            const rows = document.querySelectorAll('.invoices-table tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
                row.classList.add('animate-fade-in');
            });
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            .animate-fade-in {
                animation: fadeInUp 0.4s ease-out both;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
    @endsection
</body>
</html>