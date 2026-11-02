<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Expenses Dashboard</title>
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

@section('title', 'Department Expenses Dashboard')

@section('content')
<div class="container mx-auto py-10 px-4">
    <!-- Header -->
    <div class="mb-[100px] text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-black">{{ $stats['name'] }} ({{ $stats['code'] }}) Dashboard</h1>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-green-100 rounded-xl shadow p-6 hover:shadow-xl transition">
            <h2 class="text-black font-medium">Approved</h2>
            <p class="text-2xl font-semibold text-green-600">{{ $stats['approved'] }} | ₨{{ number_format($stats['approvedAmount'], 2) }}</p>
        </div>
        <div class="bg-yellow-100 rounded-xl shadow p-6 hover:shadow-xl transition">
            <h2 class="text-black font-medium">Pending</h2>
            <p class="text-2xl font-semibold text-yellow-600">{{ $stats['pending'] }} | ₨{{ number_format($stats['pendingAmount'], 2) }}</p>
        </div>
        <div class="bg-red-100 rounded-xl shadow p-6 hover:shadow-xl transition">
            <h2 class="text-black font-medium">Rejected</h2>
            <p class="text-2xl font-semibold text-red-600">{{ $stats['rejected'] }} | ₨{{ number_format($stats['rejectedAmount'], 2) }}</p>
        </div>
        <div class="bg-blue-100 rounded-xl shadow p-6 hover:shadow-xl transition">
            <h2 class="text-black font-medium">Total</h2>
            <p class="text-2xl font-semibold text-blue-600">{{ $stats['totalExpenses'] }} | ₨{{ number_format($stats['totalAmount'], 2) }}</p>
        </div>
    </div>

    <!-- View Projects Button -->
    <div class="text-right mb-10">
        <a href="{{ route('expenses.projectsByDepartment', $stats['code']) }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-3 rounded-lg shadow transition">
            <span>View Projects</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <!-- Optional: You can add detailed tables for Approved, Pending, Rejected if needed -->
</div>
@endsection
</body>
</html>
