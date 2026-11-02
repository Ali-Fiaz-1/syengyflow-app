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
<div class="max-w-7xl mx-auto px-6 py-10">
  <!-- Page Header -->
  <div class="text-center mb-10">
    <h1 class="text-4xl font-bold text-gray-900 flex items-center justify-center gap-3">
      <i class="fas fa-chart-pie text-blue-600"></i>
      Department Expenses Dashboard
    </h1>
    <p class="text-gray-600 mt-3 max-w-2xl mx-auto">
      Track and manage expenses across all departments with real-time insights and analytics.
    </p>
  </div>

  @if(count($stats) > 0)
    @php
      $totalExpenses = array_sum(array_column($stats, 'totalExpenses'));
      $totalApproved = array_sum(array_column($stats, 'approved'));
      $totalPending = array_sum(array_column($stats, 'pending'));
      $totalRejected = array_sum(array_column($stats, 'rejected'));
      $totalAmount = array_sum(array_column($stats, 'totalAmount'));
    @endphp

    <!-- Overall Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
      <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
        <div class="text-blue-600 text-3xl mb-3"><i class="fas fa-receipt"></i></div>
        <div class="text-2xl font-bold">{{ $totalExpenses }}</div>
        <div class="text-sm text-gray-600 mt-1">Total Expenses</div>
      </div>
      <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
        <div class="text-green-600 text-3xl mb-3"><i class="fas fa-check-circle"></i></div>
        <div class="text-2xl font-bold">{{ $totalApproved }}</div>
        <div class="text-sm text-gray-600 mt-1">Approved Expenses</div>
      </div>
      <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
        <div class="text-yellow-500 text-3xl mb-3"><i class="fas fa-clock"></i></div>
        <div class="text-2xl font-bold">{{ $totalPending }}</div>
        <div class="text-sm text-gray-600 mt-1">Pending Approval</div>
      </div>
      <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
        <div class="text-red-600 text-3xl mb-3"><i class="fas fa-times-circle"></i></div>
        <div class="text-2xl font-bold">{{ $totalRejected }}</div>
        <div class="text-sm text-gray-600 mt-1">Rejected Expenses</div>
      </div>
    </div>

    <!-- Department Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($stats as $d)
        @php
          $approvalRate = $d['totalExpenses'] > 0 ? ($d['approved'] / $d['totalExpenses']) * 100 : 0;
        @endphp

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
          <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center justify-between">
              <span class="flex items-center gap-2">
                <i class="fas fa-building text-blue-600"></i>
                <a href="{{ route('expenses.projectsByDepartment', $d['code']) }}" class="hover:text-blue-600 transition">
                  {{ $d['name'] }}
                </a>
              </span>
              <span class="text-sm text-gray-500">{{ $d['code'] }}</span>
            </h3>

            <ul class="mt-4 space-y-2 text-sm text-gray-700">
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span><i class="fas fa-receipt mr-2 text-blue-500"></i>Total Expenses</span>
                <span class="font-semibold">{{ $d['totalExpenses'] }}</span>
              </li>
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span><i class="fas fa-check-circle mr-2 text-green-600"></i>Approved</span>
                <span class="font-semibold text-green-600">{{ $d['approved'] }}</span>
              </li>
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span><i class="fas fa-clock mr-2 text-yellow-500"></i>Pending</span>
                <span class="font-semibold text-yellow-500">{{ $d['pending'] }}</span>
              </li>
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span><i class="fas fa-times-circle mr-2 text-red-600"></i>Rejected</span>
                <span class="font-semibold text-red-600">{{ $d['rejected'] }}</span>
              </li>
              <li class="flex justify-between pt-2">
                <span><i class="fas fa-money-bill-wave mr-2 text-blue-600"></i>Total Amount</span>
                <span class="font-bold text-gray-900">Rs. {{ number_format($d['totalAmount'], 2) }}</span>
              </li>
            </ul>

            <!-- Progress Bar -->
            <div class="mt-5">
              <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span>Approval Rate</span>
                <span>{{ number_format($approvalRate, 1) }}%</span>
              </div>
              <div class="w-full bg-gray-100 rounded-full h-2.5">
                <div class="bg-green-500 h-2.5 rounded-full transition-all duration-500"
                     style="width: {{ $approvalRate }}%"></div>
              </div>
            </div>
          </div>

          <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-right">
            <a href="{{ route('expenses.projectsByDepartment', $d['code']) }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
              <i class="fas fa-arrow-right"></i> View Projects
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <!-- Empty State -->
    <div class="text-center bg-gray-50 border border-gray-200 rounded-xl py-12 mt-10">
      <div class="text-5xl text-blue-600 mb-4"><i class="fas fa-building"></i></div>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">No Departments Found</h3>
      <p class="text-gray-500 max-w-md mx-auto mb-6">
        There are currently no departments with expense data available. Departments will appear here once expenses are recorded.
      </p>
      <a href="#"
         class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
        <i class="fas fa-plus"></i> Add Department
      </a>
    </div>
  @endif
</div>


@endsection




