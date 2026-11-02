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
<div class="p-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">
            Purchase Orders by Department
        </h2>

        @if(count($stats) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($stats as $d)
                    <div class="bg-white shadow-md hover:shadow-xl transition-all duration-300 rounded-2xl border border-gray-100 overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center justify-between">
                                <a href="{{ route('purchase-orders.projectsByDepartment', $d['code']) }}"
                                   class="hover:text-blue-600 transition">
                                    {{ $d['name'] }}
                                </a>
                                <span class="text-sm bg-blue-100 text-blue-700 font-medium px-3 py-1 rounded-full">
                                    {{ $d['totalPOs'] }} POs
                                </span>
                            </h3>

                            <div class="space-y-3 text-sm text-gray-700">
                                <div class="flex justify-between items-center">
                                    <span>Total POs</span>
                                    <span class="font-semibold text-gray-900">{{ $d['totalPOs'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Approved</span>
                                    <span class="font-semibold text-green-600">{{ $d['approvedPOs'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Pending</span>
                                    <span class="font-semibold text-yellow-500">{{ $d['pendingPOs'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Total Amount</span>
                                    <span class="font-semibold text-gray-900">
                                        Rs. {{ number_format($d['totalAmount'], 2) }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 text-right">
                                <a href="{{ route('purchase-orders.department-projects', $d['code']) }}"
                                   class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition">
                                    <span>View Projects</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-4 rounded-xl text-center mt-6">
                No departments found.
            </div>
        @endif
    </div>
</div>
@endsection
