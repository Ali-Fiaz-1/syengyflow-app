<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Details - {{ $role->name }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="min-h-screen ">
 
@extends('dashboard-sidebar')

@section('title', 'Assign Knowledge of Skill - syergyflow ')

@section('content')
    <div class="max-w-4xl mx-auto px-4">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8 relative">

            <!-- Back Button -->
            <a href="{{ route('roles.index') }}">
                <button class="absolute top-6 left-6 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Back
                </button>
            </a>

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Role Details') }}</h1>
                <p class="text-gray-500 mt-2">Role: <span class="text-blue-600 font-semibold">{{ $role->name }}</span></p>
            </div>

            <!-- Permissions Table -->
            <div class="overflow-x-auto">
                @if($role->permissions->count())
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-blue-100 text-gray-700">
                        <tr>
                            <th class="px-6 py-3 border-b text-left">#</th>
                            <th class="px-6 py-3 border-b text-left">Permission Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($role->permissions as $index => $permission)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-6 py-3 border-b">{{ $index + 1 }}</td>
                            <td class="px-6 py-3 border-b">{{ $permission->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                    <p class="text-center text-gray-500 py-6">No permissions assigned.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
</body>
</html>
