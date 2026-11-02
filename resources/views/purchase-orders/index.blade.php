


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

<div class="container mx-auto px-6 py-8">

  <!-- 📊 Stats Section -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-blue-600 text-white rounded-2xl shadow-md p-6 text-center hover:scale-[1.02] transition">
      <h4 class="text-lg font-semibold mb-1">Total POs</h4>
      <p class="text-3xl font-bold">{{ $totalPOs }}</p>
    </div>

    <div class="bg-green-600 text-white rounded-2xl shadow-md p-6 text-center hover:scale-[1.02] transition">
      <h4 class="text-lg font-semibold mb-1">Approved</h4>
      <p class="text-3xl font-bold">{{ $approvedPOs }}</p>
      <p class="text-sm mt-1">Total Amount: 
        <span class="font-semibold">{{ number_format($approvedPOsList->sum('amount'), 2) }}</span>
      </p>
    </div>

    <div class="bg-yellow-500 text-white rounded-2xl shadow-md p-6 text-center hover:scale-[1.02] transition">
      <h4 class="text-lg font-semibold mb-1">Pending</h4>
      <p class="text-3xl font-bold">{{ $pendingPOs }}</p>
      <p class="text-sm mt-1">Total Amount: 
        <span class="font-semibold">{{ number_format($pendingPOsList->sum('amount'), 2) }}</span>
      </p>
    </div>

    <div class="bg-red-600 text-white rounded-2xl shadow-md p-6 text-center hover:scale-[1.02] transition">
      <h4 class="text-lg font-semibold mb-1">Rejected</h4>
      <p class="text-3xl font-bold">{{ $rejectedPOs }}</p>
    </div>
  </div>

  <!-- ✅ Approved Purchase Orders -->
  <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
    <div class="bg-green-600 text-white px-6 py-3 text-lg font-semibold">
      Approved Purchase Orders
    </div>
    <div class="p-6 overflow-x-auto">
      @if($approvedPOsList->count() > 0)
      <table class="min-w-full text-sm border border-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase">
          <tr>
            <th class="py-3 px-4 text-left">PO Number</th>
            <th class="py-3 px-4 text-left">Department</th>
            <th class="py-3 px-4 text-left">Project</th>
            <th class="py-3 px-4 text-left">Client</th>
            <th class="py-3 px-4 text-left">Amount</th>
            <th class="py-3 px-4 text-left">Date</th>
            <th class="py-3 px-4 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($approvedPOsList as $po)
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">{{ $po->po_number }}</td>
            <td class="py-3 px-4">{{ $po->department }}</td>
            <td class="py-3 px-4">{{ $po->project_name }}</td>
            <td class="py-3 px-4">{{ $po->client_name }}</td>
            <td class="py-3 px-4">{{ number_format($po->amount, 2) }}</td>
            <td class="py-3 px-4">{{ $po->po_date }}</td>
            <td class="py-3 px-4 flex gap-2">
                                        <a href="{{ route('purchase-orders.download', $po->id) }}" 
   class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
   <i class="fa fa-download"></i>  PDF
