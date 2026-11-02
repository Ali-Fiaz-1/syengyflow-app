<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $department }} Projects</title>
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

@section('title', 'Assign Knowledge of Skill - syergyflow ')

@section('content')
    <div class="max-w-5xl mx-auto mt-[100px] px-4">
        <!-- Header -->
        <div class="mb-8  text-center">
            <h1 class="text-3xl font-bold text-gray-800">Projects for {{ $department }}</h1>
        </div>

        <!-- Projects Card -->
        <div class="bg-white p-6 rounded-xl shadow-md">
            @if($projects->count())
                <ul class="space-y-3">
                    @foreach($projects as $project)
                        <li class="border-b last:border-b-0 py-3 flex justify-between items-center hover:bg-gray-50 transition rounded-md px-2">
                            <span class="text-gray-700 font-medium">{{ $project->project_name }}</span>
                            <a href="{{ route('invoices.projectInvoices', urlencode($project->project_name)) }}" 
                               class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium transition">
                                View Invoices
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 text-center py-6">No projects found.</p>
            @endif
        </div>
    </div>
@endsection
</body>
</html>
