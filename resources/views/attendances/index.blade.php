


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">
  <!-- Header -->
  <div class="bg-blue-600 text-white rounded-t-xl px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 shadow-lg">
    <h4 class="text-lg font-semibold flex items-center gap-2">
      <i class="fas fa-users"></i> All Attendance Reports
    </h4>

    <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
      <select name="user_id" class="border-gray-300 text-gray-800 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-52">
        <option value="">All Employees</option>
        @foreach($users as $user)
        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
          {{ $user->name }} ({{ $user->email }})
        </option>
        @endforeach
      </select>

      <input type="month" name="month" value="{{ request('month') }}"
        class="border-gray-300 text-gray-800 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 w-44" />

      <button type="submit"
        class="bg-white text-blue-600 hover:bg-blue-50 font-medium rounded-lg px-4 py-2 text-sm flex items-center gap-2 transition">
        <i class="fas fa-search"></i> Filter
      </button>

      <a href="{{ route('attendances.index') }}"
        class="border border-white text-white hover:bg-white hover:text-blue-600 font-medium rounded-lg px-3 py-2 text-sm flex items-center gap-2 transition">
        <i class="fas fa-undo"></i>
      </a>
    </form>
  </div>

  <!-- Body -->
  <div class="bg-white shadow-md rounded-b-xl overflow-hidden">
    @if($attendances->count())
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm text-gray-700 text-center border-t border-gray-200">
        <thead class="bg-gray-100 text-gray-800 uppercase text-xs font-semibold tracking-wide">
          <tr>
            <th class="py-3 px-4">#</th>
            <th class="py-3 px-4">Employee</th>
            <th class="py-3 px-4">Total Days</th>
            <th class="py-3 px-4">Absent</th>
            <th class="py-3 px-4">Late more then 15min</th>
            <th class="py-3 px-4">Late Deductions (Half/Full)</th>
            <th class="py-3 px-4">Salary (PKR)</th>
            <th class="py-3 px-4">Deduction (PKR)</th>
            <th class="py-3 px-4">Final Salary (PKR)</th>
            <th class="py-3 px-4">Attendance %</th>
            <th class="py-3 px-4">AI Audit / Deduction Remarks</th>
            <th class="py-3 px-4">Created By</th>
            <th class="py-3 px-4">Created At</th>
            <th class="py-3 px-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($attendances as $index => $att)
             @php
            // Calculate lateness in half/full days
            $lateDeductionDays = $att->late_more_15 / 2;
          @endphp
          <tr class="border-t hover:bg-gray-50 transition">
            <td class="py-3 px-4">{{ $index + 1 }}</td>
            <td class="py-3 px-4">
              <div class="font-semibold">{{ $att->employee_name ?? ($att->user->name ?? 'N/A') }}</div>
              <div class="text-gray-500 text-xs">
                {{ $att->user->email ?? $att->employee_id ?? '' }}
              </div>
            </td>
            <td class="py-3 px-4">{{ $att->total_working_days }}</td>
            <td class="py-3 px-4">{{ $att->absent_days }}</td>
            <td class="py-3 px-4">{{ $att->late_more_15 }}</td>
           <td class="py-3 px-4">
              @if($lateDeductionDays > 0)
                <span class="text-orange-600 font-semibold">
                  {{ number_format($lateDeductionDays, 1) }} 
                  {{ $lateDeductionDays >= 1 ? 'Absent' : 'Half Day' }}
                </span>
              @else
                <span class="text-green-600 font-medium">On Time</span>
              @endif
            </td>
            <td class="py-3 px-4">{{ number_format($att->total_salary, 2) }}</td>
            <td class="py-3 px-4 text-red-600">{{ number_format($att->salary_deduction, 2) }}</td>
            <td class="py-3 px-4 text-green-600 font-bold">{{ number_format($att->final_salary, 2) }}</td>
            <td class="py-3 px-4 font-semibold">{{ $att->attendance_percentage }}%</td>
            <td class="py-3 px-4 text-left max-w-sm text-xs">
              @if($att->deduction_remarks)
                @if(str_contains($att->deduction_remarks, '[Warning]'))
                  @php
                    $parts = explode('[Warning]', $att->deduction_remarks);
                  @endphp
                  <span class="text-gray-800">{{ $parts[0] }}</span>
                  <div class="mt-1 text-red-600 font-bold flex items-center gap-1 bg-red-50 p-1.5 rounded border border-red-200">
                    <i class="fas fa-exclamation-triangle"></i> ANOMALY: {{ trim($parts[1]) }}
                  </div>
                @else
                  <span class="text-gray-800">{{ $att->deduction_remarks }}</span>
                @endif
              @else
                <span class="text-gray-400 italic">No notes</span>
              @endif
            </td>
            <td class="py-3 px-4 font-normal">
              <div>{{ $att->createdBy->name ?? 'System' }}</div>
              <div class="text-gray-500 text-xs">{{ $att->createdBy->email ?? '' }}</div>
            </td>
            <td class="py-3 px-4">{{ $att->created_at->format('M d, Y') }}</td>
            <td class="py-3 px-4 flex justify-center gap-2">

              @can('attendance-edit')
              <a href="{{ route('attendances.edit', $att->id) }}"
                class="bg-yellow-400 hover:bg-yellow-500 text-white rounded-md px-3 py-1 text-xs font-medium flex items-center gap-1 transition">
                <i class="fas fa-edit"></i> Edit
              </a>
              @endcan

              @can('attendance-delete')
              <form action="{{ route('attendances.destroy', $att->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this record?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                  class="bg-red-500 hover:bg-red-600 text-white rounded-md px-3 py-1 text-xs font-medium flex items-center gap-1 transition">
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

    <!-- Pagination -->
    <div class="flex justify-center py-4">
      {{ $attendances->links() }}
    </div>
    @else
    <div class="p-6 text-center text-gray-600">No attendance reports found.</div>
    @endif
  </div>
</div>


@endsection




