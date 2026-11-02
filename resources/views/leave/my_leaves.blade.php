<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="">
    
         @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<div class="container mx-auto text-start p-6">
  <!-- Header Section -->
  <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
    <div>
      <h1 class="text-3xl font-bold text-gray-800">Leave Management</h1>
      <p class="text-gray-600 mt-2">Track and manage your leave requests</p>
    </div>
    <div class="mt-4 md:mt-0">
      <span class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-full font-medium">
        <i class="fas fa-calendar-alt mr-2"></i>
        Year: <span id="currentYear" class="ml-1 font-bold">{{ $year }}</span>
      </span>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
          <i class="fas fa-calendar-day text-lg"></i>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500">Total Leaves</p>
          <h3 class="text-2xl font-bold text-gray-800">{{ $balance->total_leaves }}</h3>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
          <i class="fas fa-check-circle text-lg"></i>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500">Approved</p>
          <h3 class="text-2xl font-bold text-gray-800">{{ $leaves->where('status', 'approved')->sum('total_days') }}</h3>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
          <i class="fas fa-clock text-lg"></i>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500">Pending</p>
          <h3 class="text-2xl font-bold text-gray-800">{{ $leaves->where('status', 'pending')->sum('total_days') }}</h3>
        </div>
      </div>
    </div>
<div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500">
    <div class="flex items-center">
      <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
        <i class="fas fa-times-circle text-lg"></i>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-500">Rejected</p>
        <h3 class="text-2xl font-bold text-gray-800">{{ $leaves->where('status', 'rejected')->sum('total_days') }}</h3>
      </div>
    </div>
  </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4">
          <i class="fas fa-calendar-check text-lg"></i>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500">Remaining</p>
          <h3 class="text-2xl font-bold text-gray-800">{{ $balance->remaining_leaves }}</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Leave History -->
  <div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
      <h2 class="text-xl font-semibold text-gray-800">Leave History</h2>
      <p class="text-gray-600 text-sm mt-1">Your recent leave applications</p>
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Leave Type</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Reason</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Start Date</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">End Date</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Total Days</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Status</th>
            <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase">Attachment</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($leaves as $leave)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 whitespace-nowrap flex items-center">
              <span class="p-2 rounded-lg bg-blue-50 text-blue-600 mr-3">
                <i class="fas fa-umbrella-beach text-sm"></i>
              </span>
              <span class="font-medium text-gray-900">{{ ucfirst($leave->leave_type) }}</span>
            </td>
            <td class="px-6 py-4 truncate max-w-[150px]">{{ $leave->reason }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</td>
            <td class="px-6 py-4 text-gray-900 font-medium">{{ $leave->total_days }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if($leave->status == 'approved')
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                <i class="fas fa-check-circle mr-1"></i> Approved
              </span>
              @elseif($leave->status == 'pending')
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">
                <i class="fas fa-clock mr-1"></i> Pending
              </span>
              @else
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">
                <i class="fas fa-times-circle mr-1"></i> {{ ucfirst($leave->status) }}
              </span>
              @endif
            </td>
            <td class="px-6 py-4 text-sm">
              @if($leave->attachment)
              <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank"
                class="text-blue-600 hover:underline inline-flex items-center">
                <i class="fas fa-paperclip mr-1"></i> View
              </a>
              @else
              <span class="text-gray-400">N/A</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
              <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
              <p>No leaves found yet.</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Mobile Card View -->
    <div class="block md:hidden space-y-4 p-4">
      @forelse($leaves as $leave)
      <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
        <div class="flex items-center justify-between mb-2">
          <span class="font-semibold text-gray-800 capitalize">{{ $leave->leave_type }}</span>
          @if($leave->status == 'approved')
          <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700 font-medium">Approved</span>
          @elseif($leave->status == 'pending')
          <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700 font-medium">Pending</span>
          @else
          <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700 font-medium">{{ ucfirst($leave->status) }}</span>
          @endif
        </div>
        <p class="text-sm text-gray-600 mb-2"><strong>Reason:</strong> {{ $leave->reason }}</p>
        <p class="text-sm text-gray-600"><strong>Start:</strong> {{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</p>
        <p class="text-sm text-gray-600"><strong>End:</strong> {{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</p>
        <p class="text-sm text-gray-600"><strong>Total Days:</strong> {{ $leave->total_days }}</p>
        <p class="text-sm text-gray-600 mt-2">
          <strong>Attachment:</strong>
          @if($leave->attachment)
          <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank"
            class="text-blue-600 hover:underline">View</a>
          @else
          <span class="text-gray-400">N/A</span>
          @endif
        </p>
      </div>
      @empty
      <div class="text-center py-10 text-gray-500">
        <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
        <p>No leaves found yet.</p>
      </div>
      @endforelse
    </div>
  </div>
</div>


    <script>
        // Simple animation for stats cards on page load
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.bg-white.rounded-xl');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endsection
   
</body>
</html>