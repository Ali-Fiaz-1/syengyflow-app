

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
  <div class="layout">

@extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow')

@section('content')
<main class="flex-1 p-4 sm:p-8 min-h-screen ">
  <div class="max-w-6xl mx-auto px-3 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="mb-8 text-center sm:text-left">
      <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 border-b pb-2">
        My Designation Skills 
        <span class="text-blue-600">({{ $user->name }})</span>
      </h2>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-sm border border-gray-200">
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Select Month</label>
        <input 
          type="month" 
          name="month" 
          value="{{ request('month') }}"
          class="w-full border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-700 px-3 py-2 text-sm"
        >
      </div>
      <div class="flex items-end">
        <button 
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition duration-200 text-sm">
          Filter Results
        </button>
      </div>
    </form>

    <!-- Skills Section -->
    @foreach($skills->groupBy(fn($s) => $s->created_at->format('Y-m')) as $month => $items)
      @php
        $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
        $avg = $items->avg('knowledge_percentage');
      @endphp

      <div class="mb-8 bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">
        
        <!-- Month Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
          <h3 class="text-base sm:text-lg font-semibold">{{ $monthName }}</h3>
          <span class="text-xs sm:text-sm bg-white text-blue-700 px-3 py-1 rounded-full font-medium">
            Avg: {{ number_format($avg, 2) }}%
          </span>
        </div>

        <!-- Table Wrapper -->
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left border-t min-w-full">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs hidden md:table-header-group">
              <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Division</th>
                <th class="px-4 py-3">Designation</th>
                <th class="px-4 py-3">Knowledge %</th>
                <th class="px-4 py-3">Comment</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @foreach($items as $skill)
                <tr class="hover:bg-gray-50 transition md:table-row flex flex-col bg-white md:bg-transparent mb-4 rounded-xl border md:border-0 shadow-sm md:shadow-none p-3 md:p-0">
                  <td data-label="Date" class="px-4 py-2 text-gray-700 text-sm flex justify-between md:table-cell">
                    <span class="font-medium text-gray-500 md:hidden">Date:</span>
                    {{ $skill->created_at->format('d M Y') }}
                  </td>
                  <td data-label="Division" class="px-4 py-2 text-gray-700 text-sm flex justify-between md:table-cell">
                    <span class="font-medium text-gray-500 md:hidden">Division:</span>
                    {{ $skill->division }}
                  </td>
                  <td data-label="Designation" class="px-4 py-2 text-gray-700 text-sm flex justify-between md:table-cell">
                    <span class="font-medium text-gray-500 md:hidden">Designation:</span>
                    {{ $skill->designation }}
                  </td>
                  <td data-label="Knowledge %" class="px-4 py-2 font-semibold text-blue-600 text-sm flex justify-between md:table-cell">
                    <span class="font-medium text-gray-500 md:hidden">Knowledge %:</span>
                    {{ number_format($skill->knowledge_percentage, 2) }}%
                  </td>
                  <td data-label="Comment" class="px-4 py-2 text-gray-600 text-sm flex justify-between md:table-cell">
                    <span class="font-medium text-gray-500 md:hidden">Comment:</span>
                    {{ $skill->comment ?? '—' }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endforeach

    <!-- No Data Message -->
    @if($skills->isEmpty())
      <div class="bg-yellow-100 text-yellow-800 border border-yellow-200 rounded-lg p-4 text-center text-sm sm:text-base">
        No skills found for the selected month.
      </div>
    @endif
  </div>

  <!-- Custom Responsive CSS for 355px and below -->
  <style>
    @media (max-width: 400px) {
      main {
        padding: 1rem;
      }
      h2 {
        font-size: 1.1rem !important;
      }
      table tr {
        margin-bottom: 0.75rem !important;
        border-radius: 12px;
      }
      td {
        font-size: 0.85rem !important;
      }
      .bg-gradient-to-r {
        padding: 0.75rem !important;
      }
      .text-blue-700 {
        font-size: 0.75rem !important;
      }
      input[type="month"] {
        font-size: 0.85rem !important;
        padding: 0.4rem 0.6rem !important;
      }
      button {
        font-size: 0.85rem !important;
        padding: 0.5rem !important;
      }
    }
  </style>
</main>


    

@endsection
     
  


   
  </div>



</body>
</html>