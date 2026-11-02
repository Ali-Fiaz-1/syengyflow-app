

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow - Template</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --light-bg: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
 
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }


</style>
  
</head>
<body>
            @extends('employeeheader')

@section('title', 'Employee Dashboard - OyaGroup')

@section('content')
 
 <div class="flex justify-center items-center">
<style>
/* Make table scrollable on small screens */
@media (max-width: 640px) {
  table thead {
    display: none;
  }

  table, table tbody, table tr, table td {
    display: block;
    width: 100%;
  }

  table tr {
    margin-bottom: 1rem;
    border-bottom: 2px solid #e5e7eb; /* gray-200 */
    padding-bottom: 0.5rem;
  }

  table td {
    text-align: right;
    padding-left: 50%;
    position: relative;
  }

  table td::before {
    content: attr(data-label);
    position: absolute;
    left: 1rem;
    width: 45%;
    padding-left: 0.5rem;
    font-weight: 600;
    text-align: left;
    color: #4b5563; /* gray-600 */
  }
}
</style>

<main class="flex-1 mx-auto max-w-5xl p-4 sm:p-6 md:p-8">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
      <i class="fas fa-file-invoice-dollar text-blue-600"></i>
      My Expense History
    </h2>
    <a href="{{ route('expenses.exportExcel', [
          'department' => $department ?? 'all',
          'project' => $project ?? 'all',
          'start_date' => request('start_date'),
          'end_date' => request('end_date')
        ]) }}"
       class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition w-full sm:w-auto">
      <i class="fas fa-file-excel mr-2"></i> Download Excel
    </a>
  </div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
      $cards = [
        ['title'=>'Initial Balance','amount'=>$employee->initial_balance,'color'=>'blue'],
        ['title'=>'Funds Added','amount'=>$totalFundsAdded,'color'=>'green'],
        ['title'=>'Total Spent','amount'=>$totalExpenseUsed,'color'=>'red'],
        ['title'=>'Remaining Balance','amount'=>$remainingBalance,'color'=>'sky']
      ];
    @endphp

    @foreach($cards as $card)
      <div class="p-5 border-l-4 border-{{ $card['color'] }}-600 bg-white rounded-lg shadow hover:shadow-md transition flex justify-between items-center">
        <div>
          <p class="text-sm text-gray-500">{{ $card['title'] }}</p>
          <p class="text-xl font-bold text-gray-900">{{ number_format($card['amount'], 2) }}</p>
        </div>
        <div class="p-3 bg-{{ $card['color'] }}-100 rounded-lg flex items-center justify-center">
          <i class="fas fa-wallet text-{{ $card['color'] }}-600 text-2xl"></i>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Filter Form -->
  <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-center gap-4 mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
    <input type="date" name="start_date" value="{{ request('start_date') }}" 
           class="w-full sm:w-auto border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
    <input type="date" name="end_date" value="{{ request('end_date') }}" 
           class="w-full sm:w-auto border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
      <i class="fas fa-filter mr-1"></i> Filter
    </button>
    @if($department && $project)
      <a href="{{ route('expenses.exportExcel', [
            'department' => $department,
            'project' => $project,
            'start_date' => request('start_date'),
            'end_date' => request('end_date')
          ]) }}" 
         class="w-full sm:w-auto px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium inline-flex items-center justify-center">
        <i class="fas fa-file-excel mr-2"></i> Download Excel
      </a>
    @endif
  </form>

  @foreach($expenses as $category => $items)
 <!-- Table Container -->
<div class="overflow-x-auto w-full bg-white shadow-lg rounded-xl border border-gray-200">
  <table class="w-full min-w-max divide-y divide-gray-200 text-sm text-gray-700">
    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
      <tr>
        <th class="px-4 py-3 text-left whitespace-nowrap">Tracking #</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Date</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Employee</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Project</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Client</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">PO #</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Category</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Subcategory</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Nested Subcategory</th>
        <th class="px-4 py-3 text-right whitespace-nowrap">Amount</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Bill Status</th>
        <th class="px-4 py-3 text-left whitespace-nowrap">Payment Mode</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
      @foreach($items as $exp)
        <tr class="hover:bg-indigo-50/20 text-start transition duration-100">
          <td class="px-4 text-start py-3 font-medium whitespace-nowrap">{{ $exp->tracking_number ?? 'N/A' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->date ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->employee->name ?? 'N/A' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->project_name ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->client_name ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->po_number ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->expense_category ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->expense_subcategory ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->expense_nested_subcategory ?? '-' }}</td>
          <td class="px-4 text-start py-3 text-right font-bold text-red-700 whitespace-nowrap">{{ number_format($exp->amount ?? 0, 2) }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->bill_status ?? '-' }}</td>
          <td class="px-4 text-start py-3 whitespace-nowrap">{{ $exp->mode_of_payment ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>


  @endforeach

  <!-- Category Totals -->
  <div class="bg-white shadow-lg rounded-xl p-6 mt-10 border border-gray-200">
    <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Category Totals</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
      <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
        <p class="text-gray-500">Office Expense</p>
        <p class="font-bold text-gray-800 text-lg mt-1">{{ number_format($totals['office'] ?? 0, 2) }}</p>
      </div>
      <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
        <p class="text-gray-500">Project Expense</p>
        <p class="font-bold text-gray-800 text-lg mt-1">{{ number_format($totals['project'] ?? 0, 2) }}</p>
      </div>
      <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
        <p class="text-gray-500">Personal Expense</p>
        <p class="font-bold text-gray-800 text-lg mt-1">{{ number_format($totals['personal'] ?? 0, 2) }}</p>
      </div>
      <div class="p-4 bg-blue-100 rounded-lg border border-blue-300">
        <p class="text-blue-600 font-medium">Grand Total</p>
        <p class="text-2xl font-bold text-blue-800 mt-1">{{ number_format($totals['overall'] ?? 0, 2) }}</p>
      </div>
    </div>
  </div>

</main>


 </div>
@endsection
 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <!-- Sidebar Toggle Script -->
 
</body>
</html>
