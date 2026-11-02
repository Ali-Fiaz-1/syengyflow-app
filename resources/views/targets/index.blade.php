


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
    <h2 class="text-2xl font-semibold text-gray-800">All Employee Targets</h2>
  </div>

  <!-- Filter Form -->
  <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div>
      <select name="employee_id"
        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
        <option value="">All Employees</option>
        @foreach($users as $user)
        <option value="{{ $user->id }}" {{ request('employee_id') == $user->id ? 'selected' : '' }}>
          {{ $user->name }}
        </option>
        @endforeach
      </select>
    </div>

    <div>
      <input type="month" name="month" value="{{ request('month') }}"
        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
    </div>

    <div>
      <button
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
        Filter
      </button>
    </div>
  </form>

  <!-- Monthly Summary -->
  @foreach($monthlySummary as $month => $summary)
  @php
  $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
  @endphp

  <div class="mb-6">
    <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mb-4 flex justify-between items-center">
      <p class="font-medium">{{ $monthName }}</p>
      <p>Average Performance: <strong>{{ $summary['average_percentage'] }}%</strong> ({{ $summary['total_targets'] }} records)</p>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-gray-700 border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-800">
          <tr>
            <th class="px-4 py-3 text-left">Start Date</th>
            <th class="px-4 py-3 text-left">End Date</th>
            <th class="px-4 py-3 text-left">Employee</th>
            <th class="px-4 py-3 text-left">Division</th>
            <th class="px-4 py-3 text-center">Total</th>
            <th class="px-4 py-3 text-center">Obtained</th>
            <th class="px-4 py-3 text-center">Percentage</th>
            <th class="px-4 py-3 text-left">Comment</th>
            <th class="px-4 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($targets->filter(fn($t) => $t->created_at->format('Y-m') == $month) as $target)
          <tr class="border-t hover:bg-gray-50 transition-all">
            <td class="px-4 py-3">
              {{ $target->start_date ? \Carbon\Carbon::parse($target->start_date)->format('d M Y') : '—' }}
            </td>
            <td class="px-4 py-3">
              {{ $target->end_date ? \Carbon\Carbon::parse($target->end_date)->format('d M Y') : '—' }}
            </td>
            <td class="px-4 py-3">{{ $target->employee_name }}</td>
            <td class="px-4 py-3">{{ $target->division }}</td>
            <td class="px-4 py-3 text-center">{{ $target->total_target }}</td>
            <td class="px-4 py-3 text-center">{{ $target->obtain_target }}</td>
            <td class="px-4 py-3 text-center font-semibold text-blue-600">
              {{ number_format($target->percentage, 2) }}%
            </td>
            <td class="px-4 py-3">{{ $target->comment }}</td>
            <td class="px-4 py-3 text-center space-x-2">
              @can('target-edit')
              <a href="{{ route('targets.edit', $target->id) }}"
                class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg text-sm font-medium transition-all">
                <i class="fas fa-edit"></i> Edit
              </a>
              @endcan

              @can('target-delete')
              <form action="{{ route('targets.destroy', $target->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this target?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                  class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm font-medium transition-all">
                  <i class="fas fa-trash"></i> Delete
                </button>
              </form>
              @endcan
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endforeach

  @if($targets->isEmpty())
  <div class="mt-8 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-center">
    No targets found.
  </div>
  @endif
</div>


@endsection




