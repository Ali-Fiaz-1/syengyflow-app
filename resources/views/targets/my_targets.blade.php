

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


  
</head>
<body>
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')


      <div class="layout">
 

     
<main class="flex-1 p-4 sm:p-6  min-h-screen">
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6">
  <!-- Page Title -->
  <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-6 text-center sm:text-left">
    My Targets <span class="text-indigo-600">({{ $user->name }})</span>
  </h2>

  <!-- Filter -->
  <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-8">
    <input
      type="month"
      name="month"
      class="border border-gray-300 rounded-lg px-4 py-2 text-sm sm:text-base focus:ring-2 focus:ring-indigo-500 focus:outline-none w-full sm:w-auto"
      value="{{ request('month') }}"
    />
    <button
      class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg transition w-full sm:w-auto text-sm sm:text-base"
    >
      Filter
    </button>
  </form>

  <!-- Monthly Target Cards -->
  @foreach($targets->groupBy(fn($t) => $t->created_at->format('Y-m')) as $month => $items)
    @php
      $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
      $avg = $items->avg('percentage');
    @endphp

    <div class="bg-white shadow-md rounded-xl p-4 sm:p-6 mb-6 hover:shadow-lg transition">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
        <h3 class="text-lg sm:text-xl font-semibold text-gray-700">{{ $monthName }}</h3>
        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm sm:text-base font-medium">
          {{ number_format($avg, 2) }}% Avg
        </span>
      </div>

      <!-- Table Container -->
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 text-xs sm:text-sm md:text-base">
          <thead class="bg-gray-100 text-gray-700 uppercase text-[10px] sm:text-xs md:text-sm">
            <tr>
              <th class="py-2 px-3 sm:px-4 border-b text-left">Start Date</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left">End Date</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left hidden sm:table-cell">Division</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left">Total</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left">Obtained</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left">%</th>
              <th class="py-2 px-3 sm:px-4 border-b text-left hidden md:table-cell">Comment</th>
            </tr>
          </thead>

          <tbody class="text-gray-600">
            @foreach($items as $target)
              <tr class="hover:bg-gray-50 transition">
                <td class="py-2 px-3 sm:px-4 border-b whitespace-nowrap">
                  {{ $target->start_date ? \Carbon\Carbon::parse($target->start_date)->format('d M Y') : '—' }}
                </td>
                <td class="py-2 px-3 sm:px-4 border-b whitespace-nowrap">
                  {{ $target->end_date ? \Carbon\Carbon::parse($target->end_date)->format('d M Y') : '—' }}
                </td>
                <td class="py-2 px-3 sm:px-4 border-b hidden sm:table-cell">{{ $target->division }}</td>
                <td class="py-2 px-3 sm:px-4 border-b">{{ $target->total_target }}</td>
                <td class="py-2 px-3 sm:px-4 border-b">{{ $target->obtain_target }}</td>
                <td class="py-2 px-3 sm:px-4 border-b">
                  <span class="px-2 py-1 rounded-full text-[11px] sm:text-xs md:text-sm font-medium text-white
                    {{ $target->percentage >= 80 ? 'bg-green-500' :
                       ($target->percentage >= 50 ? 'bg-yellow-500' : 'bg-red-500') }}">
                    {{ number_format($target->percentage, 2) }}%
                  </span>
                </td>
                <td class="py-2 px-3 sm:px-4 border-b hidden md:table-cell">{{ $target->comment ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endforeach

  <!-- Empty State -->
  @if($targets->isEmpty())
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg mt-4 text-center text-sm sm:text-base">
      No targets found for this period.
    </div>
  @endif
</div>

</main>

<!-- Additional Responsive Fine-Tuning -->
<style>
  /* Prevent table overflow cut */
  .overflow-x-auto::-webkit-scrollbar {
    height: 6px;
  }
  .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: #c7c7c7;
    border-radius: 10px;
  }

  /* Very small devices */
  @media (max-width: 480px) {
    h2 {
      font-size: 1.25rem !important;
    }

    table {
      font-size: 12px !important;
    }

    th, td {
      padding: 0.4rem 0.5rem !important;
    }

    /* Hide less important columns */
    th:nth-child(2),
    td:nth-child(2),
    th:nth-child(6),
    td:nth-child(6) {
      display: none;
    }

    .bg-white {
      padding: 1rem !important;
    }

    .rounded-xl {
      border-radius: 0.75rem !important;
    }
  }

  /* Tablet optimization */
  @media (min-width: 481px) and (max-width: 768px) {
    table {
      font-size: 13px;
    }
    .py-2 {
      padding-top: 0.5rem !important;
      padding-bottom: 0.5rem !important;
    }
    .px-4 {
      padding-left: 0.75rem !important;
      padding-right: 0.75rem !important;
    }
  }
</style>



    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

@endsection

 
</body>
</html>


