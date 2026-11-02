@extends('dashboard-sidebar')

@section('title', 'Edit Product')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-3xl mx-auto px-6 py-10">
  <div class="bg-white shadow-xl rounded-2xl border border-gray-200">
    <div class="flex justify-between items-center bg-gray-800 text-white px-6 py-4 rounded-t-2xl">
      <h2 class="text-lg font-semibold"><i class="fas fa-box mr-2"></i>Edit Product</h2>
      <a href="{{ route('products.index') }}"
         class="bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-1.5 rounded-md text-sm font-medium transition">
        <i class="fas fa-arrow-left mr-1"></i> Back
      </a>
    </div>
    <div class="p-8">
      @include('products._form', ['action' => route('products.update', $product->id), 'method' => 'PUT', 'product' => $product])
    </div>
  </div>
</div>
@endsection