</a>
              <a href="{{ route('purchase-orders.edit', $po->id) }}" class="bg-green-600 text-white px-3 py-1 rounded-md text-xs hover:bg-green-700">Edit</a>
              <form action="{{ route('purchase-orders.destroy', $po->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this PO?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md text-xs hover:bg-red-700">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <p class="text-gray-600">No approved POs found.</p>
      @endif
    </div>
  </div>

  <!-- 🕒 Pending Purchase Orders -->
  @php
    $anomalousPOs = $pendingPOsList->where('is_anomalous', true);
    $standardPOs = $pendingPOsList->where('is_anomalous', '!=', true);
  @endphp

  @if($anomalousPOs->count() > 0)
  <div class="bg-white rounded-2xl shadow-md border-2 border-red-500 overflow-hidden mb-8">
    <div class="bg-red-600 text-white px-6 py-3 text-lg font-semibold flex items-center justify-between">
      <span><i class="fas fa-exclamation-triangle"></i> Flagged Pending POs (Pricing Spikes Detected)</span>
      <span class="bg-white text-red-600 text-xs font-bold px-2.5 py-1 rounded-full uppercase">Review Required</span>
    </div>
    <div class="p-6 overflow-x-auto">
      <table class="min-w-full text-sm border border-gray-200">
        <thead class="bg-red-50 text-red-700 uppercase">
          <tr>
            <th class="py-3 px-4 text-left">Department</th>
            <th class="py-3 px-4 text-left">Project</th>
            <th class="py-3 px-4 text-left">Client</th>
            <th class="py-3 px-4 text-left">Amount</th>
            <th class="py-3 px-4 text-left">Warning</th>
            <th class="py-3 px-4 text-left">Date</th>
            <th class="py-3 px-4 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($anomalousPOs as $po)
          <tr class="border-b bg-red-50/20 hover:bg-red-50/40">
            <td class="py-3 px-4 font-semibold">{{ $po->department }}</td>
            <td class="py-3 px-4">{{ $po->project_name }}</td>
            <td class="py-3 px-4">{{ $po->client_name }}</td>
            <td class="py-3 px-4 font-bold text-red-600">{{ number_format($po->amount, 2) }}</td>
            <td class="py-3 px-4">
              <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                <i class="fas fa-chart-line"></i> Spike Anomaly
              </span>
            </td>
            <td class="py-3 px-4">{{ $po->po_date }}</td>
            <td class="py-3 px-4 flex gap-2">
              <a href="{{ route('purchase-orders.approve', $po->id) }}" class="bg-green-600 text-white px-3 py-1 rounded-md text-xs hover:bg-green-700">Approve</a>
              <a href="{{ route('purchase-orders.reject.form', $po->id) }}" class="bg-red-600 text-white px-3 py-1 rounded-md text-xs hover:bg-red-700">Reject</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif

  <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
    <div class="bg-yellow-500 text-white px-6 py-3 text-lg font-semibold">
      Pending Purchase Orders
    </div>
    <div class="p-6 overflow-x-auto">
      @if($standardPOs->count() > 0)
      <table class="min-w-full text-sm border border-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase">
          <tr>
            <th class="py-3 px-4 text-left">Department</th>
            <th class="py-3 px-4 text-left">Project</th>
            <th class="py-3 px-4 text-left">Client</th>
            <th class="py-3 px-4 text-left">Amount</th>
            <th class="py-3 px-4 text-left">Date</th>
            <th class="py-3 px-4 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($standardPOs as $po)
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">{{ $po->department }}</td>
            <td class="py-3 px-4">{{ $po->project_name }}</td>
            <td class="py-3 px-4">{{ $po->client_name }}</td>
            <td class="py-3 px-4">{{ number_format($po->amount, 2) }}</td>
            <td class="py-3 px-4">{{ $po->po_date }}</td>
            <td class="py-3 px-4 flex gap-2">
              <a href="{{ route('purchase-orders.approve', $po->id) }}" class="bg-green-600 text-white px-3 py-1 rounded-md text-xs hover:bg-green-700">Approve</a>
              <a href="{{ route('purchase-orders.reject.form', $po->id) }}" class="bg-red-600 text-white px-3 py-1 rounded-md text-xs hover:bg-red-700">Reject</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <p class="text-gray-600">No standard pending POs found.</p>
      @endif
    </div>
  </div>

  <!-- ❌ Rejected Purchase Orders -->
  <div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="bg-red-600 text-white px-6 py-3 text-lg font-semibold">
      Rejected Purchase Orders
    </div>
    <div class="p-6 overflow-x-auto">
      @if($rejectedPOsList->count() > 0)
      <table class="min-w-full text-sm border border-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase">
          <tr>
            <th class="py-3 px-4 text-left">Department</th>
            <th class="py-3 px-4 text-left">Project</th>
            <th class="py-3 px-4 text-left">Client</th>
            <th class="py-3 px-4 text-left">Amount</th>
            <th class="py-3 px-4 text-left">Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rejectedPOsList as $po)
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">{{ $po->department }}</td>
            <td class="py-3 px-4">{{ $po->project_name }}</td>
            <td class="py-3 px-4">{{ $po->client_name }}</td>
            <td class="py-3 px-4">{{ number_format($po->amount, 2) }}</td>
            <td class="py-3 px-4">{{ $po->po_date }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <p class="text-gray-600">No rejected POs found.</p>
      @endif
    </div>
  </div>

</div>


@endsection




