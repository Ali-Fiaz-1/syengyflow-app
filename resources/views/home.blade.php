@extends('dashboard-sidebar')

@section('title', 'Welcome to SynergyFlow')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    corePlugins: {
      preflight: false,
    }
  }
</script>

<div class="max-w-7xl mx-auto px-6 py-6" style="font-family: 'Poppins', sans-serif;">

    <!-- PHP live statistics calculation -->
    @php
        use Carbon\Carbon;
        use App\Models\Attendance;
        use App\Models\User;
        
        $todayStr = Carbon::today()->toDateString();
        $totalEmployees = User::count();
        
        // Fetch daily logs today
        $presentToday = Attendance::whereDate('date', $todayStr)->where('status', 'present')->count();
        $lateToday = Attendance::whereDate('date', $todayStr)->where('status', 'late')->count();
        $absentToday = Attendance::whereDate('date', $todayStr)->where('status', 'absent')->count();
        
        // Fetch recent checkins today
        $recentCheckins = Attendance::with('user')
            ->whereDate('date', $todayStr)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
            
        // Check targets status safely
        $totalTargets = 0;
        $completedTargets = 0;
        if (Schema::hasTable('targets')) {
            $totalTargets = DB::table('targets')->count();
            $completedTargets = DB::table('targets')->where('status', 'completed')->count();
        }
        $targetProgress = $totalTargets > 0 ? round(($completedTargets / $totalTargets) * 100) : 0;
    @endphp

    <!-- Welcome Banner with animated background gradient -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-900 text-white rounded-3xl p-8 shadow-xl mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(59,130,246,0.1),transparent)] pointer-events-none"></div>
        <div class="relative z-10">
            <span class="bg-blue-500/20 text-blue-300 border border-blue-400/20 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">
                System Active
            </span>
            <h2 class="text-3xl font-extrabold mt-3 tracking-tight">
                Welcome back, {{ Auth::user()->name }}!
            </h2>
            <p class="text-indigo-200/80 text-sm mt-1 max-w-xl">
                Manage your work operations, monitor live office biometric logs, and calculate real-time AI-based salary adjustments from one hub.
            </p>
        </div>
    </div>

    <!-- Live Counts Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Present Today Card -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center justify-between hover:-translate-y-1 transition-all duration-300">
            <div>
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Checked In Today</span>
                <span class="text-3xl font-extrabold text-emerald-600 mt-1.5 block">{{ $presentToday }}</span>
                <span class="text-xs text-slate-400 mt-1 block">Active on-site logs</span>
            </div>
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl">
                <i class="fa-solid fa-user-check text-2xl"></i>
            </div>
        </div>

        <!-- Late Today Card -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center justify-between hover:-translate-y-1 transition-all duration-300">
            <div>
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Late Arrivals</span>
                <span class="text-3xl font-extrabold text-amber-500 mt-1.5 block">{{ $lateToday }}</span>
                <span class="text-xs text-slate-400 mt-1 block">Clocked past 09:05 AM</span>
            </div>
            <div class="bg-amber-50 text-amber-500 p-4 rounded-2xl">
                <i class="fa-solid fa-business-time text-2xl"></i>
            </div>
        </div>

        <!-- Absent Today Card -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center justify-between hover:-translate-y-1 transition-all duration-300">
            <div>
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Absences Today</span>
                <span class="text-3xl font-extrabold text-rose-500 mt-1.5 block">{{ $absentToday }}</span>
                <span class="text-xs text-slate-400 mt-1 block">Pending check-in checks</span>
            </div>
            <div class="bg-rose-50 text-rose-500 p-4 rounded-2xl">
                <i class="fa-solid fa-user-xmark text-2xl"></i>
            </div>
        </div>

        <!-- Total Employees Card -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex items-center justify-between hover:-translate-y-1 transition-all duration-300">
            <div>
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Total Members</span>
                <span class="text-3xl font-extrabold text-blue-600 mt-1.5 block">{{ $totalEmployees }}</span>
                <span class="text-xs text-slate-400 mt-1 block">Registered user profiles</span>
            </div>
            <div class="bg-blue-50 text-blue-600 p-4 rounded-2xl">
                <i class="fa-solid fa-users text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Side (Recent Logs & Chatbot Suggestions) -->
        <div class="lg:col-span-8 flex flex-col gap-8">
            
            <!-- Recent Daily Logs Today -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-clock text-blue-500"></i> Today's Activity Feed
                    </h3>
                    <a href="{{ route('attendance.dashboard-daily') }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold underline">
                        View All logs
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3 px-6">Employee</th>
                                <th class="py-3 px-4">Time</th>
                                <th class="py-3 px-4">Verification</th>
                                <th class="py-3 px-6 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                            @forelse($recentCheckins as $log)
                                <tr class="hover:bg-slate-50/20 transition-colors">
                                    <td class="py-3 px-6">
                                        <span class="font-semibold text-slate-800 block leading-tight">{{ $log->user->name ?? 'User' }}</span>
                                        <span class="text-xs text-slate-400 block mt-0.5">{{ $log->user->email ?? '' }}</span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap text-slate-500">
                                        {{ $log->check_in_time ? $log->check_in_time->format('h:i A') : '--:--' }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if($log->verification_mode === 'face_recognition')
                                            <span class="text-[11px] font-semibold text-blue-600 bg-blue-50 border border-blue-100/50 rounded px-1.5 py-0.5 inline-flex items-center gap-1">
                                                <i class="fa-solid fa-face-smile"></i> Face ID
                                            </span>
                                        @else
                                            <span class="text-[11px] font-semibold text-slate-500 bg-slate-100/60 rounded px-1.5 py-0.5">
                                                Manual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-center whitespace-nowrap">
                                        @if($log->status === 'present')
                                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 rounded-full px-2.5 py-0.5">Present</span>
                                        @elseif($log->status === 'late')
                                            <span class="text-xs font-bold text-amber-700 bg-amber-100 rounded-full px-2.5 py-0.5">Late</span>
                                        @else
                                            <span class="text-xs font-bold text-rose-700 bg-rose-100 rounded-full px-2.5 py-0.5">Absent</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400 text-xs">
                                        No check-in activity logged today yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Interactive AI Chatbot Prompt Panel -->
            <div class="bg-gradient-to-br from-indigo-50/50 to-blue-50 border border-blue-100/80 rounded-3xl p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-indigo-600 text-white p-2.5 rounded-xl shadow-md">
                        <i class="fa-solid fa-comment-dots text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base leading-tight">SynergyBot Prompt Hub</h3>
                        <p class="text-xs text-slate-500">Click any interactive chip below to command your floating AI assistant instantly.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- Chip 1: Biometric Clock-in -->
                    <button onclick="triggerPrompt('clock in')" class="bg-white hover:bg-slate-50 border border-slate-200 text-left p-3.5 rounded-xl transition-all hover:scale-[1.01] hover:shadow-sm active:scale-[0.99] flex items-center gap-3 cursor-pointer">
                        <span class="bg-blue-100 text-blue-600 p-2 rounded-lg text-sm"><i class="fa-solid fa-camera"></i></span>
                        <div>
                            <span class="font-bold text-slate-800 text-xs block">"Clock me in"</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Opens live facial scan countdown</span>
                        </div>
                    </button>

                    <!-- Chip 2: Play Game -->
                    <button onclick="triggerPrompt('Can I play a game?')" class="bg-white hover:bg-slate-50 border border-slate-200 text-left p-3.5 rounded-xl transition-all hover:scale-[1.01] hover:shadow-sm active:scale-[0.99] flex items-center gap-3 cursor-pointer">
                        <span class="bg-amber-100 text-amber-600 p-2 rounded-lg text-sm"><i class="fa-solid fa-gamepad"></i></span>
                        <div>
                            <span class="font-bold text-slate-800 text-xs block">"Open Snake Game"</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Redirects to retro snake game portal</span>
                        </div>
                    </button>

                    <!-- Chip 3: Check targets -->
                    <button onclick="triggerPrompt('Where are my targets?')" class="bg-white hover:bg-slate-50 border border-slate-200 text-left p-3.5 rounded-xl transition-all hover:scale-[1.01] hover:shadow-sm active:scale-[0.99] flex items-center gap-3 cursor-pointer">
                        <span class="bg-purple-100 text-purple-600 p-2 rounded-lg text-sm"><i class="fa-solid fa-bullseye"></i></span>
                        <div>
                            <span class="font-bold text-slate-800 text-xs block">"Check My Targets"</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Fetches task progress stats</span>
                        </div>
                    </button>

                    <!-- Chip 4: Request Leave -->
                    <button onclick="triggerPrompt('How do I request leave?')" class="bg-white hover:bg-slate-50 border border-slate-200 text-left p-3.5 rounded-xl transition-all hover:scale-[1.01] hover:shadow-sm active:scale-[0.99] flex items-center gap-3 cursor-pointer">
                        <span class="bg-rose-100 text-rose-600 p-2 rounded-lg text-sm"><i class="fa-solid fa-calendar-day"></i></span>
                        <div>
                            <span class="font-bold text-slate-800 text-xs block">"Request Leave Policy"</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Prints leaves limits rules list</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Side (Quick Actions & Targets Tracking) -->
        <div class="lg:col-span-4 flex flex-col gap-8">
            
            <!-- Quick Actions Hub -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-amber-500"></i> Biometric Actions
                </h3>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('attendance.biometric') }}" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 px-4 rounded-xl text-center text-sm transition-all shadow-md flex items-center justify-center gap-2">
                        <i class="fa-solid fa-expand"></i> Clock Terminal Page
                    </a>
                    <a href="{{ route('attendance.register-biometric') }}" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 px-4 rounded-xl text-center text-sm transition-all shadow-md flex items-center justify-center gap-2">
                        <i class="fa-solid fa-user-plus"></i> Onboard Face Profile
                    </a>
                    <a href="{{ route('attendance.dashboard-daily') }}" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-4 rounded-xl text-center text-sm transition-all border border-slate-200 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-check"></i> Daily Logs Dashboard
                    </a>
                </div>
            </div>

            <!-- Live Target Progress -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-1.5 flex items-center gap-2">
                    <i class="fa-solid fa-circle-notch text-indigo-500"></i> Corporate Targets
                </h3>
                <p class="text-xs text-slate-400 mb-4">Real-time status representation of company goal models.</p>
                
                <!-- Progress Circular/Bar Indicator -->
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-semibold text-slate-500">Goal Completion Matrix</span>
                            <span class="text-xs font-bold text-indigo-600">{{ $targetProgress }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $targetProgress }}%;"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2 text-center border-t border-slate-100">
                        <div>
                            <span class="text-[10px] uppercase font-semibold text-slate-400 block">Total Targets</span>
                            <span class="font-bold text-slate-700 text-sm mt-0.5 block">{{ $totalTargets }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-semibold text-slate-400 block">Completed</span>
                            <span class="font-bold text-emerald-600 text-sm mt-0.5 block">{{ $completedTargets }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- JS controller function for interactive AI chatbot promotion chips -->
<script>
    function triggerPrompt(promptText) {
        // Toggle widget open if hidden
        const panel = document.getElementById('chatbot-panel');
        if (panel && panel.classList.contains('chatbot-hidden')) {
            toggleChatbot();
        }
        
        // Write text and simulate submit click
        setTimeout(() => {
            const inputField = document.getElementById('chatbot-input');
            if (inputField) {
                inputField.value = promptText;
                
                const sendBtn = document.getElementById('chatbot-send-btn');
                if (sendBtn) {
                    sendBtn.click();
                }
            }
        }, 300);
    }
</script>
@endsection
