<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
      
    </style>
</head>
<body class="r">

@extends('employeeheader')

@section('title', 'All Users')

@section('content')

<div class="flex  flex-col justify-center items-center">
    

<div class="w-full max-w-4xl">
    <!-- Page Header -->
    <div class="mb-[100px]  mt-[100px] text-center">
        <h1 class="text-3xl font-bold text-gray-800">All Users Task </h1>
    </div>

    @if($users->count() > 0)
        <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
            <table class="min-w-full divide-y divide-gray-200 bg-blue-600">
                <thead class="bg-blue-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Name / Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $index => $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-gray-800 font-medium whitespace-nowrap">{{ $user->name ?? $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('salesman-tasks.user', $user->id) }}"
                                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                                    View Tasks
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-lg shadow">
            <p class="text-black text-lg">No users found.</p>
        </div>
    @endif
</div>
</div>
@endsection

</body>
</html>
