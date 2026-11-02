<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Orders Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f8;
        }
        table th, table td {
            text-align: left;
        }
    </style>
</head>
<body class="min-h-screen">
@extends('employeeheader')

@section('title', 'Purchase Orders by Department')

@section('content')
    <div class="container mx-auto py-10 px-4">
        <!-- Header -->
        <div class="mb-[100px] text-center ">
            <h1 class="text-3xl md:text-4xl font-bold text-blue-700">{{ $name }}'s Dashboard</h1>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white rounded-xl shadow p-6 hover:shadow-xl transition">
                <h2 class="text-black font-medium">Total POs</h2>
                <p class="text-2xl font-semibold text-blue-600">{{ $totalPOs }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6 hover:shadow-xl transition">
                <h2 class="text-black font-medium">Approved POs</h2>
                <p class="text-2xl font-semibold text-green-600">{{ $approvedPOs }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6 hover:shadow-xl transition">
                <h2 class="text-black font-medium">Pending POs</h2>
                <p class="text-2xl font-semibold text-yellow-600">{{ $pendingPOs }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6 rounded-xl shadow p-6 hover:shadow-xl transition">
                <h2 class="text-black font-medium">Total Amount</h2>
                <p class="text-2xl  font-semibold text-blue-600">${{ number_format($totalAmount, 2) }}</p>
            </div>
        </div>

        <!-- Approved POs Table -->
        <div class="mb-10">
            <h2 class="text-xl md:text-2xl font-semibold mb-4 text-blue-700">Approved Purchase Orders</h2>
            <div class="overflow-x-auto rounded-lg shadow">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-blue-100 text-gray-700">
                        <tr>
                            <th class="p-3 border">ID</th>
                            <th class="p-3 border">Description</th>
                            <th class="p-3 border">Amount</th>
                            <th class="p-3 border">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($approved as $po)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="p-3 border">{{ $po->id }}</td>
                            <td class="p-3 border">{{ $po->description }}</td>
                            <td class="p-3 border text-blue-600 font-medium">₨{{ number_format($po->amount, 2) }}</td>
                            <td class="p-3 border">{{ $po->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">No approved orders</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending POs Table -->
        <div class="mb-10">
            <h2 class="text-xl md:text-2xl font-semibold mb-4 text-blue-700">Pending Purchase Orders</h2>
            <div class="overflow-x-auto rounded-lg shadow">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-blue-100 text-gray-700">
                        <tr>
                            <th class="p-3 border">ID</th>
                            <th class="p-3 border">Description</th>
                            <th class="p-3 border">Amount</th>
                            <th class="p-3 border">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pending as $po)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="p-3 border">{{ $po->id }}</td>
                            <td class="p-3 border">{{ $po->description }}</td>
                            <td class="p-3 border text-blue-600 font-medium">₨{{ number_format($po->amount, 2) }}</td>
                            <td class="p-3 border">{{ $po->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">No pending orders</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- View Projects Button -->
            <div class="mt-6 text-right">
                <a href="{{ route('purchase-orders.teamleadproject', $department) }}"
                   class="inline-flex items-center gap-2 bg-blue-600 text-white font-medium px-5 py-3 rounded-lg shadow hover:bg-blue-700 transition">
                    <span>View Projects</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
@endsection
</body>
</html>
