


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

<div class="max-w-7xl mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $user->name }} — Monthly Evaluation Summary
    </h2>

    <!-- Filter Form -->
    <form method="GET" class="mb-6 grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div>
            <input type="month" name="month" value="{{ $selectedMonth }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <div>
            <button class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">
                Filter
            </button>
        </div>
        <div>
            <a href="{{ route('evaluations.user', $user->id) }}"
               class="block w-full text-center bg-gray-500 text-white font-semibold py-2 rounded-lg hover:bg-gray-600 transition">
                Reset
            </a>
        </div>
    </form>

    @foreach($monthlyAverages as $month => $avg)
        @php
            $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y');
        @endphp

        <!-- Month Summary -->
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-5 py-3 rounded-lg mb-4 shadow-sm">
            <strong>{{ $monthName }} Average Performance:</strong> {{ number_format($avg, 2) }}%
        </div>

        <!-- Evaluations Table -->
        <div class="overflow-x-auto bg-white shadow-md rounded-lg mb-8">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Evaluator</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Designation</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Department</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Total Score</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Percentage</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Comments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($evaluations->filter(fn($e) => \Carbon\Carbon::parse($e->evaluation_date ?? $e->created_at)->format('Y-m') == $month) as $eval)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-700">
                                {{ \Carbon\Carbon::parse($eval->evaluation_date ?? $eval->created_at)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $eval->evaluator->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $eval->designation }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $eval->department }}</td>
                            <td class="px-4 py-3 text-gray-700 font-semibold">{{ $eval->total_score }}/100</td>
                            <td class="px-4 py-3 text-blue-600 font-semibold">{{ $eval->percentage }}%</td>
                            <td class="px-4 py-3 text-gray-600">{{ $eval->comments }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    @if($monthlyAverages->isEmpty())
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-5 py-3 rounded-lg shadow-sm">
            No evaluations found.
        </div>
    @endif
</div>


@endsection




