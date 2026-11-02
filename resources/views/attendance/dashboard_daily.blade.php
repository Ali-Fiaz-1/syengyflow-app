@extends('dashboard-sidebar')

@section('title', 'Daily Attendance & Salary Control')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    corePlugins: {
      preflight: false,
    }
  }
</script>
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white rounded-2xl p-6 shadow-xl mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-2xl font-bold flex items-center gap-3">
                <i class="fa-solid fa-calendar-check text-blue-300"></i> Daily Attendance & AI Salary Control
            </h2>
            <p class="text-blue-100 text-sm mt-1">Admin terminal to audit daily check-in logs and monitor automated policy-based salary deductions.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('attendance.biometric') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-4 py-2 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
                <i class="fa-solid fa-expand"></i> Biometric Terminal
            </a>
            <a href="{{ route('attendance.register-biometric') }}" class="bg-blue-500 hover:bg-blue-400 text-white px-4 py-2 rounded-xl text-sm font-medium shadow-md transition-all flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i> Register Face
            </a>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Leaves Policy Alert Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4">
            <div class="bg-amber-100 text-amber-600 p-3 rounded-xl">
                <i class="fa-solid fa-circle-exclamation text-xl"></i>
            </div>
            <div>
                <h4 class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Leave Policy (AI Rule)</h4>
                <p class="text-slate-800 text-sm font-medium mt-1">Max 2 Paid Leaves/Month</p>
                <span class="text-xs text-slate-400 mt-1 block">3rd leave onwards triggers automated daily rate deduction.</span>
            </div>
        </div>

        <!-- Late Check-in Policy Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4">
            <div class="bg-rose-100 text-rose-600 p-3 rounded-xl">
                <i class="fa-solid fa-clock-rotate-left text-xl"></i>
            </div>
            <div>
                <h4 class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Punctuality Rule</h4>
                <p class="text-slate-800 text-sm font-medium mt-1">3 Lates = 1 Day Deduction</p>
                <span class="text-xs text-slate-400 mt-1 block">Arrival after 09:05 AM is marked Late.</span>
            </div>
        </div>

        <!-- System Status Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4">
            <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                <i class="fa-solid fa-shield-halved text-xl"></i>
            </div>
            <div>
                <h4 class="text-slate-500 text-xs font-semibold uppercase tracking-wider">AI Service Status</h4>
                <p class="text-slate-800 text-sm font-medium mt-1">Python API Server Connected</p>
                <span class="text-xs text-slate-400 mt-1 block">Listening on port 8001 (Mock Bypass Active).</span>
            </div>
        </div>
    </div>

    <!-- Filter Control Panel -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-8">
        <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sliders"></i> Filter Parameters
        </h3>
        <form action="{{ route('attendance.dashboard-daily') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Employee Filter -->
            <div>
                <label for="user_id" class="block text-xs font-medium text-slate-500 mb-1.5">Employee Name</label>
                <select name="user_id" id="user_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Employees</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Range Filter -->
            <div>
                <label for="start_date" class="block text-xs font-medium text-slate-500 mb-1.5">Start Date</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="end_date" class="block text-xs font-medium text-slate-500 mb-1.5">End Date</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all shadow-md">
                    Apply Filter
                </button>
                <a href="{{ route('attendance.dashboard-daily') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-2 px-4 rounded-xl text-sm transition-all border border-slate-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Grid Layout: Daily Logs (Left) & Salary Deductions (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Daily Check-In Logs Panel -->
        <div class="lg:col-span-7 flex flex-col">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex-1">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-blue-500"></i> Daily Check-in & out Logs
                    </h3>
                    <span class="text-xs font-semibold bg-blue-50 text-blue-600 px-2.5 py-1 rounded-full">
                        {{ $dailyLogs->total() }} total logs
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-6">Employee</th>
                                <th class="py-3.5 px-4">Date</th>
                                <th class="py-3.5 px-4">In / Out</th>
                                <th class="py-3.5 px-4">Method</th>
                                <th class="py-3.5 px-6 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                            @forelse($dailyLogs as $log)
                                <tr class="hover:bg-slate-50/40 transition-colors">
                                    <!-- Employee Info -->
                                    <td class="py-3.5 px-6">
                                        <span class="font-semibold text-slate-800 block leading-tight">{{ $log->user->name ?? 'User' }}</span>
                                        <span class="text-xs text-slate-400 block mt-0.5">{{ $log->user->email ?? '' }}</span>
                                    </td>
                                    <!-- Date -->
                                    <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">
                                        {{ $log->date->format('M d, Y') }}
                                    </td>
                                    <!-- In / Out Time -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-1">
                                            <span class="text-emerald-600 font-medium" title="Check-in Time">
                                                {{ $log->check_in_time ? $log->check_in_time->format('h:i A') : '--:--' }}
                                            </span>
                                            <span class="text-slate-300">/</span>
                                            <span class="text-rose-600 font-medium" title="Check-out Time">
                                                {{ $log->check_out_time ? $log->check_out_time->format('h:i A') : '--:--' }}
                                            </span>
                                        </div>
                                    </td>
                                    <!-- Mode -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if($log->verification_mode === 'face_recognition')
                                            <span class="text-xs font-semibold text-blue-600 bg-blue-50 border border-blue-100 rounded-md px-2 py-0.5 inline-flex items-center gap-1">
                                                <i class="fa-solid fa-face-smile"></i> Face ID
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-slate-500 bg-slate-50 border border-slate-100 rounded-md px-2 py-0.5">
                                                Manual
                                            </span>
                                        @endif
                                    </td>
                                    <!-- Status -->
                                    <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                        @if($log->status === 'present')
                                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100/60 rounded-full px-3 py-1">Present</span>
                                        @elseif($log->status === 'late')
                                            <span class="text-xs font-bold text-amber-700 bg-amber-100/60 rounded-full px-3 py-1 block" title="{{ $log->late_remarks }}">Late</span>
                                        @else
                                            <span class="text-xs font-bold text-rose-700 bg-rose-100/60 rounded-full px-3 py-1">Absent</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">
                                        <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i>
                                        No daily attendance logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
                    {{ $dailyLogs->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

        <!-- AI Salary Deductions Panel (Right) -->
        <div class="lg:col-span-5 flex flex-col">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex-1">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-calculator text-indigo-500"></i> AI Monthly Salary Manager
                    </h3>
                    
                    <!-- Month Filter Form -->
                    <form action="{{ route('attendance.dashboard-daily') }}" method="GET" class="flex items-center gap-1.5">
                        <!-- Retain previous filters -->
                        @if($userId)<input type="hidden" name="user_id" value="{{ $userId }}">@endif
                        @if($startDate)<input type="hidden" name="start_date" value="{{ $startDate }}">@endif
                        @if($endDate)<input type="hidden" name="end_date" value="{{ $endDate }}">@endif
                        
                        <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </form>
                </div>

                <div class="p-6 divide-y divide-slate-100">
                    @forelse($salaryReports as $report)
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col gap-3">
                            <!-- Employee Header -->
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm">{{ $report['user']->name }}</h4>
                                    <span class="text-xs text-slate-400">{{ $report['user']->email }}</span>
                                </div>
                                <span class="text-xs font-semibold bg-slate-100 text-slate-600 rounded-md px-2 py-0.5">
                                    Base: {{ number_format($report['basic_salary']) }} PKR
                                </span>
                            </div>

                            <!-- Deduction Metrics Grid -->
                            <div class="grid grid-cols-3 gap-2 bg-slate-50 p-3 rounded-xl text-center border border-slate-100">
                                <div>
                                    <span class="text-slate-400 text-[10px] uppercase font-semibold block leading-tight">Leaves/Abs</span>
                                    <span class="text-slate-700 font-bold text-xs mt-1 block">
                                        {{ $report['total_leaves'] }} days 
                                        <span class="text-[10px] text-slate-400 font-normal">({{ $report['deducted_leaves'] }} paid-exceeded)</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] uppercase font-semibold block leading-tight">Lates</span>
                                    <span class="text-slate-700 font-bold text-xs mt-1 block">
                                        {{ $report['late_arrivals'] }} times
                                        <span class="text-[10px] text-slate-400 font-normal">({{ $report['late_deduction_days'] }}d penalty)</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] uppercase font-semibold block leading-tight">AI Deduction</span>
                                    <span class="text-rose-600 font-bold text-xs mt-1 block">-{{ number_format($report['total_deductions']) }} PKR</span>
                                </div>
                            </div>

                            <!-- Net Salary Bar -->
                            <div class="flex justify-between items-center bg-blue-50/40 border border-blue-100/50 p-2.5 rounded-xl">
                                <span class="text-blue-800 text-xs font-semibold flex items-center gap-1.5">
                                    <i class="fa-solid fa-wallet text-blue-500"></i> Net Payable Salary:
                                </span>
                                <span class="text-blue-900 font-bold text-sm">{{ number_format($report['net_salary']) }} PKR</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-400">
                            <i class="fa-solid fa-users-slash text-3xl mb-3 block"></i>
                            No employee payroll metrics calculated.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
