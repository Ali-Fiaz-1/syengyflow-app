<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Invoices - {{ $projectName }} | Ocentra Group</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .dashboard-container {
            max-width: 1200px;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background: #1e40af;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.25rem;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }
        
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
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .client-name {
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
        
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .action-btn:hover {
            background: #1e3a8a;
            transform: translateY(-1px);
        }
        
        .total-amount {
            background: #f0f9ff;
            padding: 1.5rem 2rem;
            border-top: 1px solid #e2e8f0;
            text-align: right;
            font-weight: 600;
            color: #1e293b;
            font-size: 1.1rem;
        }
        
        .total-amount .amount {
            color: #059669;
            font-size: 1.25rem;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .invoices-table {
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
                    <p class="page-subtitle">Financial overview for {{ $projectName }}</p>
                </div>
                
                <div class="project-info">
                    <div class="project-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="project-details">
                        <h3>{{ $projectName }}</h3>
                        <p>{{ $invoices->count() }} Invoices • Total: PKR {{ number_format($totalAmount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="stat-number">{{ $invoices->count() }}</div>
                <div class="stat-label">Total Invoices</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-number">PKR {{ number_format($totalAmount, 2) }}</div>
                <div class="stat-label">Total Amount</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-number">{{ $invoices->groupBy('date')->count() }}</div>
                <div class="stat-label">Invoice Dates</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">{{ $invoices->groupBy('client_name')->count() }}</div>
                <div class="stat-label">Unique Clients</div>
            </div>
        </div>

        @if($invoices->count())
            <!-- Invoices Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">
                        <i class="fas fa-list"></i>
                        Invoice Details
                    </h2>
                </div>

                <table class="invoices-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice No</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Date</th>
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
                                {{ \Carbon\Carbon::parse($invoice->date)->format('d M Y') }}
                            </td>
                            <td>
                                <a href="{{ route('invoices.show', $invoice->id) }}" class="action-btn">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Total Amount -->
                <div class="total-amount">
                    Project Total: <span class="amount">PKR {{ number_format($totalAmount, 2) }}</span>
                </div>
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
                    <a href="{{ route('invoices.create') }}" class="action-btn">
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
</body>
</html>