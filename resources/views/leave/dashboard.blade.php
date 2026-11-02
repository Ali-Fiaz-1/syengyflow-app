<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Dashboard - All Users</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin:0;
            padding:0;
        }
    </style>
</head>
<body class="min-h-screen">
 
@extends('dashboard-sidebar')

@section('title', 'Assign Knowledge of Skill - syergyflow ')

@section('content')
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-gray-800">Leave Dashboard</h1>
        </div>

        <!-- Table Card -->
        <div class="bg-white shadow-md rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-600">
                        <tr>
                            <th class="py-3 px-4 text-left text-white font-semibold">Name</th>
                            <th class="py-3 px-4 text-left text-white font-semibold">Email</th>
                            <th class="py-3 px-4 text-left text-white font-semibold">View Leaves</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="py-3 px-4 text-gray-800">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                            <td class="py-3 px-4">
                                <a href="{{ route('leave.user', $user->id) }}" class="text-blue-600 hover:text-blue-800 font-medium transition">View Leaves</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
</body>
</html>
