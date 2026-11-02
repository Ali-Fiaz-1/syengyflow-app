


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('employeeheader')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-7xl mx-auto py-12 px-6">
    <!-- Page Title -->
      <!-- Back Button -->
    
    <h1 class="text-3xl font-semibold text-gray-900 mb-8 border-b border-gray-200 pb-3">
        {{ $departmentName }} - Purchase Orders
    </h1>
<div class="mt- mb-8">
        <a href="{{ route('purchase-orders.departments') }}" 
           class="inline-flex items-center px-5 py-2.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-900 transition">
            ← Back to Departments
        </a>
    </div>
    @if($purchaseOrders->count() > 0)
        <!-- Table Wrapper -->
        <div class="overflow-x-auto bg-white rounded-2xl shadow-md border border-gray-100">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Actions</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">PO Number</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Project Name</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Client Name</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Email</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Amount</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">PO Date</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Expected Delivery</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Description</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Notes</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-600">Status</th>
                                                <th class="px-5 py-3 text-left font-medium text-gray-600">PDF</th>

                        
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($purchaseOrders as $po)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Actions -->
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                                            <a href="{{ route('purchase-orders.download', $po->id) }}" 
   class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
   <i class="fa fa-download"></i>  PDF
</a>
                                    <a href="{{ route('purchase-orders.edit', $po->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition">
                                        <i class="fas fa-edit mr-1.5"></i> Edit
                                    </a>
                                    <form action="{{ route('purchase-orders.destroy', $po->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this PO?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700 transition">
                                            <i class="fas fa-trash mr-1.5"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>

                            <!-- Data Columns -->
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $po->po_number }}</td>
                            <td class="px-5 py-3">{{ $po->project_name }}</td>
                            <td class="px-5 py-3">{{ $po->client_name }}</td>
                            <td class="px-5 py-3">{{ $po->user_email }}</td>
                            <td class="px-5 py-3 font-semibold text-gray-900">PKR {{ number_format($po->amount, 2) }}</td>
                            <td class="px-5 py-3">{{ $po->po_date }}</td>
                            <td class="px-5 py-3">{{ $po->expected_delivery_date ?? 'N/A' }}</td>
                            <td class="px-5 py-3">{{ $po->description ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $po->notes ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold 
                                    {{ $po->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>
                       
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-gray-600 mt-8 text-center py-6 bg-gray-50 rounded-xl border border-gray-200">
            No purchase orders found for this department.
        </div>
    @endif

  
</div>



@endsection




