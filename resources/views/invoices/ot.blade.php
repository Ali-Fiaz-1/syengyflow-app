<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen ">
 
@extends('employeeheader')

@section('title', '')

@section('content')
    <div class="max-w-7xl mt-[100px] mx-auto px-4">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">{{ $name }}'s Dashboard</h1>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="p-6 bg-blue-100 rounded-2xl shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Total Invoices</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $totalInvoices }}</p>
            </div>
            <div class="p-6 bg-green-100 rounded-2xl shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Approved</p>
                <p class="text-2xl font-semibold text-green-700">{{ $approvedInvoices }}</p>
            </div>
            <div class="p-6 bg-yellow-100 rounded-2xl shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Pending</p>
                <p class="text-2xl font-semibold text-yellow-700">{{ $pendingInvoices }}</p>
            </div>
            <div class="p-6 bg-purple-100 rounded-2xl shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Total Amount</p>
                <p class="text-2xl font-semibold text-purple-700">Rs {{ number_format($totalAmount, 2) }}</p>
            </div>
        </div>

        <!-- View Projects Button -->
        <div class="text-right">
            <a href="{{ route('invoices.teamleadprojects', $department) }}" 
               class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-3 rounded-xl font-medium shadow hover:bg-blue-700 transition">
                View Projects
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
@endsection
</body>
</html>
