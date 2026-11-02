


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
 
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }



</style>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .floating {
            animation: floating 6s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translate(0, 0px); }
            50% { transform: translate(0, -15px); }
            100% { transform: translate(0, -0px); }
        }
        
    
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
        }
        
        .progress-glow {
            box-shadow: 0 0 10px rgba(72, 187, 120, 0.5);
        }
        
     
    </style>
</head>
<body>
    
    
           @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
  <div class="layout">

   
      <main class="flex-1 p-6 ">
       <div class="relative z-10">
     

        <div class="py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                
               
                <div class="text-center mb-16 relative">
                    <!-- Floating Elements -->
                    
                    
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full shadow-2xl glow mb-8 transform hover:scale-110 transition-transform duration-500">
                        <span class="text-4xl">🏆</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-700 bg-clip-text text-transparent mb-6 leading-tight">
                        Employee Excellence <br>Awards
                    </h1>
                    <div class="max-w-3xl mx-auto">
                        <p class="text-xl text-gray-600 leading-relaxed mb-8">
                            Celebrating outstanding performance, dedication, and innovation. 
                            These exceptional individuals have set new benchmarks for excellence this month.
                        </p>
                        <div class="inline-flex items-center bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-3 rounded-full font-medium shadow-lg">
                            <i class="fas fa-star mr-2"></i> Recognizing Excellence Since 2020
                        </div>
                    </div>
                </div>

                {{-- 📅 Month Selector --}}
                <div class="flex justify-center mb-16">
                    <div class="bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl gradient-border p-8 transform hover:scale-105 transition-all duration-500">
                        <form method="GET" action="{{ route('performance.best') }}" class="flex flex-col sm:flex-row items-center gap-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center mr-4 shadow-md">
                                    <span class="text-indigo-600 text-xl">📅</span>
                                </div>
                                <div>
                                    <label for="month" class="font-bold text-gray-800 text-lg block">Select Month</label>
                                    <p class="text-gray-500 text-sm">Choose a month to view performance champions</p>
                                </div>
                            </div>
                            <div class="relative">
                                <select name="month" id="month" onchange="this.form.submit()" 
                                    class="appearance-none border-2 border-gray-200 rounded-xl px-6 py-4 pr-10 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all duration-200 min-w-[220px] bg-white shadow-md font-medium cursor-pointer">
                                    @foreach ($months as $m)
                                        <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse($m)->format('F Y') }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-medium px-6 py-4 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105">
                                View Results
                            </button>
                        </form>
                    </div>
                </div>

                {{-- 🎯 Current Month Header --}}
                <div class="text-center mb-12 relative">
                    <div class="inline-block bg-gradient-to-r from-white to-blue-50 rounded-2xl px-8 py-6 shadow-2xl border border-white/50">
                        <h2 class="text-3xl font-black text-gray-800 mb-2">
                            Performance Champions for 
                            <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                                {{ \Carbon\Carbon::parse($selectedMonth)->format('F Y') }}
                            </span>
                        </h2>
                        <p class="text-gray-500 text-lg">
                            Recognizing excellence across multiple performance dimensions
                        </p>
                    </div>
                   
                </div>

                {{-- 🥇 Top 3 Performers --}}
                @if ($topEmployees->count() > 0)
                <div class="grid lg:grid-cols-3 gap-8 mb-20">
                    @foreach ($topEmployees as $index => $emp)
                        @php
                            $rankColors = [
                                'bg-gradient-to-br from-yellow-400 via-amber-500 to-orange-500',
                                'bg-gradient-to-br from-gray-400 via-gray-500 to-gray-600',
                                'bg-gradient-to-br from-amber-600 via-orange-500 to-red-500'
                            ];
                            $rankIcons = ['🥇', '🥈', '🥉'];
                            $rankTitles = ['Gold Champion', 'Silver Star', 'Bronze Achiever'];
                            $cardShadows = ['shadow-2xl shadow-yellow-200/50', 'shadow-2xl shadow-gray-200/50', 'shadow-2xl shadow-amber-200/50'];
                            $rankBorders = ['border-yellow-200', 'border-gray-200', 'border-amber-200'];
                        @endphp

                        {{-- Champion Card --}}
                        <div class="relative group card-hover">
                            {{-- Rank Badge --}}
                            <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 z-20">
                                <div class="{{ $rankColors[$index] }} text-white text-3xl p-5 rounded-full {{ $cardShadows[$index] }} glow transform group-hover:scale-110 transition-all duration-500 shadow-2xl">
                                    {{ $rankIcons[$index] }}
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl shadow-xl border-2 {{ $rankBorders[$index] }} overflow-hidden h-full relative">
                                {{-- Animated background effect --}}
                                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-br from-white to-blue-50"></div>
                                </div>
                                
                                {{-- Header --}}
                                <div class="relative h-40 bg-gradient-to-r from-blue-500 to-purple-600 overflow-hidden">
                                    <div class="absolute inset-0 bg-black/10"></div>
                                   
                                    <div class="absolute bottom-9 left-1/2 transform -translate-x-1/2 translate-y-1/2">
                                        <div class="w-28 h-28 bg-white rounded-full border-4 border-white shadow-2xl overflow-hidden relative">
                                            @if($emp['photo'])
                                                <img src="{{ asset('storage/' . $emp['photo']) }}" alt="{{ $emp['name'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-500 text-3xl font-bold">
                                                    {{ substr($emp['name'], 0, 1) }}
                                                </div>
                                            @endif
                                            <div class="absolute inset-0 border-2 border-white/30 rounded-full"></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Content --}}
                                <div class="pt-20 pb-8 px-6 text-center relative z-10">
                                    <h3 class="text-2xl font-black text-gray-800 mb-2">{{ $emp['name'] }}</h3>
                                    <p class="text-indigo-600 font-bold mb-1 text-lg">{{ $rankTitles[$index] }}</p>
                                    <p class="text-gray-500 text-sm mb-6">{{ $emp['email'] }}</p>

                                    {{-- Overall Score --}}
                                    <div class="mb-6">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-sm font-semibold text-gray-600">Overall Score</span>
                                            <span class="text-xl font-black text-indigo-600">{{ $emp['overall'] }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-3 shadow-inner overflow-hidden">
                                            <div class="bg-gradient-to-r from-green-400 to-blue-500 h-3 rounded-full progress-glow transition-all duration-1000 ease-out" 
                                                 style="width: {{ $emp['overall'] }}%"></div>
                                        </div>
                                    </div>

                                

                                    
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- 🏅 Honorable Mentions --}}
                @if(isset($honorableMentions) && $honorableMentions->count() > 0)
                <div class="mb-16">
                    <div class="text-center mb-10 relative">
                        <h3 class="text-3xl font-black text-gray-800 mb-4">🏅 Honorable Mentions</h3>
                        <p class="text-gray-600">These high performers are also making significant contributions</p>
                        <div class="absolute -top-2 right-1/4 w-6 h-6 bg-yellow-300 rounded-full opacity-60"></div>
                        <div class="absolute bottom-0 left-1/4 w-4 h-4 bg-blue-300 rounded-full opacity-60"></div>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach ($honorableMentions as $index => $emp)
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover group relative overflow-hidden">
                            <!-- Hover effect background -->
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <div class="flex items-center mb-4 relative z-10">
                                <div class="w-14 h-14 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold text-lg mr-4 shadow-md">
                                    {{ $index + 4 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $emp['name'] }}</h4>
                                    <p class="text-sm text-gray-500">{{ $emp['overall'] }}%</p>
                                </div>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-2 shadow-inner overflow-hidden relative z-10">
                                <div class="bg-gradient-to-r from-green-300 to-blue-400 h-2 rounded-full progress-glow transition-all duration-1000" 
                                     style="width: {{ $emp['overall'] }}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-1 relative z-10">
                                <span>Performance</span>
                                <span class="font-semibold">{{ $emp['overall'] }}%</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @else
                {{-- 📊 No Data State --}}
                <div class="text-center py-20">
                    <div class="w-40 h-40 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                        <span class="text-5xl">📊</span>
                    </div>
                    <h3 class="text-3xl font-black text-gray-700 mb-4">No Performance Data Available</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8 text-lg">
                        There's no performance data recorded for the selected month. 
                        Check back later or select a different month.
                    </p>
                    <button onclick="history.back()" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-medium shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-2"></i> Go Back
                    </button>
                </div>
                @endif

                {{-- 📈 Performance Metrics Info --}}
                <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 mt-12 card-hover overflow-hidden relative">
                    <!-- Background decoration -->
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-100 rounded-full opacity-30"></div>
                    <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-purple-100 rounded-full opacity-30"></div>
                    
                    <h3 class="text-3xl font-black text-center text-gray-800 mb-10 relative z-10">📊 Performance Metrics</h3>
                    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6 text-center relative z-10">
                        <div class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                                <span class="text-blue-600 text-2xl">✅</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-lg">Task Completion</h4>
                            <p class="text-sm text-gray-600 mt-2">Project & task progress</p>
                        </div>
                        <div class="p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border border-purple-100 transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                                <span class="text-purple-600 text-2xl">📝</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-lg">Evaluations</h4>
                            <p class="text-sm text-gray-600 mt-2">Manager assessments</p>
                        </div>
                        <div class="p-6 bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl border border-green-100 transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                                <span class="text-green-600 text-2xl">🎯</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-lg">Skills</h4>
                            <p class="text-sm text-gray-600 mt-2">Role competencies</p>
                        </div>
                        <div class="p-6 bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl border border-orange-100 transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                                <span class="text-orange-600 text-2xl">⏰</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-lg">Attendance</h4>
                            <p class="text-sm text-gray-600 mt-2">Punctuality & presence</p>
                        </div>
                        <div class="p-6 bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl border border-red-100 transform hover:scale-105 transition-all duration-300">
                            <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-md">
                                <span class="text-red-600 text-2xl">🎯</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-lg">Targets</h4>
                            <p class="text-sm text-gray-600 mt-2">Goal achievement</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

  
  </div>

@endsection
</body>
</html>