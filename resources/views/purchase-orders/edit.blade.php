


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

<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8 mt-10 border border-gray-100">
  <!-- Back Button -->
  <div class="mb-6 flex items-center justify-between">
    <a href="{{ route('purchase-orders.index') }}" 
       class="inline-flex items-center text-gray-600 hover:text-blue-600 transition">
      <i class="fas fa-arrow-left mr-2"></i> Back to POs
    </a>
    <h2 class="text-2xl font-semibold text-gray-800">Edit Purchase Order</h2>
  </div>

  <!-- Form -->
  <form action="{{ route('purchase-orders.update', $po->id) }}" method="POST" class="space-y-5">
    @csrf
    @method('PUT')

    <!-- Department -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
      <select name="department" 
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        @foreach($departments as $key => $name)
          <option value="{{ $key }}" @if($po->department == $key) selected @endif>{{ $name }}</option>
        @endforeach
      </select>
    </div>

    <!-- Project Name -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Project Name</label>
      <input type="text" name="project_name" value="{{ $po->project_name }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- Client Name -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Client Name</label>
      <input type="text" name="client_name" value="{{ $po->client_name }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- User Email -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">User Email</label>
      <input type="email" name="user_email" value="{{ $po->user_email }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- Amount -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
      <input type="number" name="amount" value="{{ $po->amount }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- PO Date -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">PO Date</label>
      <input type="date" name="po_date" value="{{ $po->po_date->format('Y-m-d') }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- Expected Delivery -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Expected Delivery Date</label>
      <input type="date" name="expected_delivery_date" 
             value="{{ optional($po->expected_delivery_date)->format('Y-m-d') }}"
             class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
    </div>

    <!-- Description -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Description / Notes</label>
      <textarea name="description" rows="4"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">{{ $po->description }}</textarea>
    </div>

    <!-- Submit Button -->
    <div class="text-center pt-3">
      <button type="submit"
              class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow-md transition">
        <i class="fas fa-save mr-2"></i> Update Purchase Order
      </button>
    </div>
  </form>
</div>



@endsection




