


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
  <!-- 🔹 Stats Overview -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-2xl shadow-lg p-6 text-center">
      <h4 class="text-lg font-semibold mb-2">Total Expenses</h4>
      <h2 class="text-3xl font-bold mb-1">{{ $totalExpenses }}</h2>
      <p class="text-sm opacity-90">Total Amount: 
        <span class="font-semibold">{{ number_format($stats['totalAmount'], 2) }}</span>
      </p>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-2xl shadow-lg p-6 text-center">
      <h4 class="text-lg font-semibold mb-2">Approved</h4>
      <h2 class="text-3xl font-bold mb-1">{{ $approvedExpenses }}</h2>
      <p class="text-sm opacity-90">Total Amount: 
        <span class="font-semibold">{{ number_format($stats['approvedAmount'], 2) }}</span>
      </p>
    </div>

    <div class="bg-gradient-to-r from-yellow-400 to-amber-500 text-white rounded-2xl shadow-lg p-6 text-center">
      <h4 class="text-lg font-semibold mb-2">Pending</h4>
      <h2 class="text-3xl font-bold mb-1">{{ $pendingExpensesCount }}</h2>
      <p class="text-sm opacity-90">Total Amount: 
        <span class="font-semibold">{{ number_format($stats['pendingAmount'], 2) }}</span>
      </p>
    </div>

    <div class="bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-2xl shadow-lg p-6 text-center">
      <h4 class="text-lg font-semibold mb-2">Rejected</h4>
      <h2 class="text-3xl font-bold mb-1">{{ $rejectedExpenses }}</h2>
      <p class="text-sm opacity-90">Total Amount: 
        <span class="font-semibold">{{ number_format($stats['rejectedAmount'], 2) }}</span>
      </p>
    </div>
  </div>

  <!-- ✅ Approved Expenses -->
  <div class="bg-white rounded-2xl shadow-lg mb-8 overflow-hidden">
    <div class="bg-green-500 text-white px-6 py-3 font-semibold text-lg">Approved Expenses</div>
    <div class="p-6 overflow-x-auto">
      @if($approvedExpensesList->count() > 0)
        <table class="w-full border-collapse text-sm">
          <thead>
            <tr class="bg-green-50 text-green-700">
              <th class="px-4 py-2 text-left">#</th>
              <th class="px-4 py-2 text-left">Department</th>
              <th class="px-4 py-2 text-left">Project</th>
              <th class="px-4 py-2 text-left">Client</th>
              <th class="px-4 py-2 text-left">Amount</th>
              <th class="px-4 py-2 text-left">Date</th>
            </tr>
          </thead>
          <tbody>
            @foreach($approvedExpensesList as $exp)
              <tr class="border-b hover:bg-green-50 transition">
                <td class="px-4 py-2">{{ $exp->id }}</td>
                <td class="px-4 py-2">{{ $exp->division_code }}</td>
                <td class="px-4 py-2">{{ $exp->project_name }}</td>
                <td class="px-4 py-2">{{ $exp->client_name }}</td>
                <td class="px-4 py-2 font-semibold">{{ number_format($exp->amount, 2) }}</td>
                <td class="px-4 py-2">{{ $exp->date }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p class="text-gray-500 text-center py-4">No approved expenses found.</p>
      @endif
    </div>
  </div>

  <!-- ⏳ Pending Expenses -->
  <div class="bg-white rounded-2xl shadow-lg mb-8 overflow-hidden">
    <div class="bg-yellow-400 text-white px-6 py-3 font-semibold text-lg">Pending Expenses</div>
    <div class="p-6 overflow-x-auto">
      @if($pendingExpensesList->count() > 0)
        <table class="w-full border-collapse text-sm">
          <thead>
            <tr class="bg-yellow-50 text-yellow-700">
              <th class="px-4 py-2 text-left">#</th>
              <th class="px-4 py-2 text-left">Department</th>
              <th class="px-4 py-2 text-left">Project</th>
              <th class="px-4 py-2 text-left">Client</th>
              <th class="px-4 py-2 text-left">Amount</th>
              <th class="px-4 py-2 text-left">Date</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pendingExpensesList as $exp)
              <tr class="border-b hover:bg-yellow-50 transition">
                <td class="px-4 py-2">{{ $exp->id }}</td>
                <td class="px-4 py-2">{{ $exp->division_code }}</td>
                <td class="px-4 py-2">{{ $exp->project_name }}</td>
                <td class="px-4 py-2">{{ $exp->client_name }}</td>
                <td class="px-4 py-2 font-semibold">{{ number_format($exp->amount, 2) }}</td>
                <td class="px-4 py-2">{{ $exp->date }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p class="text-gray-500 text-center py-4">No pending expenses found.</p>
      @endif
    </div>
  </div>

  <!-- ❌ Rejected Expenses -->
  <div class="bg-white rounded-2xl shadow-lg mb-8 overflow-hidden">
    <div class="bg-red-500 text-white px-6 py-3 font-semibold text-lg">Rejected Expenses</div>
    <div class="p-6 overflow-x-auto">
      @if($rejectedExpensesList->count() > 0)
        <table class="w-full border-collapse text-sm">
          <thead>
            <tr class="bg-red-50 text-red-700">
              <th class="px-4 py-2 text-left">#</th>
              <th class="px-4 py-2 text-left">Department</th>
              <th class="px-4 py-2 text-left">Project</th>
              <th class="px-4 py-2 text-left">Client</th>
              <th class="px-4 py-2 text-left">Amount</th>
              <th class="px-4 py-2 text-left">Date</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rejectedExpensesList as $exp)
              <tr class="border-b hover:bg-red-50 transition">
                <td class="px-4 py-2">{{ $exp->id }}</td>
                <td class="px-4 py-2">{{ $exp->division_code }}</td>
                <td class="px-4 py-2">{{ $exp->project_name }}</td>
                <td class="px-4 py-2">{{ $exp->client_name }}</td>
                <td class="px-4 py-2 font-semibold">{{ number_format($exp->amount, 2) }}</td>
                <td class="px-4 py-2">{{ $exp->date }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p class="text-gray-500 text-center py-4">No rejected expenses found.</p>
      @endif
    </div>
  </div>
</div>


@endsection




