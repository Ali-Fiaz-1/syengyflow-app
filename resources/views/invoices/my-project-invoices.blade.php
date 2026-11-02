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
    <style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      height: 8px;
      width: 8px;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    /* Mobile table responsive styles */
    @media (max-width: 640px) {
      .invoices-table thead {
        display: none;
      }
      .invoices-table, .invoices-table tbody, .invoices-table tr, .invoices-table td {
        display: block;
        width: 100%;
      }
      .invoices-table tr {
        margin-bottom: 1rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
      }
      .invoices-table td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      .invoices-table td:last-child {
        border-bottom: none;
      }
      .invoices-table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #1e293b;
      }
      .stats-grid {
        grid-template-columns: 1fr !important;
      }
    }
  </style>
</head>
<body>
   
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')


<div class="dashboard-container max-w-7xl mx-auto p-4 sm:p-6 lg:p-10">

    <!-- Header -->
    <div class="header-card bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500 text-white rounded-2xl shadow-lg p-6 sm:p-8 mb-8">
      <div class="header-content flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
        
        <div>
          <h1 class="page-title text-white text-2xl sm:text-3xl font-bold flex items-center gap-2">
            <i class="fas fa-file-invoice"></i>
            Project Invoices
          </h1>
          <p class="page-subtitle text-white/80 mt-2 text-sm sm:text-base">
            Financial overview for <span class="font-semibold">{{ $projectName }}</span>
          </p>
        </div>

        <div class="project-info flex items-center bg-white/10 backdrop-blur-md rounded-xl p-4 gap-4">
          <div class="project-icon text-3xl bg-white/20 rounded-full p-3">
            <i class="fas fa-project-diagram"></i>
          </div>
          <div class="project-details text-white ">
            <h3 class="text-lg  text-white font-semibold">{{ $projectName }}</h3>
            <p class="text-white text-sm">
              {{ $invoices->count() }} Invoices • Total: PKR {{ number_format($totalAmount, 2) }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-l-4 border-blue-500">
        <div class="stat-icon text-blue-600 text-3xl mb-2"><i class="fas fa-file-invoice"></i></div>
        <div class="stat-number text-2xl font-bold text-gray-800">{{ $invoices->count() }}</div>
        <div class="stat-label text-gray-500 text-sm">Total Invoices</div>
      </div>

      <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-l-4 border-green-500">
        <div class="stat-icon text-green-600 text-3xl mb-2"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-number text-xl font-bold text-gray-800">PKR {{ number_format($totalAmount, 2) }}</div>
        <div class="stat-label text-gray-500 text-sm">Total Amount</div>
      </div>

      <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-l-4 border-yellow-500">
        <div class="stat-icon text-yellow-600 text-3xl mb-2"><i class="fas fa-calendar"></i></div>
        <div class="stat-number text-2xl font-bold text-gray-800">{{ $invoices->groupBy('date')->count() }}</div>
        <div class="stat-label text-gray-500 text-sm">Invoice Dates</div>
      </div>

      <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-l-4 border-purple-500">
        <div class="stat-icon text-purple-600 text-3xl mb-2"><i class="fas fa-users"></i></div>
        <div class="stat-number text-2xl font-bold text-gray-800">{{ $invoices->groupBy('client_name')->count() }}</div>
        <div class="stat-label text-gray-500 text-sm">Unique Clients</div>
      </div>
    </div>

    <!-- Table or Empty -->
    @if($invoices->count())
    <div class="table-container bg-white rounded-xl shadow overflow-hidden">
      <div class="table-header border-b border-gray-200 px-6 py-4 bg-gray-50">
        <h2 class="table-title text-lg font-semibold text-gray-700 flex items-center gap-2">
          <i class="fas fa-list text-blue-600"></i>
          Invoice Details
        </h2>
      </div>

      <div class="overflow-x-auto">
        <table class="invoices-table min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Invoice No</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Client</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Payment Mode</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
              <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($invoices as $invoice)
            <tr class="hover:bg-blue-50 transition">
              <td class="px-6 py-4 whitespace-nowrap" data-label="#"> {{ $loop->iteration }} </td>
              <td class="px-6 py-4 whitespace-nowrap" data-label="Invoice No"> INV-{{ $invoice->id }} </td>
              <td class="px-6 py-4 whitespace-nowrap" data-label="Client">{{ $invoice->client_name ?? 'Not specified' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold" data-label="Amount">
                PKR {{ number_format($invoice->amount, 2) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap" data-label="Payment Mode">
                <i class="fas fa-credit-card text-blue-500 mr-2"></i>
                {{ $invoice->mode_of_payment ?? 'N/A' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap" data-label="Date">
                {{ \Carbon\Carbon::parse($invoice->date)->format('d M Y') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right" data-label="Actions">
                <a href="{{ route('invoices.show', $invoice->id) }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-md text-xs font-medium hover:bg-blue-700 transition">
                  <i class="fas fa-eye mr-2"></i>View
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="total-amount p-4 border-t border-gray-200 bg-gray-50 text-right text-sm sm:text-base">
        <span class="font-semibold text-gray-700">Project Total:</span>
        <span class="amount text-green-700 font-bold ml-2">PKR {{ number_format($totalAmount, 2) }}</span>
      </div>
    </div>

    @else
    <!-- Empty State -->
    <div class="table-container bg-white rounded-xl shadow text-center p-10">
      <div class="empty-icon text-5xl text-gray-300 mb-4">
        <i class="fas fa-file-invoice"></i>
      </div>
      <h3 class="text-xl font-semibold text-gray-700 mb-2">No Invoices Found</h3>
      <p class="text-gray-500 mb-4">
        No invoices have been created for this project yet.  
        Invoices will appear here once they are generated.
      </p>
      <a href="{{ route('invoices.create') }}" class="inline-flex items-center bg-blue-600 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>
        Create First Invoice
      </a>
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

