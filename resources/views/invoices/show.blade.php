<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->id }} - Ocentra Group</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .dashboard-container {
            max-width: 1000px;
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
        
        .invoice-badge {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .main-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .info-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e40af;
            margin: 0 0 1rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            flex: 1;
        }
        
        .info-value {
            color: #1e293b;
            font-weight: 500;
            text-align: right;
            flex: 1;
        }
        
        .amount-highlight {
            font-size: 1.25rem;
            font-weight: 700;
            color: #059669;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-approved { background: #d1fae5; color: #059669; }
        .status-rejected { background: #fee2e2; color: #dc2626; }
        .status-draft { background: #e0e7ff; color: #3730a3; }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: #6b7280;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        
        .back-btn:hover {
            background: #4b5563;
            transform: translateY(-1px);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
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
            transform: translateY(-1px);
        }
        
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-1px);
        }
        
        .success-alert {
            background: #d1fae5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        @if(session('success'))
            <div class="success-alert">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Header -->
        <div class="header-card">
            <div class="header-content">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-file-invoice"></i>
                        Invoice Details
                    </h1>
                    <p class="page-subtitle">Complete invoice information and documentation</p>
                    <div class="invoice-badge" style="margin-top: 1rem;">
                        <i class="fas fa-hashtag"></i>
                        Invoice #{{ $invoice->id }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="main-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-project-diagram"></i>
                    {{ $invoice->project_name }}
                </h2>
            </div>

            <div class="card-body">
                <!-- Information Grid -->
                <div class="info-grid">
                    <!-- Employee Information -->
                    <div class="info-section">
                        <h3 class="section-title">
                            <i class="fas fa-user-tie"></i>
                            Employee Information
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Employee Name</span>
                            <span class="info-value">{{ $invoice->employee_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Employee Email</span>
                            <span class="info-value">{{ $invoice->employee_email }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Division Code</span>
                            <span class="info-value">{{ $invoice->division_code }}</span>
                        </div>
                    </div>

                    <!-- Project Information -->
                    <div class="info-section">
                        <h3 class="section-title">
                            <i class="fas fa-project-diagram"></i>
                            Project Information
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Project Name</span>
                            <span class="info-value">{{ $invoice->project_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Client Name</span>
                            <span class="info-value">{{ $invoice->client_name ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Invoice Date</span>
                            <span class="info-value">{{ $invoice->date }}</span>
                        </div>
                    </div>

                    <!-- Financial Information -->
                    <div class="info-section">
                        <h3 class="section-title">
                            <i class="fas fa-money-bill-wave"></i>
                            Financial Details
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Invoice Amount</span>
                            <span class="info-value amount-highlight">
                                PKR {{ number_format($invoice->amount, 2) }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Payment Mode</span>
                            <span class="info-value">{{ $invoice->mode_of_payment }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Invoice Status</span>
                            <span class="info-value">
                                <span class="status-badge status-{{ $invoice->status }}">
                                    <i class="fas fa-circle" style="font-size: 6px;"></i>
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <!-- PO Information -->
                    <div class="info-section">
                        <h3 class="section-title">
                            <i class="fas fa-file-contract"></i>
                            Purchase Order
                        </h3>
                        <div class="info-item">
                            <span class="info-label">PO ID</span>
                            <span class="info-value">{{ $invoice->po_id ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">PO Number</span>
                            <span class="info-value">{{ $invoice->po_number ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Comments</span>
                            <span class="info-value">{{ $invoice->comment ?? 'No comments' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{ route('invoices.index') }}" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to Invoices
                    </a>
                    <div style="display: flex; gap: 1rem; margin-left: auto;">
                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i>
                            Edit Invoice
                        </a>
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="fas fa-print"></i>
                            Print Invoice
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add print styles
        const style = document.createElement('style');
        style.textContent = `
            @media print {
                body {
                    background: white !important;
                }
                .dashboard-container {
                    padding: 0 !important;
                    margin: 0 !important;
                    max-width: none !important;
                }
                .back-btn, .btn-warning, .btn-primary:not(:last-child) {
                    display: none !important;
                }
                .main-card {
                    box-shadow: none !important;
                    border: 1px solid #ccc !important;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>