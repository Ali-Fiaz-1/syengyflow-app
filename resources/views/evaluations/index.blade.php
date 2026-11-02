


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

<div class="max-w-7xl mx-auto bg-white shadow-xl rounded-2xl p-8 mt-10 border border-gray-100">
  <!-- Header -->
  <div class="flex items-center justify-between mb-6 border-b pb-3">
    <h2 class="text-2xl font-semibold text-gray-800">All Employees Monthly Evaluation Overview</h2>
  </div>

  <!-- Filter Form -->
  <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div>
      <input type="month" name="month" value="{{ $selectedMonth }}"
        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
    </div>
    <div>
      <button
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
        Filter
      </button>
    </div>
    <div>
      <a href="{{ route('evaluations.index') }}"
        class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3.5 rounded-xl shadow transition-all duration-300">
        Reset
      </a>
    </div>
  </form>

  <!-- Table -->
  <div class="overflow-x-auto rounded-xl border border-gray-200">
    <table class="min-w-full text-sm text-gray-700">
      <thead class="bg-gray-100 text-gray-800 uppercase text-xs">
        <tr>
          <th class="px-6 py-3 text-left font-semibold">Employee</th>
          <th class="px-6 py-3 text-left font-semibold">Department</th>
          <th class="px-6 py-3 text-left font-semibold">Latest Month</th>
          <th class="px-6 py-3 text-center font-semibold">Average %</th>
          <th class="px-6 py-3 text-center font-semibold">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $user)
        <tr class="border-t hover:bg-gray-50 transition-all">
          <td class="px-6 py-3 font-medium text-gray-800">{{ $user->name }}</td>
          <td class="px-6 py-3">{{ $user->department ?? '-' }}</td>
          <td class="px-6 py-3">
            {{ $user->latest_month ? \Carbon\Carbon::createFromFormat('Y-m', $user->latest_month)->format('F Y') : '-' }}
          </td>
          <td class="px-6 py-3 text-center font-semibold text-blue-600">
            {{ $user->average_percentage }}%
          </td>
          <td class="px-6 py-3 text-center">
            @can('evaluation-list')
            <a href="{{ route('evaluations.user', $user->id) }}"
              class="inline-block bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-all duration-200">
              <i class="fas fa-eye mr-1"></i> View Details
            </a>
            @endcan
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="px-6 py-6 text-center text-gray-500 italic">No evaluations found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


@endsection




