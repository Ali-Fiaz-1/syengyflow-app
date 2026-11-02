
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

 <style>
   
    .layout {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .content-wrapper {
      display: flex;
      flex: 1;
      min-height: 100%;
      position: relative;
    }

    .sidebar {
      width: 260px;
      background: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(12px);
      border-right: 1px solid rgba(200, 200, 200, 0.3);
      padding: 1.5rem;
      transition: transform 0.3s ease-in-out;
    }

    .sidebar-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      display: none;
      z-index: 30;
    }

    .sidebar.active {
      transform: translateX(0);
    }

 
    .right-profile {
      width: 280px;
      background: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(12px);
      border-left: 1px solid rgba(200, 200, 200, 0.3);
      padding: 1.5rem;
    }


    @media (max-width: 1024px) {
      .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        transform: translateX(-100%);
        z-index: 40;
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .sidebar-overlay.active {
        display: block;
      }

      .right-profile {
        display: none;
      }

      main {
        padding: 1.25rem !important;
      }
    }

  
    table {
      width: 100%;
      border-collapse: collapse;
    }

    @media (max-width: 768px) {
      table thead {
        display: none;
      }

      table, table tbody, table tr, table td {
        display: block;
        width: 100%;
      }

      table tr {
        margin-bottom: 1rem;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 0.75rem;
      }

      table td {
        text-align: right;
        padding: 0.5rem 0;
        position: relative;
      }

      table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0;
        width: 50%;
        padding-left: 15px;
        font-weight: 600;
        text-align: left;
        color: #444;
      }
    }
  </style>
  
</head>
<body>
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')

 <div class="layout">

  

  
      <main class="flex-1 min-h-screen p-8">
        <div class=" w-full md:max-w-7xl mx-auto">

          <!-- Header -->
          <div class="mb-10 text-center">
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">My Monthly Evaluation Summary</h2>
            <p class="text-gray-500 mt-2">Detailed overview of your monthly performance evaluations</p>
          </div>

          <!-- Filter Section -->
          <form method="GET" class="flex flex-wrap justify-center items-end gap-4 mb-10 bg-white/80 backdrop-blur-md border border-gray-200 rounded-2xl shadow-sm p-6">
            <div>
              <label for="month" class="block text-sm font-semibold text-gray-700 mb-1">Filter by Month</label>
              <select
                name="month"
                id="month"
                class="w-56 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
              >
                <option value="">All Months</option>
                @foreach($monthlyAverages as $month => $avg)
                  @php $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y'); @endphp
                  <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                    {{ $monthLabel }}
                  </option>
                @endforeach
              </select>
            </div>

            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-lg shadow-sm hover:bg-blue-700 transition">Apply</button>

            @if($selectedMonth)
              <a href="{{ route('evaluations.my') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-200 transition">Reset</a>
            @endif
          </form>

          <!-- Evaluation Cards -->
          @forelse($monthlyAverages as $month => $avg)
            @if(!$selectedMonth || $selectedMonth == $month)
              @php
                $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
                $color = $avg >= 80 ? 'green' : ($avg >= 60 ? 'yellow' : 'red');
              @endphp

              <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-10 overflow-hidden hover:shadow-lg transition">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-5 bg-gray-50 border-b border-gray-100">
                  <h3 class="text-lg font-semibold text-gray-800">{{ $monthName }}</h3>
                  <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-500">Average Performance</span>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-{{ $color }}-100 text-{{ $color }}-700">
                      {{ number_format($avg, 2) }}%
                    </span>
                  </div>
                </div>

                <!-- Progress Bar -->
                <div class="px-6 pt-4 pb-2">
                  <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                    <div class="h-2.5 bg-{{ $color }}-500 rounded-full transition-all duration-700 ease-out" style="width: {{ $avg }}%"></div>
                  </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto px-6 pb-6">
                  <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                      <tr>
                        <th class="px-4 py-3 text-center font-semibold">Date</th>
                        <th class="px-4 py-3 text-center font-semibold">Designation</th>
                        <th class="px-4 py-3 text-center font-semibold">Total Score</th>
                        <th class="px-4 py-3 text-center font-semibold">Percentage</th>
                        <th class="px-4 py-3 text-center font-semibold">Comments</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($evaluations->filter(fn($e) => \Carbon\Carbon::parse($e->evaluation_date ?? $e->created_at)->format('Y-m') == $month) as $eval)
                        @php
                          $pColor = $eval->percentage >= 80 ? 'text-green-600' : ($eval->percentage >= 60 ? 'text-yellow-600' : 'text-red-600');
                        @endphp
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                          <td data-label="Date" class="px-4 py-3 text-center text-gray-700">{{ \Carbon\Carbon::parse($eval->evaluation_date ?? $eval->created_at)->format('d M Y') }}</td>
                          <td data-label="Designation" class="px-4 py-3 text-center text-gray-600">{{ $eval->designation }}</td>
                          <td data-label="Total Score" class="px-4 py-3 text-center font-semibold text-gray-800">{{ $eval->total_score }}/100</td>
                          <td data-label="Percentage" class="px-4 py-3 text-center font-bold {{ $pColor }}">{{ $eval->percentage }}%</td>
                          <td data-label="Comments" class="px-4 py-3 text-center text-gray-500 italic">{{ $eval->comments ?? '—' }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            @endif
          @empty
            <div class="bg-white text-center border border-gray-200 rounded-2xl shadow-sm py-10 mt-12">
              <p class="text-gray-600 font-medium">No evaluations found yet.</p>
            </div>
          @endforelse

        </div>
      </main>

   

  </div>

  <script>
    // ✅ Sidebar toggle for mobile
    const toggleBtn = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
      overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', () => {
      sidebar.classList.remove('active');
      overlay.classList.remove('active');
    });
  </script>
    

@endsection
 
 
</body>
</html>


