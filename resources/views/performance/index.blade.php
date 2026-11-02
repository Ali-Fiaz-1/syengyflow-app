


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

  
<div class="max-w-7xl mx-auto px-6 py-8">
  <!-- Header & Filter -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
    <h3 class="text-2xl font-semibold text-gray-800">
      All Employees Performance ({{ \Carbon\Carbon::parse($month)->format('F Y') }})
    </h3>

    <form method="GET" class="flex items-center gap-3">
      <input 
        type="month" 
        name="month" 
        value="{{ $month }}" 
        class="border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
      >
      <button 
        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition"
      >
        Filter
      </button>
    </form>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse text-sm text-gray-700">
        <thead class="bg-blue-600 text-white text-sm uppercase tracking-wide">
          <tr>
            <th class="py-3 px-4 border-b">#</th>
            <th class="py-3 px-4 border-b text-left">Employee Name</th>
            <th class="py-3 px-4 border-b text-left">Email</th>
            <th class="py-3 px-4 border-b">Task (5%)</th>
            <th class="py-3 px-4 border-b">Evaluation (5%)</th>
            <th class="py-3 px-4 border-b">Designation (5%)</th>
            <th class="py-3 px-4 border-b">Attendance (5%)</th>
            <th class="py-3 px-4 border-b">Target (80%)</th>
            <th class="py-3 px-4 border-b">Total (100%)</th>
            <th class="py-3 px-4 border-b">View</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
          @forelse($data as $index => $item)
          <tr class="hover:bg-gray-50 transition">
            <td class="py-3 px-4 text-center">{{ $index + 1 }}</td>
            <td class="py-3 px-4 font-semibold text-gray-900">{{ $item['user']->name }}</td>
            <td class="py-3 px-4 text-gray-500">{{ $item['user']->email }}</td>
            <td class="py-3 px-4 text-center">{{ $item['task'] }}%</td>
            <td class="py-3 px-4 text-center">{{ $item['evaluation'] }}%</td>
            <td class="py-3 px-4 text-center">{{ $item['designation'] }}%</td>
            <td class="py-3 px-4 text-center">{{ $item['attendance'] }}%</td>
            <td class="py-3 px-4 text-center">{{ $item['target'] }}%</td>
            <td class="py-3 px-4 text-center font-bold text-green-600">{{ $item['overall'] }}%</td>
            <td class="py-3 px-4 text-center">
              @can('performance-view-own')
              <a 
                href="{{ route('performance.user', $item['user']->id) }}" 
                class="inline-flex items-center justify-center px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50 transition"
              >
                <i class="fas fa-eye mr-1"></i> View
              </a>
              @endcan
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="py-6 text-center text-gray-500">
              No data available for this month.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection




