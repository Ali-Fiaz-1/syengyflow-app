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
  <h2 class="text-3xl font-bold text-gray-900 mb-8 border-b-4 border-blue-600 inline-block pb-2">
    Invoices by Department
  </h2>

  @if(count($stats) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($stats as $d)
        <div class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-blue-500">
          <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 hover:text-blue-600 transition-colors">
              <a href="{{ route('invoices.projects', $d['code']) }}">
                {{ $d['name'] }}
              </a>
            </h3>

            <ul class="space-y-2 text-sm">
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span>Total Invoices</span>
                <span class="font-semibold text-gray-700">{{ $d['totalInvoices'] }}</span>
              </li>
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span>Approved</span>
                <span class="font-semibold text-green-600">{{ $d['approved'] }}</span>
              </li>
              <li class="flex justify-between border-b border-gray-100 pb-2">
                <span>Pending</span>
                <span class="font-semibold text-yellow-500">{{ $d['pending'] }}</span>
              </li>
             
              <li class="flex justify-between pt-2">
                <span>Total Amount</span>
                <span class="font-bold text-gray-900">Rs. {{ number_format($d['totalAmount'], 2) }}</span>
              </li>
            </ul>

            <div class="mt-6 text-right">
              <a href="{{ route('invoices.projects', $d['code']) }}"
                 class="inline-block bg-blue-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition-all">
                View Projects
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="bg-blue-50 border border-blue-200 text-blue-700 text-sm rounded-lg p-4 mt-4">
      No departments found.
    </div>
  @endif
</div>

@endsection




