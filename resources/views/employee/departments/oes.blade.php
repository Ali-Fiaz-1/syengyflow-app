<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OES Department Employees</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f8;
        }
        .btn-action {
            transition: all 0.2s;
        }
        .btn-view {
            background-color: #3b82f6;
        }
        .btn-view:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body class="min-h-screen">

@extends('employeeheader')

@section('title', 'OES Department Employees')

@section('content')
<div class="container mx-auto py-10 px-4">

    <!-- Page Header -->
    <div class="mb-[100px] text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">OES Department Employees</h1>
    </div>

    @if($employees->count() > 0)
        <!-- Table Container -->
        <div class="overflow-x-auto rounded-lg shadow-lg bg-white">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Employee Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Bank</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($employees as $employee)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-800 font-medium">{{ $employee->employee_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $employee->department }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $employee->cell_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $employee->bank_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @can('employee-details-view')
                                    <a href="{{ route('employee.details.view') }}?employee_id={{ $employee->id }}"
                                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-lg shadow">
            <p class="text-black text-lg">No employees found for this department.</p>
        </div>
    @endif

</div>
@endsection

</body>
</html>
