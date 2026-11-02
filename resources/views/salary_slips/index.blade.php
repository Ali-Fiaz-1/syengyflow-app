<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SZP4q0l7VVFdrfqA4c2URhQyZ9GQ8j1X1oTgQZk6y1+eM1BHDcZ+3kPM9EdqY4YmvVpxZdb1zU0eJH3KtyQ4xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Optional: Tailwind Config (Custom Colors, etc.) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1D4ED8', // blue-600
                        secondary: '#10B981', // green-500
                    }
                }
            }
        }
    </script>
</head>

@extends('employeeheader')

@section('title', 'Salary Slips')

@section('content')
<div class="layout w-full min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-10 py-10">

  <!-- Page Header -->
  <div class="w-full max-w-7xl mb-8 text-center sm:text-left">
    <h1 class="text-3xl font-bold text-gray-800 flex flex-col sm:flex-row items-center sm:items-start justify-center sm:justify-start gap-2">
      <i class="fas fa-file-invoice text-blue-600"></i>
      <span>Salary Slips</span>
    </h1>
    <p class="text-gray-600 mt-2 text-sm sm:text-base">View your monthly salary records and download slips.</p>
  </div>

  <!-- Stat Cards -->
  <div class="w-full max-w-7xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <div class="bg-white rounded-xl shadow p-6 text-center border-l-4 border-blue-500 hover:shadow-lg transition">
      <div class="text-blue-700 text-3xl mb-2"><i class="fas fa-file-alt"></i></div>
      <div class="text-2xl font-bold text-gray-800">{{ $salarySlips->count() }}</div>
      <div class="text-gray-500 text-sm">Total Slips</div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 text-center border-l-4 border-green-500 hover:shadow-lg transition">
      <div class="text-green-700 text-3xl mb-2"><i class="fas fa-calendar-alt"></i></div>
      <div class="text-2xl font-bold text-gray-800">{{ date('Y') }}</div>
      <div class="text-gray-500 text-sm">Current Year</div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 text-center border-l-4 border-purple-500 hover:shadow-lg transition">
      <div class="text-purple-700 text-3xl mb-2"><i class="fas fa-building"></i></div>
      <div class="text-xl font-bold text-gray-800">syergyflow </div>
      <div class="text-gray-500 text-sm">Your Organization</div>
    </div>
  </div>

  <!-- Salary Table -->
  <div class="w-full max-w-7xl">
    @if($salarySlips->isEmpty())
      <div class="bg-white rounded-xl shadow p-10 text-center">
        <i class="fas fa-file-invoice text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Salary Slips Available</h3>
        <p class="text-gray-500">Your salary slips will appear here once processed.</p>
      </div>
    @else
      <div class="bg-white rounded-xl shadow overflow-hidden salary-table">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50 flex justify-between items-center flex-wrap gap-2">
          <h2 class="text-lg font-semibold text-gray-700">Monthly Salary Records</h2>
          <span class="text-sm text-gray-500">Updated {{ now()->format('F d, Y') }}</span>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pay Period</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Employee ID</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Employee Name</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Designation</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Department</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Net Salary</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
              </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
              @foreach($salarySlips as $slip)
              <tr class="hover:bg-blue-50 transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap flex items-center" data-label="Pay Period">
                  <i class="fas fa-calendar text-blue-600 mr-2"></i>
                  <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($slip->month)->format('F Y') }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap" data-label="Employee ID">
                  <span class="font-semibold text-gray-900">{{ $slip->employee_id }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap" data-label="Employee Name">
                  <span class="text-gray-900 font-medium">{{ $slip->employee_name }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600" data-label="Designation">{{ $slip->designation ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-600" data-label="Department">{{ $slip->department ?? '-' }}</td>
                <td class="px-6 py-4 text-green-600 font-semibold" data-label="Net Salary">
                  PKR {{ number_format($slip->net_salary, 2) }}
                </td>
                <td class="px-6 py-4" data-label="Status">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-check-circle mr-1"></i>Processed
                  </span>
                </td>
                <td class="px-6 py-4 text-right" data-label="Action">
                  <a href="{{ route('salary-slips.show', $slip->id) }}" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-md text-xs font-medium hover:bg-blue-700 transition">
                    <i class="fas fa-eye mr-2"></i>View
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
