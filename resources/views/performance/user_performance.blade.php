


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

<div class="max-w-5xl mx-auto px-6 py-8">
  <h3 class="text-2xl font-semibold text-gray-800 mb-6">
    Performance Report — <span class="text-blue-600">{{ $user->name }}</span>
  </h3>

  @foreach($performanceByMonth as $monthData)
  <div class="bg-white shadow-lg rounded-xl mb-6 overflow-hidden border border-gray-100">
    <!-- Header -->
    <div class="bg-gray-900 text-white px-5 py-3 rounded-t-xl flex items-center justify-between">
      <strong class="text-lg">{{ $monthData['label'] }}</strong>
    </div>

    <!-- Body -->
    <div class="px-5 py-4 overflow-x-auto">
      <table class="min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-800 uppercase text-xs tracking-wide">
          <tr>
            <th class="py-3 px-4 border-b text-center">Task (5%)</th>
            <th class="py-3 px-4 border-b text-center">Evaluation (5%)</th>
            <th class="py-3 px-4 border-b text-center">Designation (5%)</th>
            <th class="py-3 px-4 border-b text-center">Attendance (5%)</th>
            <th class="py-3 px-4 border-b text-center">Target (80%)</th>
            <th class="py-3 px-4 border-b text-center">Total (100%)</th>
          </tr>
        </thead>
        <tbody>
          <tr class="text-center hover:bg-gray-50 transition">
            <td class="py-3 px-4">{{ $monthData['stats']['task'] }}%</td>
            <td class="py-3 px-4">{{ $monthData['stats']['evaluation'] }}%</td>
            <td class="py-3 px-4">{{ $monthData['stats']['designation'] }}%</td>
            <td class="py-3 px-4">{{ $monthData['stats']['attendance'] }}%</td>
            <td class="py-3 px-4">{{ $monthData['stats']['target'] }}%</td>
            <td class="py-3 px-4 font-bold text-green-600">
              {{ $monthData['stats']['overall'] }}%
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  @endforeach
</div>

@endsection




