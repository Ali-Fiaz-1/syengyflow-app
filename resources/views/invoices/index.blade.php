


<!DOCTYPE html>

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

<div class="max-w-7xl mx-auto p-6 space-y-10">

    <!-- 📊 Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-blue-600 text-white rounded-2xl shadow-lg p-6 text-center hover:scale-105 transition-transform duration-300">
            <h4 class="text-lg font-semibold mb-1">Total Invoices</h4>
            <h2 class="text-3xl font-bold">{{ $totalInvoices }}</h2>
            <p class="text-sm mt-1">Total Amount: <strong>{{ number_format($stats[0]['totalAmount'], 2) }}</strong></p>
        </div>

        <div class="bg-green-600 text-white rounded-2xl shadow-lg p-6 text-center hover:scale-105 transition-transform duration-300">
            <h4 class="text-lg font-semibold mb-1">Approved</h4>
            <h2 class="text-3xl font-bold">{{ $approvedInvoices }}</h2>
            <p class="text-sm mt-1">Total Amount: <strong>{{ number_format($approvedInvoicesList->sum('amount'), 2) }}</strong></p>
        </div>

        <div class="bg-yellow-500 text-white rounded-2xl shadow-lg p-6 text-center hover:scale-105 transition-transform duration-300">
            <h4 class="text-lg font-semibold mb-1">Pending</h4>
            <h2 class="text-3xl font-bold">{{ $pendingInvoices }}</h2>
            <p class="text-sm mt-1">Total Amount: <strong>{{ number_format($pendingInvoicesList->sum('amount'), 2) }}</strong></p>
        </div>

<div id="rejectedCard" class="bg-blue-600 text-center text-white rounded-2xl shadow-lg p-6 text-center hover:scale-105 transition-transform duration-300">
    <h4 class="text-3xl mt-4 text-center font-semibold mb-1">syergyflow </h4>
 
</div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load from localStorage (persistent count)
    let rejectCount = parseInt(localStorage.getItem('rejectCount') || 0);
    const countDisplay = document.getElementById('rejectCount');
    countDisplay.innerText = rejectCount;

    document.querySelectorAll('.reject-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // stop default redirect

            // Update count instantly (frontend)
            rejectCount++;
            localStorage.setItem('rejectCount', rejectCount);
            countDisplay.innerText = rejectCount;

            // Continue Laravel function (backend)
            // Use fetch() to call route silently
            fetch(this.getAttribute('href'), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    console.log('Rejected successfully');
                } else {
                    console.error('Error rejecting invoice');
                }
            })
            .catch(error => console.error('Fetch error:', error));
        });
    });
});
</script>
    <!-- ✅ Approved Invoices -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-green-600 text-white px-6 py-3 text-lg font-semibold">Approved Invoices</div>
        <div class="p-6 overflow-x-auto">
            @if($approvedInvoicesList->count() > 0)
                <table class="w-full border-collapse text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Department</th>
                            <th class="p-3 text-left">Project</th>
                            <th class="p-3 text-left">Client</th>
                            <th class="p-3 text-right">Amount</th>
                            <th class="p-3 text-center">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedInvoicesList as $inv)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3">{{ $inv->id }}</td>
                                <td class="p-3">{{ $inv->division_code }}</td>
                                <td class="p-3">{{ $inv->project_name }}</td>
                                <td class="p-3">{{ $inv->client_name }}</td>
                                <td class="p-3 text-right">{{ number_format($inv->amount, 2) }}</td>
                                <td class="p-3 text-center">{{ $inv->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center">No approved invoices found.</p>
            @endif
        </div>
    </div>

    <!-- ⚠️ Pending Invoices -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-yellow-500 text-white px-6 py-3 text-lg font-semibold">Pending Invoices</div>
        <div class="p-6 overflow-x-auto">
            @if($pendingInvoicesList->count() > 0)
                <table class="w-full border-collapse text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Department</th>
                            <th class="p-3 text-left">Project</th>
                            <th class="p-3 text-left">Client</th>
                            <th class="p-3 text-right">Amount</th>
                            <th class="p-3 text-center">Date</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingInvoicesList as $inv)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3">{{ $inv->id }}</td>
                                <td class="p-3">{{ $inv->division_code }}</td>
                                <td class="p-3">{{ $inv->project_name }}</td>
                                <td class="p-3">{{ $inv->client_name }}</td>
                                <td class="p-3 text-right">{{ number_format($inv->amount, 2) }}</td>
                                <td class="p-3 text-center">{{ $inv->date }}</td>
                                <td class="p-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('invoices.approve', $inv->id) }}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-medium">Approve</a>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center">No pending invoices found.</p>
            @endif
        </div>
    </div>


</div>


@endsection




